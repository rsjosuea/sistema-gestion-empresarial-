<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\Tienda;
use Illuminate\Http\Request;

class EmpleadoController extends Controller
{
    public function index()
    {
        $empleados = Empleado::with('tienda')->latest()->get();
        return view('empleados.index', compact('empleados'));
    }

    public function create()
    {
        $tiendas = Tienda::all();
        return view('empleados.create', compact('tiendas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'cedula' => 'required|string|max:20|unique:empleados,cedula',
            'cargo' => 'required|string|max:255',
            'salario_base' => 'required|numeric|min:0',
            'tienda_id' => 'required|exists:tiendas,id',
            'fecha_contratacion' => 'required|date',
        ]);

        Empleado::create($request->all());

        return redirect()->route('empleados.index')->with('success', 'Empleado registrado correctamente');
    }
}