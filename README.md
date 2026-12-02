# Pedrusco & Co. · Tienda online con analíticas (Laravel 13 + Filament)

Tienda de adopción de piedras con personalidad: cantos de río tímidos, rocas volcánicas gruñonas y meteoritos de dudosa procedencia. Cada paso que da un producto desde que aparece en un listado hasta que se compra queda registrado en la tabla `analytics`, y todo se consulta desde un panel de administración hecho con Filament.

## Instalación

```bash
git clone https://github.com/Carlossaucedoo/tienda-analytics.git
cd tienda-analytics
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

- Tienda: http://localhost:8000
- Panel de administración: http://localhost:8000/admin

## Usuarios de prueba

La contraseña es `password123`.

| Usuario       | Email              | Rol           |
|---------------|--------------------|---------------|
| Administrador | admin@pedrusco.com | Admin (panel) |
| Lucía Pérez   | lucia@pedrusco.com | Cliente       |

El seeder también crea 10 clientes más y simula un mes de visitas y pedidos (`HistorialSeeder`) para que las gráficas del panel tengan datos desde el principio.

## Modelos

| Modelo         | Para qué sirve |
|----------------|----------------|
| `User`         | Cuenta del cliente. Registro, login, actualizar datos y borrar cuenta. `is_admin` da acceso al panel. |
| `UserToken`    | Token del usuario. Se crea solo al crear el usuario (`booted`) y se guarda en la sesión al hacer login. |
| `Category`     | Familias de piedras (Volcánicas, Meteoritos...). |
| `Product`      | Las piedras: precio, stock, peso, temperamento, procedencia y color. |
| `Cart`         | Carrito asociado al usuario (una fila por producto y usuario). |
| `Order`        | Compra con su estado de envío: pendiente, preparando, enviado, entregado o cancelado. |
| `OrderItem`    | Productos de cada pedido (guarda el nombre y el precio del momento de la compra). |
| `Analytic`     | Registro de eventos con `key`, usuario, producto, sesión y datos extra en JSON. |
| `ExceptionLog` | Registro de errores (tipo, mensaje, archivo, línea, URL y traza). |

> El modelo de errores se llama `ExceptionLog` y no `Exception` para no chocar con la clase `Exception` de PHP que se usa en los `try/catch`.

## Analíticas

`Analytic::registrar($key, $productId, $data)` guarda un evento con el usuario y la sesión actuales. Las keys que se registran son:

| Key                | Cuándo |
|--------------------|--------|
| `search`           | Se usa el buscador o algún filtro (guarda los filtros y el número de resultados) |
| `product_list`     | Un producto aparece en el catálogo o en la portada |
| `product_view`     | Se abre la ficha de un producto (guarda desde dónde se llegó) |
| `add_to_cart`      | Se añade al carrito o se sube la cantidad |
| `remove_from_cart` | Se quita del carrito o se baja la cantidad |
| `checkout`         | Se entra en la pantalla de finalizar compra |
| `purchase`         | Se completa el pedido |
| `register`, `login`, `login_failed`, `logout`, `account_update`, `account_delete` | Acciones de la cuenta |

El embudo de un producto es: `product_list` → `product_view` → `add_to_cart` → `checkout` → `purchase`.

## Registro de errores

En `bootstrap/app.php` cualquier excepción que se reporta pasa por `ExceptionLog::guardar()`. Así se guardan tanto los errores no controlados como los que se capturan en los `try/catch` de los controladores con `report($e)`.

## Panel de administración (Filament)

Solo entran los usuarios con `is_admin` (`canAccessPanel` en el modelo `User`).

- **Dashboard**: sesiones, fichas vistas, añadidos al carrito, pedidos, conversión y ticket medio; gráfica del embudo, actividad por día y tabla con el embudo de cada producto. Se puede filtrar por los últimos 7, 30 o 90 días.
- **Eventos**: todas las analíticas con filtros por evento, producto, usuario, tipo de visitante y fechas.
- **Errores**: listado de excepciones con su traza.
- **Piedras, Familias, Usuarios**: CRUD completo.
- **Pedidos**: detalle de cada pedido y cambio del estado de envío desde la propia tabla.

## Rutas de la tienda

| Método | URL                 | Acción                     | Middleware  |
|--------|---------------------|----------------------------|-------------|
| GET    | `/`                 | Portada                    |             |
| GET    | `/piedras`          | Buscador con filtros       |             |
| GET    | `/piedras/{slug}`   | Ficha del producto         |             |
| GET/POST | `/login`, `/registro` | Login y registro      |             |
| POST   | `/logout`           | Cerrar sesión              | `CheckAuth` |
| GET/PUT/DELETE | `/cuenta`   | Ver, actualizar y borrar la cuenta | `CheckAuth` |
| GET    | `/carrito`          | Ver el carrito             | `CheckAuth` |
| POST/PATCH/DELETE | `/carrito/{...}` | Añadir, cambiar cantidad, quitar | `CheckAuth` |
| GET/POST | `/checkout`       | Finalizar compra           | `CheckAuth` |
| GET    | `/pedidos`, `/pedidos/{id}` | Mis pedidos y seguimiento | `CheckAuth` |

`CheckAuth` comprueba que el token guardado en la sesión existe en `user_tokens` y es del usuario que ha iniciado sesión.

## Tests

```bash
php artisan test
```

`tests/Feature/TiendaTest.php` prueba el registro, el login, el buscador, el recorrido completo hasta la compra (y que se guardan las analíticas de cada paso), el control de stock, la cuenta, el acceso al panel y el registro de errores.
