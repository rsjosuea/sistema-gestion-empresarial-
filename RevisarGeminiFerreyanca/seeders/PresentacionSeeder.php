<?php

namespace Database\Seeders;

use App\Models\Presentacion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PresentacionSeeder extends Seeder
{
    public function run(): void
    {
        Presentacion::create(['nombre' => 'Caja']);
        Presentacion::create(['nombre' => 'Botella']);
        Presentacion::create(['nombre' => 'Paquete']);
    }
}