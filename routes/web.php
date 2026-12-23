<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\TasksController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/* Login Details */

Route::get('/', [LoginController::class, 'Show'])->name('login');
Route::post('/', [LoginController::class, 'Auth'])->name('login');
Route::get('/logout', [LoginController::class, 'Logout'])->name('logout');


/* Tasks Details */

Route::get('/tasks', [TasksController::class, 'List'])->name('tasks')->middleware('auth');
Route::post('/tasks', [TasksController::class, 'Create'])->name('tasks')->middleware('auth');

Route::get('/tasks/{id}', [TasksController::class, 'View'])->middleware('auth');
Route::put('/tasks/{id}', [TasksController::class, 'Update'])->middleware('auth');
Route::delete('/tasks/{id}', [TasksController::class, 'Delete'])->middleware('auth');
