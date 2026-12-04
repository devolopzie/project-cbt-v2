<?php

namespace App\Console\Commands;

use App\Services\TelegramBotService;
use App\Services\TicketIntakeService;
use Illuminate\Console\Command;

class TelegramPollCommand extends Command
{
    protected $signature = 'telegram:poll {--once : Jalankan 1 siklus polling lalu berhenti}';
    protected $description = 'Menjalankan Long Polling Telegram Bot untuk demo lokal tanpa ngrok/cloudflared';

    public function handle(TelegramBotService $telegram, TicketIntakeService $intake): int
    {
        if (!$telegram->isConfigured()) {
            $this->error('TELEGRAM_BOT_TOKEN belum diisi di file .env!');
            return self::FAILURE;
        }

        $this->info('🤖 Telegram Bot Long-Polling aktif! Menunggu pesan warga sekolah...');
        $this->line('Tekan Ctrl+C untuk berhenti.');

        $offset = null;

        do {
            $updates = $telegram->getUpdates($offset, 15);

            foreach ($updates as $update) {
                $offset = ((int) $update['update_id']) + 1;
                $msg = $update['message'] ?? null;

                if (!is_array($msg)) {
                    continue;
                }

                $chatId = (string) data_get($msg, 'chat.id', '');
                $chatType = (string) data_get($msg, 'chat.type', 'private');
                $firstName = (string) data_get($msg, 'from.first_name', '');
                $lastName = (string) data_get($msg, 'from.last_name', '');
                $username = (string) data_get($msg, 'from.username', '');
                $senderName = trim("{$firstName} {$lastName}") ?: ($username ? "@{$username}" : 'Telegram User');
                $text = trim((string) ($msg['text'] ?? $msg['caption'] ?? ''));

                $hasPhoto = !empty($msg['photo']) && is_array($msg['photo']);
                if ($chatId === '' || ($text === '' && !$hasPhoto)) {
                    continue;
                }

                $fotoPath = null;
                if ($hasPhoto) {
                    $largest = end($msg['photo']);
                    if (!empty($largest['file_id'])) {
                        $fotoPath = $telegram->downloadPhoto((string) $largest['file_id']);
                    }
                }

                if ($text === '' && $fotoPath !== null) {
                    $text = 'Ini foto buktinya';
                }

                $this->line("📩 [{$senderName}]: {$text}");

                $result = $intake->processIncomingMessage([
                    'channel' => 'telegram',
                    'sender_identifier' => $chatId,
                    'sender_name' => $senderName,
                    'message' => $text,
                    'group_id' => $chatType !== 'private' ? $chatId : null,
                    'foto_path' => $fotoPath,
                    'require_confirmation' => true,
                ]);

                $type = $result['type'] ?? 'ignored';
                $dept = $result['department'] ?? '-';
                $kode = $result['kode_tiket'] ?? '-';
                $provider = $result['ai_provider'] ?? '-';

                $this->info("   ✅ Diproses: {$type} | Tiket: {$kode} | Divisi: {$dept} | AI: {$provider}");
            }
        } while (!$this->option('once'));

        return self::SUCCESS;
    }
}
