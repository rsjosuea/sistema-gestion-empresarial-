<?php

namespace Database\Seeders;

use App\Models\Marca;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MarcaSeeder extends Seeder
{
    public function run(): void
    {
        Marca::create(['nombre' => 'Samsung']);
        Marca::create(['nombre' => 'Nike']);
        Marca::create(['nombre' => 'Coca-Cola']);
    }
}