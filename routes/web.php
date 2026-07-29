<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/movie', [MovieController::class, 'index'])->name('movie.index');
Route::post('/movie', [MovieController::class, 'store'])->name('movie.store');
Route::get('/movie/{id}/load-by-id', [MovieController::class, 'load_by_id'])->name('movie.load_by_id');
Route::put('/movie/{id}/update', [MovieController::class, 'update'])->name('movie.update');
Route::delete('/movie/{id}/delete', [MovieController::class, 'delete'])->name('movie.delete');
