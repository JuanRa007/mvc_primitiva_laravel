<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


Auth::routes();

Route::get('/', function () {
    // return view('welcome');
    return view('plantilla');
});


// Vistas de las páginas
// Route::view('/', 'paginas.blog');
// Route::view('/administradores', 'paginas.administradores');
// Route::view('/nuevaapuesta', 'paginas.nuevaapuesta');

// Get
// Route::get('/', [App\Http\Controllers\BlogController::class, 'traerBlog'])->name('blog');
// Route::get('/administradores', [App\Http\Controllers\AdministradoresController::class, 'traerAdministradores'])->name('administradores');


// Resource
Route::resource('/', App\Http\Controllers\BlogController::class);
Route::resource('/blog', App\Http\Controllers\BlogController::class);
Route::resource('/administradores', App\Http\Controllers\AdministradoresController::class);
Route::resource('/nuevaapuesta', App\Http\Controllers\NuevaapuestaController::class);



// Puestos por LARAVEL
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
