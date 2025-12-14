<?php

use App\Http\Controllers\Api\CalificacionController;
use App\Http\Controllers\Api\CursoController;
use App\Http\Controllers\Api\DocenteController;
use App\Http\Controllers\Api\EstudianteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Rutas protegidas con autenticación
Route::middleware('auth:sanctum')->group(function () {
    
    // Rutas para cursos (manual porque usa $id en lugar de modelo)
    Route::get('/cursos', [CursoController::class, 'index']);
    Route::post('/cursos', [CursoController::class, 'store']);
    Route::get('/cursos/{id}', [CursoController::class, 'show']);
    Route::patch('/cursos/{id}', [CursoController::class, 'update']);
    Route::delete('/cursos/{id}', [CursoController::class, 'destroy']);

    // Rutas para estudiantes (apiResource con Route Model Binding)
    Route::apiResource('estudiantes', EstudianteController::class);

    // Rutas para docentes (apiResource con Route Model Binding)
    Route::apiResource('docentes', DocenteController::class);

    // Rutas para calificaciones (apiResource con Route Model Binding)
    Route::apiResource('calificaciones', CalificacionController::class)
        ->parameters(['calificaciones' => 'calificacion']);
});
