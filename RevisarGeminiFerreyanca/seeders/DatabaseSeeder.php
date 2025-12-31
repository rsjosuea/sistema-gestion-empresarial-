<?php

namespace Database\Seeders;

use App\Models\Compra;
use App\Models\Proveedor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompraSeeder extends Seeder
{
    public function run(): void
    {
        $proveedor1 = Proveedor::where('nombre', 'Distribuidora XYZ')->first();
        $proveedor2 = Proveedor::where('nombre', 'Importaciones ABC')->first();

        Compra::create([
            'proveedor_id' => $proveedor1->id,
            'fecha' => '2023-11-20',
            'total' => 1500.00,
        ]);

        Compra::create([
            'proveedor_id' => $proveedor2->id,
            'fecha' => '2023-11-21',
            'total' => 2000.00,
        ]);
    }
}