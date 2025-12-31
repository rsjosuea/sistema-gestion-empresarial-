<?php
namespace App\Http\Controllers;
use App\Models\Egreso;
use App\Models\CuentasPorPagar;
use Illuminate\Http\Request;
class EgresoController extends Controller
{
    public function index()
    {
        $egresos = Egreso::with('compra')->orderBy('fecha', 'desc')->get();
        $totalEgresos = $egresos->sum('monto'); // Calcular la suma total de los montos
        $totalPorPagar = CuentasPorPagar::sum('saldo_pendiente');
        return view('egresos.index', compact('egresos', 'totalEgresos', 'totalPorPagar'));
    }

    public function create()
    {
        return view('egresos.create');
    }
    public function store(Request $request)
    {
        Egreso::create($request->all());
        return redirect()->route('egresos.index');
    }

    public function show($id)
    {
        $egreso = Egreso::with('compra')->findOrFail($id);
        return view('egresos.show', compact('egreso'));
    }
    
    public function edit(Egreso $egreso)
    {
        return view('egresos.edit', compact('egreso'));
    }
    public function update(Request $request, Egreso $egreso)
    {
        $egreso->update($request->all());
        return redirect()->route('egresos.index');
    }
    public function destroy(Egreso $egreso)
    {
        $egreso->delete();
        return redirect()->route('egresos.index');
    }
}