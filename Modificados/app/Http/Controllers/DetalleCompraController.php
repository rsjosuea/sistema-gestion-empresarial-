<?php
namespace App\Http\Controllers;
use App\Models\DetalleCompra;
use Illuminate\Http\Request;

class DetalleCompraController extends Controller
{
    public function index()
    {
        $detalles = DetalleCompra::all();
        return view('detalle_compras.index', compact('detalles'));
    }
    public function create()
    {
        return view('detalle_compras.create');
    }
    public function store(Request $request)
    {
        DetalleCompra::create($request->all());
        return redirect()->route('detalle_compras.index');
    }
    public function show(DetalleCompra $detalle)
    {
        return view('detalle_compras.show', compact('detalle'));
    }
    public function edit(DetalleCompra $detalle)
    {
        return view('detalle_compras.edit', compact('detalle'));
    }
    public function update(Request $request, DetalleCompra $detalle)
    {
        $detalle->update($request->all());
        return redirect()->route('detalle_compras.index');
    }
    public function destroy(DetalleCompra $detalle)
    {
        $detalle->delete();
        return redirect()->route('detalle_compras.index');
    }
}