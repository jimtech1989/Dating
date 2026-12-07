<?php

use App\Http\Controllers\InstallController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API routes — webhooks are registered in web.php (signature-verified).
| Sanctum-protected mobile endpoints live here.
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->middleware('throttle:60,1')->group(function () {
    Route::get('/health', fn () => ['ok' => true, 'app' => config('app.name'), 'time' => now()->toIso8601String()])
        ->name('api.health');
});
