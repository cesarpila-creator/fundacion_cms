<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdultosMayoresController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| FRONTEND PÚBLICO
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('public.home');
})->name('home');

Route::get('/quienes-somos', function () {
    return view('public.quienes-somos');
});

Route::get('/proyectos', function () {
    return view('public.proyectos');
});

Route::get('/donaciones', function () {
    return view('public.donaciones');
});

Route::get('/eventos', function () {
    return view('public.eventos');
});

Route::get('/historias', function () {
    return view('public.historias');
});

Route::get('/actividades', function () {
    return view('public.actividades');
});

Route::get('/equipo', function () {
    return view('public.equipo');
});

Route::get('/contacto', function () {
    return view('public.contacto');
});

Route::get('/muro-esperanza', function () {
    return view('public.muro');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| ADMINISTRACIÓN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::resource(
        'adultos-mayores',
        AdultosMayoresController::class
    );

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';