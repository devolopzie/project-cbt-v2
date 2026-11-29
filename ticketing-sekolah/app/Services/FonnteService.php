<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    protected string $token;

    public function __construct()
    {
        $this->token = (string) config('services.fonnte.token', '');
    }

    public function isConfigured(): bool
    {
        return trim($this->token) !== '';
    }

    public function sendMessage(string $target, string $message): array
    {
        if (!$this->isConfigured() || trim($target) === '') {
            return ['status' => false, 'skipped' => true, 'reason' => 'FONNTE_TOKEN atau target kosong'];
        }

        try {
            $response = Http::timeout(10)
                ->withHeaders(['Authorization' => $this->token])
                ->post('https://api.fonnte.com/send', [
                    'target' => $target,
                    'message' => $message,
                ]);

            return $response->json() ?? ['status' => $response->successful()];
        } catch (\Throwable $e) {
            Log::error('Fonnte sendMessage error: ' . $e->getMessage());
            return ['status' => false, 'error' => $e->getMessage()];
        }
    }
}
