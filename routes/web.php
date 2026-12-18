<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskOrderController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/tasks');
Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
Route::patch('/tasks/reorder', TaskOrderController::class)->name('tasks.reorder');
Route::resource('tasks', TaskController::class)->only(['index', 'store', 'edit', 'update', 'destroy']);
