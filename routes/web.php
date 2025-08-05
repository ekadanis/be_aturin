<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SocialAuthController;

Route::get('/', function () {
    return ['Laravel' => app()->version()];
});

Route::get('/auth/redirect/google', [SocialAuthController::class, 'redirect']);
Route::get('/auth/callback/google', [SocialAuthController::class, 'callback']);
