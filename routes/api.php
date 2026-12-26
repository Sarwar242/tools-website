<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Api\V1\HashController;
use App\Models\ToolUsage;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// API v1 Routes
Route::prefix('v1')->group(function () {
    // Hash Generator API
    Route::post('/hash', [HashController::class, 'generate'])->name('api.v1.hash.generate');

    // Counts one use of a tool that runs in the browser. Only the tool's name is sent, never the visitor's text.
    Route::post('/usage', function (Request $request) {
        $tool = $request->validate(['tool' => ['required', Rule::in(ToolUsage::BROWSER_TOOLS)]])['tool'];
        ToolUsage::logUsage($tool, $request->ip(), $request->userAgent());

        return response()->noContent();
    })->middleware('throttle:60,1')->name('api.v1.usage');
});
