<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommentsController;
use App\Http\Controllers\TasksController;

Route::get('/teste', function (Request $request) {
    \Log::info('Index method was called');
});


Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:sanctum')->get('/teste02', function (Request $request) {
    return [
        [
            'id' => 1,
            'name' => 'Santiago'
        ]
    ];
});

// Route::middleware(['auth:sanctum'])->post('/task', [TasksController::class, 'store']);
// Route::middleware(['auth:sanctum'])->get('/task', [TasksController::class, 'index']);
// Route::middleware(['auth:sanctum'])->get(uri: '/task', action: TasksController::class)->except(methods: [index]);
// Route::middleware('auth:sanctum')->get('/task', [TasksController::class, 'index']);

// Route::apiResource('/tasks', TasksController::class)
//     ->middleware(['auth:sanctum'])
//     ->except(['index','store']);


Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('/task', TasksController::class)->only(['index','store']);
    Route::apiResource('/taskDescription', CommentsController::class)->only(['index','store']);
});

// Route::get(name: '/task',
//     controller: App\Http\Controllers\TasksController::class)
//     ->middleware(meddleware: ['auth:sanctum'])
//     ->except(methods: ['index','store']);

// Route::middleware('auth:sanctum')->get('/task', function (Request $request) {
//     return [
//         [
//             'id' => 1,
//             'name' => 'Santiago'
//         ]
//     ];
// });

// Route::middleware(['auth:sanctum'])->post('/taskDescription', [CommentsController::class, 'store']);
// Route::middleware(['auth:sanctum'])->get('/taskDescription', [CommentsController::class, 'index']);