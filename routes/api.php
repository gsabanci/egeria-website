<?php

use App\Http\Controllers\Api\NewsApiController;
use Illuminate\Support\Facades\Route;

/*
| API rotaları ("api" middleware grubu, /api öneki).
| Haber API'si: marketing agent her gün haber gönderir. Ayrıntılar: docs/news-api.md
*/

Route::prefix('v1/news')
    ->middleware(['news.token', 'throttle:30,1'])
    ->group(function () {
        Route::get('categories', [NewsApiController::class, 'categories']);
        Route::post('/', [NewsApiController::class, 'store']);
    });
