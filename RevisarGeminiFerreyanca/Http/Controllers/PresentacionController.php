<?php

namespace App\Http\Controllers;

use App\Models\Presentacion;
use Illuminate\Http\Request;
use App\Http\Requests\PresentacionRequest;

class PresentacionController extends Controller
{
    public function index()
    {
        $presentaciones = Presentacion::all();
        return view('presentaciones.index', compact('presentaciones'));
    }

    public function create()
    {
        return view('presentaciones.create');
    }

    public function store(Request $request)
    {
        Presentacion::create($request->all());
        return redirect()->route('presentaciones.index');
    }

    public function edit(Presentacion $presentacion)
    {
        return view('presentaciones.edit', compact('presentacion'));
    }

    public function update(Request $request, Presentacion $presentaciones)
{
    $presentacion->update($request->validated());
    return redirect()->route('presentaciones.index');
}

    public function destroy(Presentacion $presentacion)
    {
        $presentacion->delete();
        return redirect()->route('presentaciones.index');
    }
}