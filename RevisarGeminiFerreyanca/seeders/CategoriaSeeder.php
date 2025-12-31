<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        Categoria::create(['nombre' => 'Electrónicos']);
        Categoria::create(['nombre' => 'Ropa']);
        Categoria::create(['nombre' => 'Alimentos']);
    }
}