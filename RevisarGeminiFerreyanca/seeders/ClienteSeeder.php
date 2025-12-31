<?php

namespace Database\Seeders;

use App\Models\Cliente;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClienteSeeder extends Seeder
{
    public function run(): void
    {
        Cliente::create([
            'nombre' => 'Juan Pérez',
            'direccion' => 'Calle 1 #1',
            'telefono' => '12345678',
        ]);

        Cliente::create([
            'nombre' => 'María Gómez',
            'direccion' => 'Calle 2 #2',
            'telefono' => '87654321',
        ]);
    }
}