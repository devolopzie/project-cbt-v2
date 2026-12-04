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
     * Webhook Telegram Bot (POST /api/webhook/telegram)
     */
    public function telegramWebhook(Request $request): JsonResponse
    {
        if (!$this->hasValidSecret($request, 'services.telegram.webhook_secret', ['X-Telegram-Bot-Api-Secret-Token', 'X-Webhook-Secret'])) {
            return response()->json(['success' => false, 'message' => 'Unauthorized Telegram webhook secret.'], 401);
        }

        $msg = $request->input('message') ?? $request->input('edited_message');
        if (!is_array($msg)) {
            return response()->json(['ok' => true, 'ignored' => true]);
        }

        $chatId = (string) data_get($msg, 'chat.id', '');
        $text = trim((string) ($msg['text'] ?? $msg['caption'] ?? ''));
        if ($chatId === '' || $text === '') {
            return response()->json(['ok' => true, 'ignored' => true]);
        }

        $senderName = trim(data_get($msg, 'from.first_name', '') . ' ' . data_get($msg, 'from.last_name', ''))
            ?: (data_get($msg, 'from.username') ? '@' . data_get($msg, 'from.username') : 'Telegram User');

        $fotoPath = null;
        if (!empty($msg['photo']) && is_array($msg['photo'])) {
            $largest = end($msg['photo']);
            if (!empty($largest['file_id'])) {
                $fotoPath = $this->telegram->downloadPhoto((string) $largest['file_id']);
            }
        }

        $result = $this->intake->processIncomingMessage([
            'channel' => 'telegram',
            'sender_identifier' => $chatId,
            'sender_name' => $senderName,
            'message' => $text,
            'group_id' => data_get($msg, 'chat.type', 'private') !== 'private' ? $chatId : null,
            'foto_path' => $fotoPath,
        ]);

        return response()->json(['success' => true, 'channel' => 'telegram', 'result' => $result]);
    }

    /**
     * Webhook WhatsApp Fonnte (POST /api/webhook/fonnte)
     */
    public function fonnteWebhook(Request $request): JsonResponse
    {
        if (!$this->hasValidSecret($request, 'services.fonnte.webhook_secret', ['X-Webhook-Secret', 'Authorization'])) {
            return response()->json(['success' => false, 'message' => 'Unauthorized webhook secret token.'], 401);
        }

        $sender = trim((string) ($request->input('sender') ?? $request->input('phone_number') ?? ''));
        $message = trim((string) ($request->input('message') ?? $request->input('pesan') ?? ''));
        if ($sender === '' || $message === '') {
            return response()->json(['success' => false, 'message' => 'Payload sender dan message wajib diisi.'], 422);
        }

        $fotoPath = null;
        $mediaUrl = $request->input('url');
        if (is_string($mediaUrl) && filter_var($mediaUrl, FILTER_VALIDATE_URL)) {
            $fotoPath = $this->downloadRemotePhoto($mediaUrl);
        } elseif ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('tickets', 'public');
        }

        $result = $this->intake->processIncomingMessage([
            'channel' => 'whatsapp',
            'sender_identifier' => $sender,
            'sender_name' => trim((string) ($request->input('name') ?? $request->input('nama_pengirim') ?? '')) ?: null,
            'message' => $message,
            'group_id' => $request->input('group_id') ?? ($request->boolean('isgroup') ? $sender : null),
            'foto_path' => $fotoPath,
        ]);

        return response()->json(
            ['success' => true, 'channel' => 'whatsapp', 'result' => $result],
            ($result['type'] ?? '') === 'ticket_created' ? 201 : 200
        );
    }

    /**
     * Menandai tiket selesai via API/Bot (POST /api/webhook/tickets/complete)
     */
    public function complete(Request $request): JsonResponse
    {
        $validWa = $this->hasValidSecret($request, 'services.fonnte.webhook_secret', ['X-Webhook-Secret', 'Authorization']);
        $validTg = $this->hasValidSecret($request, 'services.telegram.webhook_secret', ['X-Telegram-Bot-Api-Secret-Token', 'X-Webhook-Secret']);
        if (!$validWa && !$validTg) {
            return response()->json(['success' => false, 'message' => 'Unauthorized webhook secret token.'], 401);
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

        return response()->json(['success' => true, 'message' => 'Tiket berhasil ditandai selesai.', 'data' => $result]);
    }

    protected function hasValidSecret(Request $request, string $configKey, array $headers): bool
    {
        $expected = (string) config($configKey, '');
        if ($expected === '') {
            return true;
        }

        $provided = '';
        foreach ($headers as $header) {
            if ($request->header($header)) {
                $provided = (string) $request->header($header);
                break;
            }
        }
        if ($provided === '') {
            $provided = (string) ($request->query('secret') ?? $request->input('secret', ''));
        }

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
            $path = 'tickets/wa_' . now()->format('Ymd_His') . '_' . substr(md5($url), 0, 8) . '.jpg';
            Storage::disk('public')->put($path, $response->body());
            return $path;
        } catch (\Throwable $e) {
            Log::warning('Gagal mengunduh foto Fonnte: ' . $e->getMessage());
            return null;
        }
    }
}
