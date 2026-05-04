<?php

use Illuminate\Support\Facades\Route;

// Import Controllers
use App\Http\Controllers\TodoController;
use App\Http\Controllers\TaskController;

/*
|--------------------------------------------------------------------------
| Basics & Static Views
|--------------------------------------------------------------------------
*/
Route::get('/', function () { return view('welcome'); });

/*
|--------------------------------------------------------------------------
| THE MODERN KANBAN BOARD (Tasks)
|--------------------------------------------------------------------------
*/
Route::controller(TaskController::class)->group(function () {
    Route::get('/tasks', 'index')->name('tasks.index');
    Route::get('/tasks/dashboard', 'dashboard')->name('tasks.dashboard');
    Route::post('/tasks', 'store')->name('tasks.store');
    Route::patch('/tasks/{id}', 'update')->name('tasks.update');
    Route::delete('/tasks/{id}', 'destroy')->name('tasks.destroy');
});
