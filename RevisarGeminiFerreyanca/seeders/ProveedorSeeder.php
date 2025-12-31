<?php

namespace Database\Seeders;

use App\Models\Proveedor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProveedorSeeder extends Seeder
{
    public function run(): void
    {
        Proveedor::create([
            'nombre' => 'Distribuidora XYZ',
            'direccion' => 'Calle 1 #1',
            'telefono' => '12345678',
        ]);

        Proveedor::create([
            'nombre' => 'Importaciones ABC',
            'direccion' => 'Calle 2 #2',
            'telefono' => '87654321',
        ]);
    }
}