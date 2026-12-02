<?php

namespace Tests\Feature;

use App\Models\Analytic;
use App\Models\Cart;
use App\Models\ExceptionLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use RuntimeException;
use Tests\TestCase;

class TiendaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([CategorySeeder::class, ProductSeeder::class]);
    }

    private function cliente(): User
    {
        $user = User::create([
            'name' => 'Cliente',
            'email' => 'cliente@test.com',
            'password' => 'password123',
            'address' => 'Calle 1',
            'city' => 'Sevilla',
        ]);

        $this->post(route('login.store'), ['email' => 'cliente@test.com', 'password' => 'password123']);

        return $user;
    }

    public function test_registro_crea_usuario_con_token_y_lo_guarda_en_sesion(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Nuevo',
            'email' => 'nuevo@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('home'));

        $user = User::where('email', 'nuevo@test.com')->first();
        $this->assertNotNull($user->token);
        $this->assertEquals($user->token->token, session('token'));
        $this->assertDatabaseHas('analytics', ['key' => 'register', 'user_id' => $user->id]);
    }

    public function test_login_fallido_se_registra(): void
    {
        $this->post(route('login.store'), ['email' => 'nadie@test.com', 'password' => 'mal'])
            ->assertSessionHasErrors('email');

        $this->assertDatabaseHas('analytics', ['key' => 'login_failed']);
    }

    public function test_zona_privada_pide_login(): void
    {
        $this->get(route('carrito'))->assertRedirect(route('login'));
    }

    public function test_buscador_filtra_y_registra_busqueda(): void
    {
        $this->get(route('productos', ['categoria' => 'meteoritos', 'orden' => 'caro']))
            ->assertOk()
            ->assertSee('El Visitante')
            ->assertDontSee('Mini Mari');

        $this->get(route('productos', ['q' => 'mojón']))->assertSee('Mojón 14');
        $this->get(route('productos', ['peso' => 'bolsillo', 'temperamento' => 'timida']))->assertSee('Mini Mari');

        $this->assertEquals(3, Analytic::where('key', 'search')->count());
        $this->assertTrue(Analytic::where('key', 'product_list')->exists());
    }

    public function test_ficha_de_producto_registra_la_vista(): void
    {
        $piedra = Product::where('slug', 'remedios')->first();

        $this->get(route('productos.show', [$piedra, 'desde' => 'home']))->assertOk()->assertSee('Remedios');

        $evento = Analytic::where('key', 'product_view')->first();
        $this->assertEquals($piedra->id, $evento->product_id);
        $this->assertEquals('home', $evento->data['origen']);
    }

    public function test_recorrido_completo_hasta_la_compra(): void
    {
        $user = $this->cliente();
        $piedra = Product::where('slug', 'remedios')->first();
        $stock = $piedra->stock;

        $this->get(route('productos.show', $piedra))->assertOk();
        $this->post(route('carrito.store', $piedra), ['quantity' => 2])->assertSessionHas('status');
        $this->assertEquals(2, Cart::where('user_id', $user->id)->first()->quantity);

        $this->get(route('checkout'))->assertOk()->assertSee('Remedios');

        $this->post(route('checkout.store'), [
            'address' => 'Calle 1',
            'city' => 'Sevilla',
            'shipping_method' => 'carretilla',
        ])->assertRedirect();

        $order = Order::first();
        $this->assertEquals('pendiente', $order->status);
        $this->assertEquals(12.50 * 2 + 3.50, (float) $order->total);
        $this->assertEquals($stock - 2, $piedra->fresh()->stock);
        $this->assertEquals(0, Cart::where('user_id', $user->id)->count());

        foreach (['product_view', 'add_to_cart', 'checkout', 'purchase'] as $key) {
            $this->assertDatabaseHas('analytics', ['key' => $key, 'product_id' => $piedra->id, 'user_id' => $user->id]);
        }

        $this->get(route('pedidos.show', $order))->assertOk()->assertSee($order->code);
    }

    public function test_no_se_puede_pasar_del_stock(): void
    {
        $this->cliente();
        $piedra = Product::where('slug', 'obsidiana-ramirez')->first(); // stock 2

        $this->post(route('carrito.store', $piedra), ['quantity' => 3])->assertSessionHas('error');
        $this->assertEquals(0, Cart::count());
    }

    public function test_no_se_compra_una_piedra_oculta_ni_sin_stock(): void
    {
        $user = $this->cliente();
        $oculta = Product::where('slug', 'chispa')->first();
        $oculta->update(['active' => false]);

        $this->post(route('carrito.store', $oculta))->assertNotFound();

        $piedra = Product::where('slug', 'remedios')->first();
        Cart::create(['user_id' => $user->id, 'product_id' => $piedra->id, 'quantity' => 2]);
        $piedra->update(['stock' => 1]); // otro cliente se la ha llevado mientras tanto

        $this->post(route('checkout.store'), [
            'address' => 'Calle 1', 'city' => 'Sevilla', 'shipping_method' => 'carretilla',
        ])->assertSessionHas('error');

        $this->assertEquals(0, Order::count());
        $this->assertEquals(1, $piedra->fresh()->stock);
    }

    public function test_la_paloma_no_lleva_piedras_pesadas(): void
    {
        $this->cliente();
        $this->post(route('carrito.store', Product::where('slug', 'abuela-granito')->first()));

        $this->post(route('checkout.store'), [
            'address' => 'Calle 1', 'city' => 'Sevilla', 'shipping_method' => 'paloma',
        ])->assertSessionHas('error');

        $this->assertEquals(0, Order::count());
    }

    public function test_quitar_del_carrito_se_registra(): void
    {
        $this->cliente();
        $piedra = Product::where('slug', 'chispa')->first();
        $this->post(route('carrito.store', $piedra), ['quantity' => 3]);
        $linea = Cart::first();

        $this->patch(route('carrito.update', $linea), ['quantity' => 1]);
        $this->delete(route('carrito.destroy', $linea));

        $this->assertEquals(2, Analytic::where('key', 'remove_from_cart')->count());
    }

    public function test_no_se_puede_tocar_el_carrito_de_otro(): void
    {
        $otro = User::factory()->create();
        $linea = Cart::create(['user_id' => $otro->id, 'product_id' => Product::first()->id, 'quantity' => 1]);

        $this->cliente();
        $this->delete(route('carrito.destroy', $linea))->assertForbidden();
    }

    public function test_actualizar_y_borrar_cuenta(): void
    {
        $user = $this->cliente();

        $this->put(route('cuenta.update'), [
            'name' => 'Cliente Cambiado',
            'email' => 'cliente@test.com',
            'city' => 'Cádiz',
        ])->assertSessionHas('status');

        $this->assertEquals('Cádiz', $user->fresh()->city);
        $this->assertEquals('Cliente Cambiado', session('name'));

        $this->delete(route('cuenta.destroy'), ['confirmar' => 'malamente'])->assertSessionHasErrors('confirmar');
        $this->delete(route('cuenta.destroy'), ['confirmar' => 'password123'])->assertRedirect(route('home'));

        $this->assertNull(User::find($user->id));
        $this->assertDatabaseHas('analytics', ['key' => 'account_delete']);
    }

    public function test_panel_solo_para_admins(): void
    {
        $this->cliente();
        $this->get('/admin')->assertForbidden();

        $admin = User::create(['name' => 'Admin', 'email' => 'a@test.com', 'password' => 'password123', 'is_admin' => true]);
        $this->flushSession();
        $this->actingAs($admin);

        $this->get('/admin')->assertOk()->assertSee('Embudo');
        $this->get('/admin/analytics')->assertOk();
        $this->get('/admin/exception-logs')->assertOk();
        $this->get('/admin/orders')->assertOk();
        $this->get('/admin/products')->assertOk();
    }

    public function test_los_errores_se_guardan_en_exception_logs(): void
    {
        Route::get('/prueba-error', fn () => throw new RuntimeException('La piedra se ha caído'));

        $this->get('/prueba-error')->assertStatus(500);

        $this->assertDatabaseHas('exception_logs', [
            'type' => RuntimeException::class,
            'message' => 'La piedra se ha caído',
        ]);
        $this->assertEquals(1, ExceptionLog::count());
    }
}
