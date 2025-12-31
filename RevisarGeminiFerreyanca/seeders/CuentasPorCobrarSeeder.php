<?php

namespace Database\Seeders;

use App\Models\CuentasPorCobrar;
use App\Models\Cliente;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CuentasPorCobrarSeeder extends Seeder
{
    public function run(): void
    {
        $cliente1 = Cliente::where('nombre', 'Juan Pérez')->first();
        $cliente2 = Cliente::where('nombre', 'María Gómez')->first();

        CuentasPorCobrar::create([
            'cliente_id' => $cliente1->id,
            'fecha' => '2023-11-20',
            'monto' => 500.00,
        ]);

        CuentasPorCobrar::create([
            'cliente_id' => $cliente2->id,
            'fecha' => '2023-11-21',
            'monto' => 1000.00,
        ]);
    }
}