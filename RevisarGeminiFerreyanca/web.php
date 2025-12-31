<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\PresentacionController;

Route::get('/', function () {
    return view('template');
});

Route::get('/panel', function () {
    return view('panel.index');
})->name('panel'); // Add ->name('panel') here

Route::resource('categorias', CategoriaController::class);

Route::resource('marcas', MarcaController::class);

Route::resource('presentaciones', PresentacionController::class);



Route::get('/login', function () {
    return view('auth.login');
});


// Paginas de errores

Route::get('/401', function () {
    return view('pages.401');
});


Route::get('/404', function () {
    return view('pages.404');
});

Route::get('/500', function () {
    return view('pages.500');
});


