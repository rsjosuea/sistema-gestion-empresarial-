<?php

// app/Http/Controllers/StockAjusteController.php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\StockAjuste;
use App\Models\Producto;
use App\Models\Tienda;
use Illuminate\Http\Request;

class StockAjusteController extends Controller
{
    public function index()
    {
        $ajustes = StockAjuste::with(['producto', 'tienda'])->get();
        return view('stock_ajustes.index', compact('ajustes'));
    }

    public function create()
    {
        $productos = Producto::all();
        $tiendas = Tienda::all();
        return view('stock_ajustes.create', compact('productos', 'tiendas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'tienda_id' => 'required|exists:tiendas,id',
            'cantidad_nueva' => 'required|numeric',
            'descripcion' => 'nullable|string',
        ]);

        $stock = Stock::where('producto_id', $request->producto_id)
            ->where('tienda_id', $request->tienda_id)
            ->first();

        if (!$stock) {
            return redirect()->back()->withErrors(['message' => 'No se encontró stock para este producto en esta tienda.']);
        }

        StockAjuste::create([
            'producto_id' => $request->producto_id,
            'tienda_id' => $request->tienda_id,
            'cantidad_anterior' => $stock->cantidad,
            'cantidad_nueva' => $request->cantidad_nueva,
            'descripcion' => $request->descripcion,
        ]);

        $stock->cantidad = $request->cantidad_nueva;
        $stock->save();

        return redirect()->route('stock_ajustes.index');
    }
}