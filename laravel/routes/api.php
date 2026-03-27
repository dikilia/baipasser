<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Health check endpoint
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toIso8601String(),
        'uptime' => intval(microtime(true) - $_SERVER['REQUEST_TIME_FLOAT'])
    ]);
});

// Data endpoints
Route::prefix('data')->group(function () {
    // POST /api/data - Create and process data
    Route::post('/', [DataController::class, 'processData']);
    
    // GET /api/data/{id} - Retrieve data by ID
    Route::get('/{id}', [DataController::class, 'getData']);
});

/*
|--------------------------------------------------------------------------
| Additional Routes (Optional)
|--------------------------------------------------------------------------
*/

// List all data records
Route::get('/data', [DataController::class, 'listAll']);

// Update data
Route::put('/data/{id}', [DataController::class, 'updateData']);

// Delete data
Route::delete('/data/{id}', [DataController::class, 'deleteData']);
?>
