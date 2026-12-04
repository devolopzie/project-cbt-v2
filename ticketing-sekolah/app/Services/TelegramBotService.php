<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class TelegramBotService
{
    protected string $token;
    protected string $baseUrl;

    public function __construct()
    {
        $this->token = (string) config('services.telegram.bot_token', '');
        $this->baseUrl = "https://api.telegram.org/bot{$this->token}";
    }

    public function isConfigured(): bool
    {
        return trim($this->token) !== '';
    }

    public function sendMessage(string|int $chatId, string $text, string $parseMode = 'HTML'): array
    {
        if (!$this->isConfigured()) {
            return ['ok' => false, 'skipped' => true, 'reason' => 'TELEGRAM_BOT_TOKEN belum diatur'];
        }

        try {
            $response = Http::retry(2, 600)->timeout(15)->post("{$this->baseUrl}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $text,
                'parse_mode' => $parseMode,
                'disable_web_page_preview' => true,
            ]);

            return $response->json() ?? ['ok' => $response->successful()];
        } catch (\Throwable $e) {
            Log::error('Telegram sendMessage error: ' . $e->getMessage());
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Ambil update terbaru via Long Polling (untuk demo lokal via php artisan telegram:poll).
     */
    public function getUpdates(?int $offset = null, int $timeout = 20): array
    {
        if (!$this->isConfigured()) {
            return [];
        }

        $params = ['timeout' => $timeout];
        if ($offset !== null) {
            $params['offset'] = $offset;
        }

        try {
            $response = Http::connectTimeout(10)->timeout($timeout + 10)->get("{$this->baseUrl}/getUpdates", $params);
            if (!$response->successful()) {
                Log::warning('Telegram getUpdates error: ' . $response->body());
                return [];
            }

            return $response->json('result', []);
        } catch (\Throwable $e) {
            Log::warning('Telegram getUpdates connection timeout: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Download foto dari Telegram File API ke storage/app/public/tickets/
     */
    public function downloadPhoto(string $fileId): ?string
    {
        if (!$this->isConfigured() || $fileId === '') {
            return null;
        }

        try {
            $fileInfo = Http::timeout(10)->get("{$this->baseUrl}/getFile", ['file_id' => $fileId]);
            $remotePath = $fileInfo->json('result.file_path');
            if (!$remotePath) {
                return null;
            }

            $fileContent = Http::timeout(15)->get("https://api.telegram.org/file/bot{$this->token}/{$remotePath}");
            if (!$fileContent->successful()) {
                return null;
            }

            $ext = pathinfo($remotePath, PATHINFO_EXTENSION) ?: 'jpg';
            $localPath = 'tickets/tg_' . now()->format('Ymd_His') . '_' . substr(md5($fileId), 0, 8) . '.' . $ext;
            Storage::disk('public')->put($localPath, $fileContent->body());

            return $localPath;
        } catch (\Throwable $e) {
            Log::warning('Telegram downloadPhoto failed: ' . $e->getMessage());
            return null;
        }
    }
}
