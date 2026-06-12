<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MoedaController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Tela principal de pesquisa
Route::get('/moedas', [MoedaController::class, 'index'])->middleware(['auth', 'verified'])->name('moedas.index');

// Rota que faz a consulta na API e salva no histórico
Route::post('/moedas/pesquisar', [MoedaController::class, 'pesquisar'])->middleware(['auth'])->name('moedas.pesquisar');

// Tela do Diário de Bordo (Histórico)
Route::get('/moedas/historico', [MoedaController::class, 'historico'])->middleware(['auth'])->name('moedas.historico');
require __DIR__.'/auth.php';
