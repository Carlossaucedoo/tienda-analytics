<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@pedrusco.com',
            'password' => 'password123',
            'is_admin' => true,
        ]);

        User::create([
            'name' => 'Lucía Pérez',
            'email' => 'lucia@pedrusco.com',
            'password' => 'password123',
            'address' => 'Calle Mayor 12, 2ºB',
            'city' => 'Madrid',
        ]);

        User::factory(10)->create();
    }
}
