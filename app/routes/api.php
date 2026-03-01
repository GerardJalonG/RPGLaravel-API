<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\CharacterController;
use App\Http\Controllers\Api\AuthController;

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'laravel_version' => app()->version(),
        'php_version' => PHP_VERSION,
        'environment' => config('app.env'),
        'time' => now()->toDateTimeString(),
    ]);
});

// Characters CRUD - authenticated; index returns only the current user's characters
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/characters', [CharacterController::class, 'index']);
    Route::get('/characters/{character}', [CharacterController::class, 'show']);
    Route::post('/characters', [CharacterController::class, 'store']);
    Route::put('/characters/{character}', [CharacterController::class, 'update']);
    Route::patch('/characters/{character}', [CharacterController::class, 'update']);
    Route::delete('/characters/{character}', [CharacterController::class, 'destroy']);
});


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', fn (Request $r) => $r->user());

    Route::get('/characters', [CharacterController::class, 'index']);
    Route::post('/characters', [CharacterController::class, 'store']);
});
