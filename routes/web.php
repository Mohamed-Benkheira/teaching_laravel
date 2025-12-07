<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;


// STUDENT ROUTES

Route::get('/students', [StudentController::class, 'index']);


Route::get('/students', [StudentController::class, 'index']);

Route::get('/students/create', [StudentController::class, 'create']);
Route::post('/students/create', [StudentController::class, 'store']);

// EDIT FORM (GET)
Route::get('/students/{id}/update', [StudentController::class, 'edit']);

// UPDATE ACTION (PUT)
Route::put('/students/{id}/update', [StudentController::class, 'update']);

Route::delete('/students/{id}/delete', [StudentController::class, 'destroy']);


// wanna see a magic trick ? comment all the routes above and uncomment the line below


//    Route::resource('students', StudentController::class);
