<?php

namespace App\Http\Controllers;

use App\Models\Tienda;
use Illuminate\Http\Request;

class TiendaController extends Controller
{
    public function index()
    {
        $tiendas = Tienda::all();
        return view('tiendas.index', compact('tiendas'));
    }

    public function create()
    {
        return view('tiendas.create');
    }

    public function store(Request $request)
    {
        Tienda::create($request->all());
        return redirect()->route('tiendas.index');
    }

    public function edit(Tienda $tienda)
    {
        return view('tiendas.edit', compact('tienda'));
    }

    public function update(Request $request, Tienda $tienda)
    {
        $tienda->update($request->all());
        return redirect()->route('tiendas.index');
    }

    public function destroy(Tienda $tienda)
    {
        $tienda->delete();
        return redirect()->route('tiendas.index');
    }

    public function cambiarEstado(Tienda $tienda)
    {
        $tienda->estado = ($tienda->estado == 1) ? 0 : 1;
        $tienda->save();
        return redirect()->route('tiendas.index');
    }
}