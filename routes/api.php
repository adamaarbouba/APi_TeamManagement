<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ProjectController;
use App\Http\Controllers\API\RecurringTaskController;
use App\Http\Controllers\API\ReportController;
use App\Http\Controllers\API\TaskController;
use App\Http\Controllers\API\TaskTimerController;
use App\Http\Controllers\API\WorkspaceController;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Workspace Routes
    Route::get('/workspaces', [WorkspaceController::class, 'index']);
    Route::post('/workspaces', [WorkspaceController::class, 'store']);
    Route::get('/workspaces/{id}', [WorkspaceController::class, 'show']);
    Route::put('/workspaces/{id}', [WorkspaceController::class, 'update']);
    Route::delete('/workspaces/{id}', [WorkspaceController::class, 'destroy']);

    // Project Routes
    Route::post('/workspaces/{workspaceId}/projects', [ProjectController::class, 'store']);
    Route::get('/projects/{id}', [ProjectController::class, 'show']);
    Route::put('/projects/{id}', [ProjectController::class, 'update']);
    Route::delete('/projects/{id}', [ProjectController::class, 'destroy']);

    // Task Routes
    Route::get('/projects/{projectId}/tasks', [TaskController::class, 'index']);
    Route::post('/projects/{projectId}/tasks', [TaskController::class, 'store']);
    Route::get('/tasks/{id}', [TaskController::class, 'show']);
    Route::put('/tasks/{id}', [TaskController::class, 'update']);
    Route::delete('/tasks/{id}', [TaskController::class, 'destroy']);

    // Task Timer Routes
    Route::post('/tasks/{taskId}/timer/start', [TaskTimerController::class, 'start']);
    Route::post('/tasks/timer/{timerId}/stop', [TaskTimerController::class, 'stop']);
    Route::get('/tasks/{taskId}/timer/current', [TaskTimerController::class, 'current']);
    Route::get('/tasks/{taskId}/timers', [TaskTimerController::class, 'taskTimers']);

    // Report Routes
    Route::get('/reports/workload/{projectId}', [ReportController::class, 'workload']);
    Route::get('/reports/anomalies/{projectId}', [ReportController::class, 'anomalies']);

    // Recurring Task Routes
    Route::post('/projects/{projectId}/recurring-tasks', [RecurringTaskController::class, 'store']);
    Route::get('/recurring-tasks/{id}', [RecurringTaskController::class, 'show']);
    Route::put('/recurring-tasks/{id}', [RecurringTaskController::class, 'update']);
    Route::delete('/recurring-tasks/{id}', [RecurringTaskController::class, 'destroy']);
});
