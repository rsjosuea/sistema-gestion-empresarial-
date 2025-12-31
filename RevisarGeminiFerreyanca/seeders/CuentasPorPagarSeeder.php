<?php

namespace Database\Seeders;

use App\Models\CuentasPorPagar;
use App\Models\Proveedor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CuentasPorPagarSeeder extends Seeder
{
    public function run(): void
    {
        $proveedor1 = Proveedor::where('nombre', 'Distribuidora XYZ')->first();
        $proveedor2 = Proveedor::where('nombre', 'Importaciones ABC')->first();

        CuentasPorPagar::create([
            'proveedor_id' => $proveedor1->id,
            'fecha' => '2023-11-20',
            'monto' => 500.00,
        ]);

        CuentasPorPagar::create([
            'proveedor_id' => $proveedor2->id,
            'fecha' => '2023-11-21',
            'monto' => 1000.00,
        ]);
    }
}