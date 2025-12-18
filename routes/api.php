<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TextGeneratorController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
// Route::post('/ai/generate', [TextGeneratorController::class, 'generateText']);

Route::post('/ai/generate-text', [TextGeneratorController::class, 'textGenerator']);
Route::post('/ai/auto-tag', [TextGeneratorController::class, 'autoTag']);
Route::post('/ai/chat', [TextGeneratorController::class, 'chat']);
Route::post('/ai/search-suggestions', [TextGeneratorController::class, 'searchSuggestions']);

Route::post('/auto-tagging', [TextGeneratorController::class, 'autoTagging']);
Route::post('/chat', [TextGeneratorController::class, 'chat']);
Route::post('/search-suggestions', [TextGeneratorController::class, 'searchSuggestions']);



Route::post('/posts', [PostController::class, 'store']);
Route::get('/posts', [PostController::class, 'index']);
