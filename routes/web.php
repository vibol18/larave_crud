<?php

use App\Http\Controllers\HelloController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StudentController::class, 'index'])->name('home');
Route::get('/students/json', [StudentController::class, 'json'])->name('students.json');
Route::resource('students', StudentController::class);
Route::get('/teachers/json', [TeacherController::class, 'json'])->name('teachers.json');
Route::resource('teachers', TeacherController::class);
Route::get('/hi', function () {
    return view('welcome');
});

Route::get('/hello', [HelloController::class, 'index']);
Route::get('/sum/{x}/{y}', function ($x, $y) {
    $total = $x + $y;

    return " <h1>Total = $total</h1>";
});
Route::get('/intro', function () {
    return view('introduction');
});
