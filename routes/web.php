<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [MemoController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::get('/memos', [MemoController::class, 'index'])->name('memos.index');
Route::get('/memos/create', [MemoController::class, 'create'])->name('memos.create');
Route::post('/memos', [MemoController::class, 'store'])->name('memos.store');

Route::get('/memos/{memo}/edit', [MemoController::class, 'edit'])
    ->name('memos.edit');

Route::delete('/memos/{memo}', [MemoController::class, 'destroy'])
    ->name('memos.destroy');

Route::put('/memos/{memo}', [MemoController::class, 'update'])
    ->name('memos.update');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
