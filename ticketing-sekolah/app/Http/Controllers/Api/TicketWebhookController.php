<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\TelegramBotService;
use App\Services\TicketIntakeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class TicketWebhookController extends Controller
{
    public function __construct(
        protected TicketIntakeService $intake,
        protected TelegramBotService $telegram,
    ) {}

    /**
     * Webhook Native untuk Telegram Bot API (Channel Utama Demo).
     * Endpoint: POST /api/webhook/telegram
     */
    public function telegramWebhook(Request $request): JsonResponse
    {
        if (!$this->verifyTelegramSecret($request)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized Telegram webhook secret.',
            ], 401);
        }

        $msg = $request->input('message') ?? $request->input('edited_message');
        if (!is_array($msg)) {
            return response()->json(['ok' => true, 'ignored' => true]);
        }

        $chatId = (string) data_get($msg, 'chat.id', '');
        $chatType = (string) data_get($msg, 'chat.type', 'private');
        $firstName = (string) data_get($msg, 'from.first_name', '');
        $lastName = (string) data_get($msg, 'from.last_name', '');
        $username = (string) data_get($msg, 'from.username', '');
        $senderName = trim("{$firstName} {$lastName}") ?: ($username ? "@{$username}" : "Telegram User");

        $text = trim((string) ($msg['text'] ?? $msg['caption'] ?? ''));
        $fotoPath = null;

        if (!empty($msg['photo']) && is_array($msg['photo'])) {
            $largestPhoto = end($msg['photo']);
            if (!empty($largestPhoto['file_id'])) {
                $fotoPath = $this->telegram->downloadPhoto((string) $largestPhoto['file_id']);
            }
        }

        if ($chatId === '' || $text === '') {
            return response()->json(['ok' => true, 'ignored' => true]);
        }

        $result = $this->intake->processIncomingMessage([
            'channel' => 'telegram',
            'sender_identifier' => $chatId,
            'sender_name' => $senderName,
            'message' => $text,
            'group_id' => $chatType !== 'private' ? $chatId : null,
            'foto_path' => $fotoPath,
        ]);

        return response()->json([
            'success' => true,
            'channel' => 'telegram',
            'result' => $result,
        ]);
    }

    /**
     * Webhook Native untuk WhatsApp Fonnte Gateway (Tanpa n8n).
     * Endpoint: POST /api/webhook/fonnte
     */
    public function fonnteWebhook(Request $request): JsonResponse
    {
        if (!$this->verifyFonnteSecret($request)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized webhook secret token.',
            ], 401);
        }

        $sender = trim((string) ($request->input('sender') ?? $request->input('phone_number') ?? ''));
        $senderName = trim((string) ($request->input('name') ?? $request->input('nama_pengirim') ?? ''));
        $message = trim((string) ($request->input('message') ?? $request->input('pesan') ?? ''));
        $groupId = $request->input('group_id') ?? ($request->boolean('isgroup') ? $request->input('sender') : null);
        $mediaUrl = $request->input('url');

        if ($sender === '' || $message === '') {
            return response()->json([
                'success' => false,
                'message' => 'Payload sender dan message wajib diisi.',
            ], 422);
        }

        $fotoPath = null;
        if (is_string($mediaUrl) && filter_var($mediaUrl, FILTER_VALIDATE_URL)) {
            $fotoPath = $this->downloadRemotePhoto($mediaUrl);
        } elseif ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('tickets', 'public');
        }

        $result = $this->intake->processIncomingMessage([
            'channel' => 'whatsapp',
            'sender_identifier' => $sender,
            'sender_name' => $senderName ?: null,
            'message' => $message,
            'group_id' => $groupId,
            'foto_path' => $fotoPath,
        ]);

        return response()->json([
            'success' => true,
            'channel' => 'whatsapp',
            'result' => $result,
        ], ($result['type'] ?? '') === 'ticket_created' ? 201 : 200);
    }

    /**
     * Endpoint terproteksi untuk menandai tiket selesai melalui integrasi API/Bot.
     * Endpoint: POST /api/webhook/tickets/complete
     */
    public function complete(Request $request): JsonResponse
    {
        if (!$this->verifyFonnteSecret($request) && !$this->verifyTelegramSecret($request)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized webhook secret token.',
            ], 401);
        }

        $validated = $request->validate([
            'ticket_id' => 'required',
            'petugas' => 'nullable|string|max:100',
            'catatan' => 'nullable|string|max:500',
            'channel' => 'nullable|in:telegram,whatsapp,web',
            'sender_identifier' => 'nullable|string|max:100',
        ]);

        $cleanId = (int) preg_replace('/[^0-9]/', '', (string) $validated['ticket_id']);
        if ($cleanId <= 0) {
            return response()->json(['success' => false, 'message' => 'ID tiket tidak valid.'], 422);
        }

        $result = $this->intake->completeTicketByCommand(
            ticketId: $cleanId,
            petugasName: $validated['petugas'] ?? 'Tim Helpdesk',
            channel: $validated['channel'] ?? 'telegram',
            senderId: $validated['sender_identifier'] ?? 'system',
            notes: $validated['catatan'] ?? ''
        );

        if (($result['type'] ?? '') === 'not_found') {
            return response()->json(['success' => false, 'message' => 'Tiket tidak ditemukan.'], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Tiket berhasil ditandai selesai.',
            'data' => $result,
        ]);
    }

    protected function verifyTelegramSecret(Request $request): bool
    {
        $expected = (string) config('services.telegram.webhook_secret', '');
        if ($expected === '') {
            return true;
        }

        $provided = (string) (
            $request->header('X-Telegram-Bot-Api-Secret-Token')
            ?? $request->header('X-Webhook-Secret')
            ?? $request->query('secret', '')
        );

        return hash_equals($expected, $provided);
    }

    protected function verifyFonnteSecret(Request $request): bool
    {
        $expected = (string) config('services.fonnte.webhook_secret', '');
        if ($expected === '') {
            return true;
        }

        $provided = (string) (
            $request->header('X-Webhook-Secret')
            ?? $request->header('Authorization')
            ?? $request->query('secret', '')
            ?? $request->input('secret', '')
        );

        $provided = preg_replace('/^Bearer\s+/i', '', trim($provided));

        return $provided !== '' && hash_equals($expected, $provided);
    }

    protected function downloadRemotePhoto(string $url): ?string
    {
        try {
            $response = Http::timeout(10)->get($url);
            if (!$response->successful()) {
                return null;
            }
            $localPath = 'tickets/wa_' . now()->format('Ymd_His') . '_' . substr(md5($url), 0, 8) . '.jpg';
            Storage::disk('public')->put($localPath, $response->body());
            return $localPath;
        } catch (\Throwable $e) {
            Log::warning('Failed downloading Fonnte remote photo: ' . $e->getMessage());
            return null;
        }
    }
}
