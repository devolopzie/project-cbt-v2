<?php

use App\Http\Controllers\Api\TicketWebhookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Multi-Channel Webhook Native (Tanpa n8n)
Route::post('/webhook/telegram', [TicketWebhookController::class, 'telegramWebhook']);
Route::post('/webhook/fonnte', [TicketWebhookController::class, 'fonnteWebhook']);
Route::post('/webhook/tickets/complete', [TicketWebhookController::class, 'complete']);
