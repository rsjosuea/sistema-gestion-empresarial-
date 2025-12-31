<?php

namespace Database\Seeders;

use App\Models\Venta;
use App\Models\Cliente;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VentaSeeder extends Seeder
{
    public function run(): void
    {
        $cliente1 = Cliente::where('nombre', 'Juan Pérez')->first();
        $cliente2 = Cliente::where('nombre', 'María Gómez')->first();

        Venta::create([
            'cliente_id' => $cliente1->id,
            'fecha' => '2023-11-20',
            'total' => 1000.00,
        ]);

        Venta::create([
            'cliente_id' => $cliente2->id,
            'fecha' => '2023-11-21',
            'total' => 1500.00,
        ]);
    }
}