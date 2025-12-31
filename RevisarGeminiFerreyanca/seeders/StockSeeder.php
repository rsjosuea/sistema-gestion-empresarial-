<?php

namespace Database\Seeders;

use App\Models\Stock;
use App\Models\Producto;
use App\Models\Tienda; // Importa el modelo Tienda
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StockSeeder extends Seeder
{
    public function run(): void
    {
        // Obtén los productos.  Usa `firstOrFail()` para manejar el caso de que no existan.
        $producto1 = Producto::where('nombre', 'Televisor Samsung 55"')->firstOrFail();
        $producto2 = Producto::where('nombre', 'Zapatillas Nike Air Max')->firstOrFail();
        $producto3 = Producto::where('nombre', 'Coca-Cola')->firstOrFail();

        // Obtén las tiendas.  También usa `firstOrFail()`
        $tienda1 = Tienda::where('nombre', 'Tienda A')->firstOrFail();  // Reemplaza 'Tienda A' con el nombre real
        $tienda2 = Tienda::where('nombre', 'Tienda B')->firstOrFail();  // Reemplaza 'Tienda B' con el nombre real

        // Crea registros de Stock, asociándolos a productos y tiendas
        Stock::create([
            'producto_id' => $producto1->id,
            'tienda_id' => $tienda1->id,
            'cantidad_tienda' => 10,  // Cantidad en la tienda
            'cantidad_deposito' => 20, // Cantidad en el depósito
        ]);

        Stock::create([
            'producto_id' => $producto2->id,
            'tienda_id' => $tienda2->id,
            'cantidad_tienda' => 5,
            'cantidad_deposito' => 15,
        ]);

        Stock::create([
            'producto_id' => $producto3->id,
            'tienda_id' => $tienda1->id,
            'cantidad_tienda' => 25,
            'cantidad_deposito' => 50,
        ]);

        // ... puedes agregar más registros de Stock aquí
    }
}