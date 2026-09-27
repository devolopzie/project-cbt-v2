<?php

use App\Http\Controllers\Api\TicketWebhookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route Webhook untuk integrasi dengan n8n
Route::post('/webhook/tickets', [TicketWebhookController::class, 'store']);
Route::post('/webhook/tickets/complete', [TicketWebhookController::class, 'complete']);

// Route Native langsung untuk Fonnte (Bypass N8N)
Route::post('/webhook/fonnte', [TicketWebhookController::class, 'fonnteWebhook']);

