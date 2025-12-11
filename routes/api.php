<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TaskController;

Route::get('/tasks', [TaskController::class, 'index']);     // список + фильтр
Route::get('/tasks/{id}', [TaskController::class, 'show']); // просмотр одной
Route::post('/tasks', [TaskController::class, 'store']);    // создание
Route::put('/tasks/{id}', [TaskController::class, 'update']); // обновление
Route::delete('/tasks/{id}', [TaskController::class, 'destroy']); // удаление
