<?php

use App\Http\Controllers\MangoController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', [MangoController::class, 'index'])->name('mangos.index');

Route::get('/create', [MangoController::class, 'create'])->name('mangos.create');

Route::post('/', [MangoController::class, 'store'])->name('mangos.store');

Route::get('/{id}', [MangoController::class, 'show'])->name('mangos.show');

Route::get('/{id}/edit', [MangoController::class, 'edit'])->name('mangos.edit');

Route::put('/{id}', [MangoController::class, 'update'])->name('mangos.update');

Route::delete('/{id}', [MangoController::class, 'destroy'])->name('mangos.delete');

