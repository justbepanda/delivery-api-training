<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OrderController;
use App\Models\Order;
use Illuminate\Http\Request;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function () {
        return auth()->user();
    });
});
// Тестирование MailiSearch
Route::get('/orders/compare', function (Request $request) {

    $q = $request->query('q', '');

    // -----------------------
    // PostgreSQL поиск
    // -----------------------
    $startDb = microtime(true);

    $dbResults = Order::query()
        ->where('title', 'ilike', "%{$q}%")
        ->orWhere('description', 'ilike', "%{$q}%")
        ->limit(20)
        ->get();

    $dbTime = microtime(true) - $startDb;


    // -----------------------
    // Meilisearch поиск
    // -----------------------
    $startMeili = microtime(true);

    $meiliResults = Order::search($q)
        ->take(20)
        ->get();

    $meiliTime = microtime(true) - $startMeili;


    return response()->json([
        'query' => $q,
        'postgres_time_ms' => round($dbTime * 1000, 2),
        'meilisearch_time_ms' => round($meiliTime * 1000, 2),
        'postgres_count' => $dbResults->count(),
        'meilisearch_count' => $meiliResults->count(),
    ]);
});

Route::post('/orders', [OrderController::class, 'store']);
Route::get('/orders', [OrderController::class, 'index']);
Route::post('/orders/{order}/comments', [OrderController::class, 'addComment']);


