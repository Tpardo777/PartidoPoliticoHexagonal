<?php

use Illuminate\Support\Facades\Route;
use App\Infrastructure\Entrypoint\Rest\PartidoPolitico\Controller\PartidoPoliticoController;

// listar partidos
Route::get('/partidos', [PartidoPoliticoController::class, 'index']);

// crear un partido
Route::post('/partidos', [PartidoPoliticoController::class, 'store']);

// actualizar un partido
Route::put('/partidos/{id}', [PartidoPoliticoController::class, 'update']);

// eliminar un partido
Route::delete('/partidos/{id}', [PartidoPoliticoController::class, 'destroy']);
