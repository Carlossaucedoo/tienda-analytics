<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['name' => 'Cantos de río', 'slug' => 'cantos-de-rio', 'description' => 'Lisas, tranquilas y acostumbradas a que les pasen cosas por encima.'],
            ['name' => 'Volcánicas', 'slug' => 'volcanicas', 'description' => 'Nacieron a 1.200 grados y se les nota.'],
            ['name' => 'Meteoritos (presuntos)', 'slug' => 'meteoritos', 'description' => 'Dicen que vienen del espacio. No tenemos forma de comprobarlo.'],
            ['name' => 'Guijarros de bolsillo', 'slug' => 'guijarros', 'description' => 'Para llevar encima y tocar cuando estás nervioso.'],
            ['name' => 'Rocas con pasado', 'slug' => 'rocas-con-pasado', 'description' => 'Han estado en sitios. No preguntes.'],
        ];

        foreach ($categorias as $categoria) {
            Category::create($categoria);
        }
    }
}
