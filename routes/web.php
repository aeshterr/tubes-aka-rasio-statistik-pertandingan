<?php

use App\Http\Controllers\RatioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RatioController::class, 'index'])->name('home');
Route::post('/ratio', [RatioController::class, 'ratio'])->name('ratio.calculate');
Route::post('/compare', [RatioController::class, 'compare'])->name('ratio.compare');
Route::post('/benchmark', [RatioController::class, 'benchmark'])->name('benchmark');
