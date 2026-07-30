<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/student', [StudentController::class, 'index'])->name('student.index');
Route::post('/student', [StudentController::class, 'store'])->name('student.store');
Route::get('/student/{id}/load-by-id', [StudentController::class, 'load_by_id'])->name('student.load_by_id');
Route::put('/student/{id}/update', [StudentController::class, 'update'])->name('student.update');
Route::delete('/student/{id}/delete', [StudentController::class, 'delete'])->name('student.delete');
