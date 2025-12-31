<?php

namespace Database\Seeders;

use App\Models\Ingreso;
use Illuminate\Database\Seeder;

class IngresoSeeder extends Seeder
{
    public function run(): void
    {
        Ingreso::create([
            'fecha' => '2024-07-26', // Ejemplo de fecha
            'tipo' => 'Venta',
            'concepto' => 'Venta de productos',
            'monto' => 1500.00,
        ]);

        Ingreso::create([
            'fecha' => '2024-07-27',
            'tipo' => 'Servicio',
            'concepto' => 'Servicio de consultoría',
            'monto' => 800.00,
        ]);

        // Puedes agregar más ingresos aquí
    }
}