<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentChartController;

Route::get('/', function () {
    return redirect()->route('student.index');
});

Route::resource('student', StudentController::class);

// Route chart mahasiswa
Route::get('/chart/mahasiswa', [StudentChartController::class, 'index'])->name('chart.mahasiswa');