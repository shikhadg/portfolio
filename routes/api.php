<?php

use App\Http\Controllers\Api\ProjectController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public JSON API   (prefixed with /api)
|--------------------------------------------------------------------------
*/

Route::get('/health', fn () => response()->json([
    'success' => true,
    'status'  => 'ok',
    'service' => 'shikha-portfolio-api',
]))->name('api.health');

Route::get('/projects', [ProjectController::class, 'index'])->name('api.projects.index');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('api.projects.show');
