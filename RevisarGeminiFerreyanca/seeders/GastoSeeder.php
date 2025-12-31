<?php

namespace Database\Seeders;

use App\Models\Gasto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GastoSeeder extends Seeder
{
    public function run(): void
    {
        Gasto::create([
            'fecha' => '2023-11-20',
            'tipo' => 'Alquiler',
            'concepto' => 'Pago de alquiler local',
            'monto' => 500.00,
        ]);

        Gasto::create([
            'fecha' => '2023-11-21',
            'tipo' => 'Servicios',
            'concepto' => 'Pago de internet',
            'monto' => 100.00,
        ]);
    }
}