<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Usuario;
use App\Http\Controllers\Libro;
use App\Http\Controllers\Ejemplar;
use App\Http\Controllers\EjemplarUsuario;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('usuarios.index');
});

Route::get('usuarios', [Usuario::class, 'index'])->name('usuarios.index');
Route::get('usuario/create', [Usuario::class, 'create'])->name('usuarios.create');
Route::post('usuario', [Usuario::class, 'store'])->name('usuarios.store');
Route::get('usuario/{usuario}', [Usuario::class, 'show'])->name('usuarios.show');
Route::get('usuario/{usuario}/editar', [Usuario::class, 'edit'])->name('usuarios.edit');
Route::put('usuario/{usuario}', [Usuario::class, 'update'])->name('usuarios.update');
Route::delete('usuario/{usuario}', [Usuario::class, 'destroy'])->name('usuarios.destroy');

Route::get('libros', [Libro::class, 'index'])->name('libros.index');
Route::get('libro/create', [Libro::class, 'create'])->name('libros.create');
Route::post('libro', [Libro::class, 'store'])->name('libros.store');
Route::get('libro/{libro}', [Libro::class, 'show'])->name('libros.show');
Route::get('libro/{libro}/editar', [Libro::class, 'edit'])->name('libros.edit');
Route::put('libro/{libro}', [Libro::class, 'update'])->name('libros.update');
Route::delete('libro/{libro}', [Libro::class, 'destroy'])->name('libros.destroy');

Route::get('ejemplares', [Ejemplar::class, 'index'])->name('ejemplares.index');
Route::get('ejemplar/create', [Ejemplar::class, 'create'])->name('ejemplares.create');
Route::post('ejemplar', [Ejemplar::class, 'store'])->name('ejemplares.store');
Route::get('ejemplar/{ejemplar}', [Ejemplar::class, 'show'])->name('ejemplares.show');
Route::get('ejemplar/{ejemplar}/editar', [Ejemplar::class, 'edit'])->name('ejemplares.edit');
Route::put('ejemplar/{ejemplar}', [Ejemplar::class, 'update'])->name('ejemplares.update');
Route::delete('ejemplar/{ejemplar}', [Ejemplar::class, 'destroy'])->name('ejemplares.destroy');

Route::get('ejemplar-usuarios', [EjemplarUsuario::class, 'index'])->name('ejemplar-usuarios.index');
Route::get('ejemplar-usuario/create', [EjemplarUsuario::class, 'create'])->name('ejemplar-usuarios.create');
Route::post('ejemplar-usuario', [EjemplarUsuario::class, 'store'])->name('ejemplar-usuarios.store');
Route::get('ejemplar-usuario/{id}', [EjemplarUsuario::class, 'show'])->name('ejemplar-usuarios.show');
Route::get('ejemplar-usuario/{id}/editar', [EjemplarUsuario::class, 'edit'])->name('ejemplar-usuarios.edit');
Route::put('ejemplar-usuario/{id}', [EjemplarUsuario::class, 'update'])->name('ejemplar-usuarios.update');
Route::delete('ejemplar-usuario/{id}', [EjemplarUsuario::class, 'destroy'])->name('ejemplar-usuarios.destroy');

