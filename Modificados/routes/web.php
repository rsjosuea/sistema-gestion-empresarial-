<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\PresentacionController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StockMovimientoController;
use App\Http\Controllers\TiendaController;
use App\Http\Controllers\StockAjusteController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\DetalleCompraController;
use App\Http\Controllers\EgresoController;
use App\Http\Controllers\CuentasPorPagarController;
use App\Http\Controllers\AbonosCppController;
use App\Http\Controllers\IngresoController;
use App\Http\Controllers\ArqueoController;
use App\Http\Controllers\GastoController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\NominaController;
use App\Http\Controllers\HoraExtraController;
use App\Http\Controllers\SaldoController;






Route::get('/', function () {
    return view('template');
});

Route::get('/panel', function () {
    return view('panel.index');
})->name('panel');

// Rutas de recursos con parámetros específicos
Route::resource('presentaciones', PresentacionController::class)
    ->parameters(['presentaciones' => 'presentacion']);

Route::resource('proveedores', ProveedorController::class)
    ->parameters(['proveedores' => 'proveedor']);

// Rutas de recursos para los nuevos controladores
Route::resource('compras', CompraController::class);
Route::resource('detalle_compras', DetalleCompraController::class);
Route::resource('egresos', EgresoController::class);
Route::resource('abonoscpp', AbonosCppController::class);
Route::get('compras/{compra}', [CompraController::class, 'show'])->name('compras.show');
Route::get('compras/{compra}/pdf', [CompraController::class, 'pdf'])->name('compras.pdf');
Route::get('abonoscpp/create/{compra_id}', [AbonosCppController::class, 'create'])->name('abonoscpp.create');


Route::resource('ventas', VentaController::class);
Route::post('ventas/{venta}/abonar', [VentaController::class, 'abonar'])->name('ventas.abonar');

Route::resource('ventas', VentaController::class)->only(['index', 'show', 'create', 'store', 'edit', 'update']);

// Rutas para los abonoscpp
// Elimina la ruta duplicada, solo mantén el recurso:
Route::post('abonoscpp', [AbonosCppController::class, 'store'])->name('abonoscpp.store');

Route::resource('ingresos', IngresoController::class)->only(['index', 'show', 'create', 'store']);


// Resto de las rutas de recursos
Route::resources([
    'categorias' => CategoriaController::class,
    'marcas' => MarcaController::class,
    'productos' => ProductoController::class,
    'stock' => StockController::class,
    'stock_movimientos' => StockMovimientoController::class,
    'tiendas' => TiendaController::class,
    'stock_ajustes' => StockAjusteController::class,
    'clientes' => ClienteController::class,
    'ventas' => VentaController::class,
]);

Route::post('/tiendas/{tienda}/estado', [TiendaController::class, 'cambiarEstado'])->name('tiendas.estado');

Route::get('/egresos', [EgresoController::class, 'index'])->name('egresos.index');
Route::get('/egresos/{id}', [EgresoController::class, 'show'])->name('egresos.show');

Route::resource('arqueos', ArqueoController::class)->only(['index', 'create', 'store']);
Route::post('/arqueos/ingresos', [ArqueoController::class, 'calcularIngresos'])->name('arqueos.ingresos');
Route::post('/arqueos/calcular-ingresos', [ArqueoController::class, 'calcularIngresos'])->name('arqueos.ingresos');


Route::resource('gastos', GastoController::class)->only(['index', 'create', 'store']);

Route::resource('empleados', EmpleadoController::class)->only(['index', 'create', 'store']);

Route::resource('nominas', NominaController::class)->only(['index', 'create', 'store']);
Route::post('/nominas/tienda-empleado', [NominaController::class, 'getTiendaEmpleado'])->name('nominas.tienda-empleado');

Route::resource('horas_extras', HoraExtraController::class)->only(['index', 'create', 'store']);

Route::get('/cuentaspp', [CuentasPorPagarController::class, 'index'])->name('cuentaspp.index');

Route::get('/saldo', [SaldoController::class, 'index'])->name('saldo');



Route::get('/login', function () {
    return view('auth.login');
});

Route::get('/401', function () {
    return view('pages.401');
});

Route::get('/404', function () {
    return view('pages.404');
});

Route::get('/500', function () {
    return view('pages.500');
});
