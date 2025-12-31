<?php

namespace App\Http\Controllers;

use App\Models\Nomina;
use App\Models\Empleado;
use Illuminate\Http\Request;
use App\Http\Requests\NominaRequest; // Importa el request

class NominaController extends Controller
{
    public function index()
    {
        $nominas = Nomina::all();
        return view('nominas.index', compact('nominas'));
    }

    public function create()
    {
        $empleados = Empleado::all();
        return view('nominas.create', compact('empleados'));
    }

    public function store(NominaRequest $request) // Usa el request en store
    {
        Nomina::create($request->validated()); // Usa validated()
        return redirect()->route('nominas.index');
    }

    public function edit(Nomina $nomina)
    {
        $empleados = Empleado::all();
        return view('nominas.edit', compact('nomina', 'empleados'));
    }

    public function update(NominaRequest $request, Nomina $nomina) // Usa el request en update
    {
        $nomina->update($request->validated()); // Usa validated()
        return redirect()->route('nominas.index');
    }

    public function destroy(Nomina $nomina)
    {
        $nomina->delete();
        return redirect()->route('nominas.index');
    }
}