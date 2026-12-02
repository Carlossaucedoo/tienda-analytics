<?php

namespace Tests\Unit;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use PHPUnit\Framework\TestCase;

class ModelosTest extends TestCase
{
    public function test_temperamento_devuelve_el_nombre_bonito(): void
    {
        $piedra = new Product(['temperament' => 'gruñona']);

        $this->assertEquals('Gruñona', $piedra->temperamento());
    }

    public function test_estado_del_pedido(): void
    {
        $this->assertEquals('En camino', (new Order(['status' => 'enviado']))->estado());
    }

    public function test_subtotal_de_una_linea_del_carrito(): void
    {
        $linea = new Cart(['quantity' => 3]);
        $linea->setRelation('product', new Product(['price' => 4.5]));

        $this->assertEquals(13.5, $linea->subtotal());
    }
}
