<?php

use Illuminate\Support\Facades\Route;

// Import Controllers
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\QueryBuilderController;
use App\Http\Controllers\EmployeesController;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\TaskController;

/*
|--------------------------------------------------------------------------
| 1. Basics & Static Views
|--------------------------------------------------------------------------
*/
Route::get('/', function () { return view('welcome'); });

Route::get('/student', function () {
    return view('student', [
        'name' => 'John Doe',
        'age' => 21,
        'course' => 'BS Computer Science'
    ]);
});

Route::get('/students', function () {
    $students = [
        ['name' => 'Alice', 'course' => 'IT'],
        ['name' => 'Bob', 'course' => 'CS'],
        ['name' => 'Charlie', 'course' => 'IS']
    ];
    return view('students', compact('students'));
});

Route::get('/grades', function () {
    $students = [
        ['name' => 'Alice', 'score' => 85],
        ['name' => 'Bob', 'score' => 55],
        ['name' => 'Charlie', 'score' => 92]
    ];
    return view('grades', compact('students'));
});

/*
|--------------------------------------------------------------------------
| 2. Controller Basics (Test & Welcome)
|--------------------------------------------------------------------------
*/
Route::get('/basic', [TestController::class, 'showMessage']);
Route::get('/basic/{name}', [TestController::class, 'showName']);
Route::get('/welcome/{name?}', WelcomeController::class); // Single Action Controller

/*
|--------------------------------------------------------------------------
| 3. Forms & Registration
|--------------------------------------------------------------------------
*/
Route::controller(RegistrationController::class)->group(function () {
    Route::get('/register', 'showForm')->name('register.form');
    Route::post('/register', 'handleRegistration')->name('register.submit');
    Route::get('/summary', 'showSummary')->name('register.summary');
});

/*
|--------------------------------------------------------------------------
| 4. Database & Eloquent Activities (Employees, Query Builder)
|--------------------------------------------------------------------------
*/
Route::get('/querybuilder', [QueryBuilderController::class, 'index']);
Route::get('/employee', [EmployeesController::class, 'index']);
Route::resource('products', ProductController::class);

/*
|--------------------------------------------------------------------------
| 5. THE MODERN KANBAN BOARD (Tasks)
|--------------------------------------------------------------------------
*/
Route::controller(TaskController::class)->group(function () {
    Route::get('/tasks', 'index')->name('tasks.index');
    Route::get('/tasks/dashboard', 'dashboard')->name('tasks.dashboard');
    Route::post('/tasks', 'store')->name('tasks.store');
    Route::patch('/tasks/{id}', 'update')->name('tasks.update');
    Route::delete('/tasks/{id}', 'destroy')->name('tasks.destroy');
});

// Iwan lang natin ito kung separate table pa ang todos mo
Route::get('/todos', [TodoController::class, 'index']);