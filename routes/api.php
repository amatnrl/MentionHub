<?php

use App\Http\Controllers\Api\TelegramWebhookController;
use App\Http\Middleware\VerifyTelegramWebhookSecret;
use Illuminate\Support\Facades\Route;

Route::post('/telegram/webhook/{user}', TelegramWebhookController::class)
    ->middleware(['throttle:telegram-webhook', VerifyTelegramWebhookSecret::class])
    ->name('telegram.webhook');
