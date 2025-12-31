<?php

namespace Database\Seeders;

use App\Models\Egreso;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EgresoSeeder extends Seeder
{
    public function run(): void
    {
        Egreso::create([
            'fecha' => '2023-11-20',
            'tipo' => 'Salario',
            'concepto' => 'Pago de salario empleado 1',
            'monto' => 1000.00,
        ]);

        Egreso::create([
            'fecha' => '2023-11-21',
            'tipo' => 'Salario',
            'concepto' => 'Pago de salario empleado 2',
            'monto' => 1500.00,
        ]);
    }
}