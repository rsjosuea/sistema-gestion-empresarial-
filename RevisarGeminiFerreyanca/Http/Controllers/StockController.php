<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\Producto;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()
    {
        $stock = Stock::all();
        return view('stock.index', compact('stock'));
    }

    public function create()
    {
        $productos = Producto::all();
        return view('stock.create', compact('productos'));
    }

    public function store(Request $request)
    {
        Stock::create($request->all());
        return redirect()->route('stock.index');
    }

    public function edit(Stock $stock)
    {
        $productos = Producto::all();
        return view('stock.edit', compact('stock', 'productos'));
    }

    public function update(Request $request, Stock $stock)
    {
        $stock->update($request->all());
        return redirect()->route('stock.index');
    }

    public function destroy(Stock $stock)
    {
        $stock->delete();
        return redirect()->route('stock.index');
    }
}