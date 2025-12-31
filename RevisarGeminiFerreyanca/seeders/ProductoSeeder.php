<?php

namespace Database\Seeders;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Presentacion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $categoria1 = Categoria::where('nombre', 'Electrónicos')->first();
        $categoria2 = Categoria::where('nombre', 'Ropa')->first();
        $categoria3 = Categoria::where('nombre', 'Alimentos')->first();

        $marca1 = Marca::where('nombre', 'Samsung')->first();
        $marca2 = Marca::where('nombre', 'Nike')->first();
        $marca3 = Marca::where('nombre', 'Coca-Cola')->first();

        $presentacion1 = Presentacion::where('nombre', 'Caja')->first();
        $presentacion2 = Presentacion::where('nombre', 'Botella')->first();
        $presentacion3 = Presentacion::where('nombre', 'Paquete')->first();

        Producto::create([
            'nombre' => 'Televisor Samsung 55"',
            'descripcion' => 'Televisor LED 4K UHD',
            'categoria_id' => $categoria1->id,
            'marca_id' => $marca1->id,
            'presentacion_id' => $presentacion1->id,
        ]);

        Producto::create([
            'nombre' => 'Zapatillas Nike Air Max',
            'descripcion' => 'Zapatillas deportivas para hombre',
            'categoria_id' => $categoria2->id,
            'marca_id' => $marca2->id,
            'presentacion_id' => $presentacion1->id,
        ]);

        Producto::create([
            'nombre' => 'Coca-Cola 2L',
            'descripcion' => 'Refresco de cola',
            'categoria_id' => $categoria3->id,
            'marca_id' => $marca3->id,
            'presentacion_id' => $presentacion2->id,
        ]);
    }
}