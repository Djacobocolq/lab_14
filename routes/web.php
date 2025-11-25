<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\NotaController;
use App\Http\Controllers\ActividadController;
Route::get('/', function () {
    return view('welcome');
});
Auth::routes();

Route::middleware(['auth'])->group(function () {

    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::resource('posts', PostController::class);

    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])
        ->name('comments.store');

    Route::resource('comments', CommentController::class)
        ->only(['edit', 'update', 'destroy']);

    Route::get('/notas', [NotaController::class, 'index'])->name('notas.index');

    Route::get('/notas/crear', [NotaController::class, 'create'])->name('notas.create');

    
    Route::post('/notas', [NotaController::class, 'store'])->name('notas.store');

    Route::get('/notas/{id}/editar', [NotaController::class, 'edit'])->name('notas.edit');

    Route::put('/notas/{id}', [NotaController::class, 'update'])->name('notas.update');

    Route::delete('/notas/{id}', [NotaController::class, 'destroy'])->name('notas.destroy');

    Route::get('/actividades', [ActividadController::class, 'index'])->name('actividades.index');
    Route::get('/actividades/create/{recordatorio_id}', [ActividadController::class, 'create'])->name('actividades.create');
    Route::post('/actividades', [ActividadController::class, 'store'])->name('actividades.store');
    Route::get('/actividades/{id}/edit', [ActividadController::class, 'edit'])->name('actividades.edit');
    Route::put('/actividades/{id}', [ActividadController::class, 'update'])->name('actividades.update');
    Route::delete('/actividades/{id}', [ActividadController::class, 'destroy'])->name('actividades.destroy');
    Route::delete('/notas/{id}', [NotaController::class, 'destroy'])->name('notas.destroy');


});



