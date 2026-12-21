<?php

use App\Http\Controllers\CookieController;
use Illuminate\Support\Facades\Route;

Route::middleware(['admin.basic', 'throttle:60,1'])->group(function () {
    Route::redirect('/', '/cookies');
    Route::resource('cookies', CookieController::class);
});
