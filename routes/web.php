<?php

use App\Http\Controllers\DeletController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShowTaskController;
use App\Http\Controllers\StoreTaskController;
use App\Http\Controllers\CompleteTaskController;
use App\Http\Controllers\EditTaskController;


Route::get('/', [ShowTaskController::class, 'index']);


Route::post('/save-task', [StoreTaskController::class, 'store']);


Route::delete('/delete-task/{id}', [DeletController::class, 'delete']);



Route::put('/complete-task/{id}', [CompleteTaskController::class, 'update']);



Route::Get('/edit-task/{id}',[EditTaskController::class, 'edit']);


Route::put('/update-task/{id}',[EditTaskController::class, 'update']);
