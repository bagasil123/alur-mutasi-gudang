<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StockController;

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
    Route::get('/mutations/create', [\App\Http\Controllers\MutationRequestController::class, 'create'])->name('mutations.create');
    Route::post('/mutations', [\App\Http\Controllers\MutationRequestController::class, 'store'])->name('mutations.store');
    Route::get('/stocks/overview', [StockController::class, 'overview'])->name('stocks.overview');
});

Route::get('/mutations', [\App\Http\Controllers\MutationRequestController::class, 'index'])->name('mutations.index');
Route::get('/mutations/{mutation}', [\App\Http\Controllers\MutationRequestController::class, 'show'])->name('mutations.show');
Route::post('/mutations/{mutation}/ship', [\App\Http\Controllers\MutationRequestController::class, 'ship'])->name('mutations.ship');
Route::post('/mutations/{mutation}/receive', [\App\Http\Controllers\MutationRequestController::class, 'receive'])->name('mutations.receive');

require __DIR__.'/auth.php';
