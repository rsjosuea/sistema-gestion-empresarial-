<?php

namespace App\Http\Controllers;

use App\Models\Ingreso;
use App\Http\Requests\IngresoRequest; // Importa el Request
use Illuminate\Http\Request;

class IngresoController extends Controller
{
    public function index()
    {
        $ingresos = Ingreso::all();
        return view('ingresos.index', compact('ingresos'));
    }

    public function create()
    {
        return view('ingresos.create');
    }

    public function store(IngresoRequest $request) // Usa el Request en store
    {
        Ingreso::create($request->validated()); // Usa validated()
        return redirect()->route('ingresos.index');
    }

    public function edit(Ingreso $ingreso)
    {
        return view('ingresos.edit', compact('ingreso'));
    }

    public function update(IngresoRequest $request, Ingreso $ingreso) // Usa el Request en update
    {
        $ingreso->update($request->validated()); // Usa validated()
        return redirect()->route('ingresos.index');
    }

    public function destroy(Ingreso $ingreso)
    {
        $ingreso->delete();
        return redirect()->route('ingresos.index');
    }
}