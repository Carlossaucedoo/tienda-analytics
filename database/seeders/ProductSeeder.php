<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $c = Category::pluck('id', 'slug');

        // [categoría, nombre, descripción, precio, stock, peso (g), temperamento, origen, color]
        $piedras = [
            ['cantos-de-rio', 'Remedios', 'Pasó 400 años en el fondo del Ebro viendo pasar truchas. Habla poco pero escucha muy bien.', 12.50, 8, 340, 'zen', 'Río Ebro, Tudela', '#8b8f8a'],
            ['cantos-de-rio', 'Paco el Liso', 'Tan pulido que resbala de las manos. Lo de resbalar también lo hace con las responsabilidades.', 9.90, 15, 210, 'aventurera', 'Río Tajo, Aranjuez', '#a39e93'],
            ['cantos-de-rio', 'La Charca', 'Siempre parece mojada aunque lleve meses en una estantería. Nadie sabe por qué.', 14.00, 4, 480, 'timida', 'Arroyo de la Vega', '#6f7d7a'],
            ['cantos-de-rio', 'Don Anselmo', 'Canto rodado de buena familia. Exige posavasos.', 22.00, 3, 890, 'filosofa', 'Río Duero, Zamora', '#9a8c7c'],
            ['cantos-de-rio', 'Corriente Alterna', 'Un día está en paz con el mundo y al siguiente no. Como el río del que viene.', 11.00, 0, 300, 'dramatica', 'Río Júcar', '#7a7f86'],
            ['volcanicas', 'Lava Lova', 'Basalto de Lanzarote con más agujeros que un queso. Cada uno guarda un rencor distinto.', 18.50, 6, 650, 'gruñona', 'Timanfaya, Lanzarote', '#3b3634'],
            ['volcanicas', 'Obsidiana Ramírez', 'Negra, brillante y con mucho filo, en todos los sentidos.', 34.00, 2, 420, 'dramatica', 'Cabo de Gata', '#1f1d22'],
            ['volcanicas', 'Pómez Ligerita', 'Flota en el agua. Se lo tiene muy creído.', 7.50, 20, 60, 'aventurera', 'Isla de Lipari', '#cfc6b6'],
            ['volcanicas', 'Magma Mía', 'Se calienta si la dejas al sol y luego no se le puede decir nada.', 26.00, 5, 1300, 'gruñona', 'Garrotxa, Girona', '#5a3b31'],
            ['volcanicas', 'Toba Tobías', 'Roca volcánica blandita y de buen conformar. Ideal como primera piedra.', 10.00, 12, 520, 'timida', 'Capadocia', '#c4a582'],
            ['meteoritos', 'Kepler-22', 'Afirma venir de un planeta habitable. Tiene acento de Albacete.', 89.00, 1, 950, 'filosofa', 'Desierto de Atacama (o eso dice)', '#5c5148'],
            ['meteoritos', 'Polvo de Estrellas S.L.', 'Supuesto fragmento de cometa. Viene con un certificado que firmó ella misma.', 45.00, 3, 180, 'dramatica', 'Algún sitio de arriba', '#4b4a52'],
            ['meteoritos', 'El Visitante', 'Pesa más de lo que debería para su tamaño. Eso es todo lo que sabemos.', 120.00, 2, 2400, 'zen', 'Campo del Cielo, Argentina', '#3f3a35'],
            ['meteoritos', 'Ovni Pérez', 'Llegó en una caja de zapatos a nuestra puerta sin remite. Lo hemos aceptado sin preguntas.', 59.00, 0, 760, 'aventurera', 'Desconocido', '#625a50'],
            ['guijarros', 'Chispa', 'Cabe en un bolsillo y te acompaña a exámenes. 100 % de aprobados según sus propias estadísticas.', 4.50, 30, 35, 'aventurera', 'Playa de la Concha', '#b8ad9e'],
            ['guijarros', 'Mini Mari', 'Guijarro blanco muy pequeño y muy educado. Da los buenos días.', 3.90, 40, 22, 'timida', 'Cala Macarella, Menorca', '#e2ddd3'],
            ['guijarros', 'Lunares', 'Gris con motas blancas. No le gusta que la comparen con un dálmata.', 5.50, 25, 48, 'dramatica', 'Playa de Rodas, Cíes', '#8e8c88'],
            ['guijarros', 'Preocupi', 'Tiene una hendidura perfecta para el pulgar. Lleva años absorbiendo nervios ajenos.', 6.90, 18, 70, 'zen', 'Costa da Morte', '#7b8580'],
            ['guijarros', 'Grano de Arroz', 'Probablemente la piedra más pequeña que vas a adoptar. No la pierdas.', 2.00, 50, 3, 'filosofa', 'Bahía de Cádiz', '#d6c8ae'],
            ['rocas-con-pasado', 'La Primera Piedra', 'Asegura haber sido la primera piedra de un ayuntamiento que nunca se terminó.', 65.00, 1, 3800, 'dramatica', 'Polígono industrial sin nombre', '#a69580'],
            ['rocas-con-pasado', 'Sísifo Jr.', 'Lleva siglos subiendo y bajando la misma cuesta. Busca un sitio llano para jubilarse.', 49.00, 2, 5200, 'filosofa', 'Corinto, Grecia', '#8a7a68'],
            ['rocas-con-pasado', 'Pedrusco de la Discordia', 'Estuvo en medio de una pelea de lindes entre dos pueblos durante 80 años.', 38.00, 3, 2900, 'gruñona', 'Frontera entre dos pueblos de Soria', '#76695c'],
            ['rocas-con-pasado', 'Mojón 14', 'Antiguo mojón de carretera. Sigue indicando que quedan 14 km aunque no sepa a dónde.', 55.00, 1, 7400, 'zen', 'N-IV, tramo antiguo', '#bfb4a2'],
            ['rocas-con-pasado', 'Abuela Granito', 'Ha visto pasar romanos, visigodos y tres bandas de rock. Tiene historias para rato.', 72.00, 2, 4100, 'filosofa', 'Sierra de Guadarrama', '#9d948c'],
        ];

        foreach ($piedras as [$categoria, $nombre, $descripcion, $precio, $stock, $peso, $temperamento, $origen, $color]) {
            Product::create([
                'category_id' => $c[$categoria],
                'name' => $nombre,
                'slug' => Str::slug($nombre),
                'description' => $descripcion,
                'price' => $precio,
                'stock' => $stock,
                'weight' => $peso,
                'temperament' => $temperamento,
                'origin' => $origen,
                'color' => $color,
            ]);
        }
    }
}
