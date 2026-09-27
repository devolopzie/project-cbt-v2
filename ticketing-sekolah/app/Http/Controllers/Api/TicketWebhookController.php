<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketHistory;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TicketWebhookController extends Controller
{
    /**
     * Menerima payload webhook dari n8n dan membuat tiket baru.
     * Nomor telepon guru otomatis didaftarkan jika belum ada di database.
     */
    public function store(Request $request)
    {
        // 1. Validasi data request dari webhook n8n
        $validated = $request->validate([
            'phone_number'   => 'required',
            'nama_pengirim'  => 'nullable|string',
            'kategori'       => 'required|string',
            'ruangan'        => 'required|string',
            'masalah_asli'   => 'required|string',
            'masalah_baku'   => 'required|string',
            'rangkuman_ai'   => 'nullable|string',
            'group_id'       => 'nullable|string',
            'lokasi'         => 'nullable|string',
            'prioritas'      => 'required|string',
            'foto'           => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'balasan_grup'   => 'nullable|string',
        ]);

        $cleanPhone = trim($validated['phone_number']);

        // 2. Cari atau otomatis buatkan akun Guru jika nomor belum terdaftar
        $user = User::where('phone_number', $cleanPhone)->first();

        if (!$user) {
            $namaPelapor = $validated['nama_pengirim'] 
                ?? $request->input('nama_pengirim') 
                ?? ('Guru (' . substr($cleanPhone, -4) . ')');

            $cleanNumberOnly = preg_replace('/[^0-9]/', '', $cleanPhone);

            $user = User::create([
                'name'         => $namaPelapor,
                'email'        => 'guru_' . $cleanNumberOnly . '@sekolah.com',
                'phone_number' => $cleanPhone,
                'password'     => Hash::make('guru123'),
                'role'         => 'guru',
                'nomor_induk'  => $cleanPhone,
            ]);

            // Daftarkan ke Master Data Warga agar otomatis tampil di menu Direktori Warga
            Warga::firstOrCreate(
                ['nomor_induk' => $cleanPhone],
                [
                    'nama_lengkap' => $namaPelapor,
                    'posisi'       => 'Guru',
                ]
            );
        }

        // Simpan file foto jika ada
        $fotoPath = $request->input('foto_path'); // Dari merge fonnteWebhook
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('tickets', 'public');
        }

        $ruangan = !empty($validated['ruangan']) ? $validated['ruangan'] : (!empty($validated['lokasi']) ? $validated['lokasi'] : 'Umum');
        $lokasi  = !empty($validated['lokasi']) ? $validated['lokasi'] : $ruangan;

        // 3. Buat data Ticket baru (status default 'pending')
        $ticket = Ticket::create([
            'user_id'      => $user->id,
            'kategori'     => $validated['kategori'],
            'ruangan'      => $ruangan,
            'lokasi'       => $lokasi,
            'masalah_asli' => $validated['masalah_asli'],
            'masalah_baku' => $validated['masalah_baku'],
            'rangkuman_ai' => $validated['rangkuman_ai'] ?? null,
            'group_id'     => $validated['group_id'] ?? null,
            'prioritas'    => $validated['prioritas'],
            'foto'         => $fotoPath,
            'status'       => 'pending',
        ]);

        $kodeTiket = '#TK-' . str_pad($ticket->id, 5, '0', STR_PAD_LEFT);

        // 4. Catat riwayat awal pembuatan tiket
        TicketHistory::create([
            'ticket_id' => $ticket->id,
            'action_by' => $user->id,
            'action'    => 'Created via Webhook',
            'notes'     => 'Tiket berhasil dibuat melalui n8n WhatsApp webhook.',
        ]);

        // 5. Kirim notifikasi berformat resmi ke Grup WhatsApp Sarpras
        try {
            $target = !empty($validated['group_id']) ? $validated['group_id'] : env('SARPRAS_GROUP_ID', '');
            
            // Format pesan rapi mencantumkan Kode Tiket untuk acuan Sarpras
            if (!empty($validated['balasan_grup'])) {
                $message = "📢 *[TIKET MASUK {$kodeTiket}]*\n\n" . $validated['balasan_grup'] . "\n\n_Ketik *'Selesai {$ticket->id}'* jika sudah diperbaiki._";
            } else {
                $message = "📢 *[LAPORAN KERUSAKAN BARU]*\n"
                    . "━━━━━━━━━━━━━━━━━━━━\n"
                    . "🎫 *Kode Tiket:* {$kodeTiket}\n"
                    . "📍 *Ruangan:* {$ticket->ruangan}\n"
                    . "🏷️ *Kategori:* {$ticket->kategori}\n"
                    . "⚠️ *Prioritas:* " . strtoupper($ticket->prioritas) . "\n"
                    . "👤 *Pelapor:* {$user->name} ({$user->phone_number})\n"
                    . "📝 *Kendala:* {$ticket->masalah_baku}\n"
                    . "🤖 *Rangkuman AI:* " . ($ticket->rangkuman_ai ?? '-') . "\n"
                    . "━━━━━━━━━━━━━━━━━━━━\n"
                    . "_Ketik *'Selesai {$ticket->id}'* jika perbaikan telah rampung._";
            }

            if ($target && $message) {
                // Jika ada foto, kirim fotonya duluan sebagai pesan terpisah
                if ($fotoPath) {
                    Http::timeout(10)->withHeaders([
                        'Authorization' => env('FONNTE_TOKEN')
                    ])->attach('file', file_get_contents(storage_path('app/public/' . $fotoPath)), 'kerusakan.jpg')
                    ->post('https://api.fonnte.com/send', [
                        'target'  => $target,
                        'message' => '📷 *FOTO KERUSAKAN TIKET ' . $kodeTiket . '*',
                    ]);
                    
                    // Kasih jeda 1 detik biar urutan pesannya rapi di WA
                    sleep(1);
                }

                // Setelah itu baru kirim teks detail laporannya ke Grup Sarpras
                $responseGrup = Http::timeout(10)->withHeaders([
                    'Authorization' => env('FONNTE_TOKEN') // Token Fonnte
                ])->post('https://api.fonnte.com/send', [
                    'target'  => $target,
                    'message' => $message,
                ]);
                Log::info('Fonnte API Group (Store): ' . $responseGrup->body());
            }
        } catch (\Exception $e) {
            Log::error('Fonnte API Error: ' . $e->getMessage());
        }

        // Jeda untuk menghindari rate limit Fonnte
        sleep(1);

        // 6. Kirim auto-reply (balasan otomatis) ke Pengirim (Pelapor)
        try {
            $pesanBalasan = "✅ *Terima kasih! Laporan Anda telah diterima.*\n\n"
                . "🎫 *Kode Tiket:* {$kodeTiket}\n"
                . "💡 Laporan Anda telah otomatis diteruskan ke tim Sarpras dan akan segera ditangani.\n\n"
                . "Anda dapat memantau status perbaikan melalui link berikut:\n"
                . url('/lacak-tiket?ticket_id=' . $ticket->id) . "\n\n"
                . "_Pesan ini dikirim otomatis oleh Sistem_";

            $responseUser = Http::timeout(10)->withHeaders([
                'Authorization' => env('FONNTE_TOKEN')
            ])->post('https://api.fonnte.com/send', [
                'target'  => $cleanPhone,
                'message' => $pesanBalasan,
            ]);
            Log::info('Fonnte API User (Store): ' . $responseUser->body());
        } catch (\Exception $e) {
            Log::error('Fonnte Auto-Reply Error: ' . $e->getMessage());
        }

        // 6. Kembalikan response 201 success dengan data tiket & kode tiket
        return response()->json([
            'success'    => true,
            'message'    => 'Tiket berhasil dibuat dan notifikasi telah dikirim ke grup sarpras.',
            'kode_tiket' => $kodeTiket,
            'data'       => $ticket,
        ], 201);
    }

    /**
     * Endpoint untuk menandai tiket SELESAI dari chat grup WA Sarpras (via n8n).
     * Otomatis mengirim notifikasi penyelesaian langsung ke nomor WhatsApp Pelapor.
     */
    public function complete(Request $request)
    {
        // 1. Validasi input tiket
        $request->validate([
            'ticket_id' => 'nullable',
            'ruangan'   => 'nullable|string',
            'catatan'   => 'nullable|string',
            'group_id'  => 'nullable|string',
            'petugas'   => 'nullable|string',
        ]);

        $ticket = null;

        // Cari berdasarkan ID Tiket (mendukung format angka, '#TK-00012', 'TK-12', dsb)
        if ($request->filled('ticket_id')) {
            $cleanId = preg_replace('/[^0-9]/', '', $request->input('ticket_id'));
            if ($cleanId) {
                $ticket = Ticket::with('user')->find($cleanId);
            }
        }

        // Fallback: Jika ID tidak ada tapi nomor ruangan diberikan, cari tiket aktif terakhir di ruangan tersebut
        if (!$ticket && $request->filled('ruangan')) {
            $ticket = Ticket::with('user')
                ->where('ruangan', $request->input('ruangan'))
                ->where('status', '!=', 'selesai')
                ->latest()
                ->first();
        }

        if (!$ticket) {
            return response()->json([
                'success' => false,
                'message' => 'Tiket tidak ditemukan. Pastikan nomor tiket atau ruangan sesuai.',
            ], 404);
        }

        // 2. Update status tiket menjadi 'selesai' dan catat petugas
        $ticket->status = 'selesai';
        if ($request->filled('petugas')) {
            $ticket->petugas = $request->input('petugas');
        }
        $ticket->save();

        $kodeTiket = '#TK-' . str_pad($ticket->id, 5, '0', STR_PAD_LEFT);
        $namaPetugas = $ticket->petugas ?? 'Tim Sarpras';
        $catatan = $request->input('catatan', "Laporan telah diselesaikan oleh {$namaPetugas} via WhatsApp.");

        // 3. Catat riwayat tiket
        TicketHistory::create([
            'ticket_id' => $ticket->id,
            'action_by' => $ticket->user_id,
            'action'    => 'Completed via Webhook',
            'notes'     => $catatan,
        ]);

        // 4. Kirim notifikasi WhatsApp otomatis langsung ke nomor HP Pelapor
        if ($ticket->user && !empty($ticket->user->phone_number)) {
            try {
                $pesanPelapor = "✅ *PEMBERITAHUAN: LAPORAN TELAH SELESAI*\n"
                    . "━━━━━━━━━━━━━━━━━━━━\n"
                    . "Halo Bpk/Ibu *{$ticket->user->name}*,\n\n"
                    . "Laporan fasilitas yang Anda sampaikan:\n"
                    . "🎫 *Kode Tiket:* {$kodeTiket}\n"
                    . "📍 *Ruangan:* {$ticket->ruangan}\n"
                    . "📌 *Fasilitas:* " . ($ticket->masalah_baku ?: $ticket->masalah_asli) . "\n\n"
                    . "Status saat ini: *SELESAI DIPERBAIKI* ✅\n"
                    . "Perbaikan telah diselesaikan oleh: *{$namaPetugas}*.\n\n"
                    . "Terima kasih atas kepedulian Anda dalam menjaga fasilitas sekolah! 🙏\n"
                    . "━━━━━━━━━━━━━━━━━━━━\n"
                    . "Lacak status online: " . url('/lacak-tiket?ticket_id=' . $ticket->id);

                $responseUser = Http::timeout(5)
                    ->withHeaders([
                        'Authorization' => env('FONNTE_TOKEN') // Token Fonnte
                    ])
                    ->post('https://api.fonnte.com/send', [
                        'target'  => $ticket->user->phone_number,
                        'message' => $pesanPelapor,
                    ]);
                
                Log::info('Fonnte User Reply: ' . $responseUser->body());
            } catch (\Exception $e) {
                Log::error('Fonnte API Complete to User Error: ' . $e->getMessage());
            }
        }

        // 5. Kirim konfirmasi balik ke Grup Sarpras
        $targetGrup = $request->input('group_id') ?? (!empty($ticket->group_id) ? $ticket->group_id : env('SARPRAS_GROUP_ID', ''));
        if ($targetGrup) {
            try {
                $pesanGrup = "✅ *[LAPORAN DITUTUP]*\n"
                    . "Tiket *{$kodeTiket}* (Ruangan {$ticket->ruangan}) telah ditandai *SELESAI*.\n"
                    . "Notifikasi penyelesaian telah otomatis dikirimkan ke WhatsApp pelapor ({$ticket->user->name}).";

                $responseGroup = Http::timeout(5)
                    ->withHeaders([
                        'Authorization' => env('FONNTE_TOKEN')
                    ])
                    ->post('https://api.fonnte.com/send', [
                        'target'  => $targetGrup,
                        'message' => $pesanGrup,
                    ]);
                
                Log::info('Fonnte Group Reply: ' . $responseGroup->body());
            } catch (\Exception $e) {
                Log::error('Fonnte API Complete to Group Error: ' . $e->getMessage());
            }
        }

        return response()->json([
            'success'    => true,
            'message'    => 'Tiket berhasil diselesaikan dan notifikasi telah dikirim ke pelapor.',
            'kode_tiket' => $kodeTiket,
            'data'       => $ticket,
        ], 200);
    }

    /**
     * Endpoint khusus Webhook Native Laravel langsung dari Fonnte (Bypass N8N)
     */
    public function fonnteWebhook(Request $request)
    {
        Log::info('Fonnte Webhook Payload: ', $request->all());
        // 1. Ambil data dari payload Fonnte
        $sender = $request->input('sender'); // Nomor WA pengirim
        $message = $request->input('message');
        $name = $request->input('name', 'Guru');

        if (!$message || !$sender) {
            return response()->json(['status' => 'ignore']);
        }

        // 2. Deteksi perintah Selesai/Proses (bisa dari grup atau private)
        if (preg_match('/(?:selesai|ok|done|tutup|proses|ambil)/i', $message)) {
            $ticketId = null;
            $petugasInput = null;

            // Coba cari angka ID tiket di pesan utama (mendukung "selesai 18", "ok 18 dani", "selesai #TK-00018 oleh budi")
            if (preg_match('/(?:selesai|ok|done|tutup|proses|ambil).*?(?:#tk-)?0*(\d+)(?:\s*(?:oleh|-)?\s*([a-zA-Z0-9\s]+))?/i', $message, $matches)) {
                $ticketId = $matches[1];
                if (!empty($matches[2]) && strlen(trim($matches[2])) > 1 && strtolower(trim($matches[2])) !== 'oleh') {
                    $petugasInput = trim($matches[2]);
                }
            } 
            // Jika tidak ada di pesan, cek dari pesan yang di-reply (quoted message) sebagai jaga-jaga
            else {
                $quoted = $request->input('quotedMsg') ?? $request->input('quoted');
                if ($quoted && preg_match('/(?:#tk-)?0*(\d+)/i', $quoted, $matches)) {
                    $ticketId = $matches[1];
                }
            }

            // Jika petugasInput kosong, fallback ke nama WhatsApp pengirim
            if (empty($petugasInput)) {
                $petugasInput = $name;
            }

            // Jika ketemu ID tiketnya, selesaikan atau ubah status tiket
            if ($ticketId) {
                // Catat nama petugas
                $request->merge(['ticket_id' => $ticketId, 'petugas' => $petugasInput]);

                if (preg_match('/(?:selesai|ok|done|tutup)/i', $message)) {
                    $request->merge(['catatan' => "Diselesaikan oleh {$petugasInput} via WhatsApp"]);
                    $this->complete($request);
                    return response()->json(['status' => 'success']);
                } elseif (preg_match('/(?:proses|ambil)/i', $message)) {
                    // Jika hanya ngambil tiket / proses
                    $ticket = Ticket::find($ticketId);
                    if ($ticket && $ticket->status !== 'selesai') {
                        $ticket->status = 'proses';
                        $ticket->petugas = $petugasInput;
                        $ticket->save();

                        TicketHistory::create([
                            'ticket_id' => $ticket->id,
                            'action_by' => $ticket->user_id,
                            'action'    => 'In Progress via Webhook',
                            'notes'     => "Diambil alih / diproses oleh {$petugasInput} via WhatsApp.",
                        ]);
                    }
                    return response()->json(['status' => 'success']);
                }
            }
        }

        // Jika pesan dari grup tapi bukan perintah selesai tiket, abaikan (jangan jadikan tiket baru)
        if (strpos($sender, '-') !== false || strpos($sender, '@g.us') !== false || $request->input('isgroup') == true) {
             return response()->json(['status' => 'ignore']);
        }

        // 3. Ini pesan pribadi (bukan dari grup)
        $cleanPhone = trim($sender);
        
        // Fast-filter untuk sapaan umum atau pesan tes tanpa keluhan
        $sapaanRegex = '/^(?:halo|hai|p|pagi|siang|sore|malam|assalamualaikum|tes|test|info|bantuan|tanya|hi|oy|woy|help|permisi)[\s\.\?!]*$/i';
        $pesanTemplatePanduan = "Halo Bpk/Ibu! 👋\n"
            . "Selamat datang di *Layanan Sarana & Prasarana Sekolah*.\n\n"
            . "Untuk melaporkan kendala atau kerusakan fasilitas, silakan kirim pesan dengan format berikut:\n\n"
            . "📍 *Ruangan :* [Nama Ruangan/Lab]\n"
            . "📝 *Laporan :* [Detail Kerusakan Fasilitas]\n\n"
            . "_Contoh:_\n"
            . "Ruangan : Lab CBT 1\n"
            . "Laporan : AC menetes air dan 1 stop kontak mati\n\n"
            . "Tim teknisi Sarpras akan segera memproses laporan Anda. Terima kasih! 🙏";

        if (preg_match($sapaanRegex, trim($message))) {
            try {
                Http::timeout(10)->withHeaders([
                    'Authorization' => env('FONNTE_TOKEN')
                ])->post('https://api.fonnte.com/send', [
                    'target'  => $cleanPhone,
                    'message' => $pesanTemplatePanduan,
                ]);
            } catch (\Exception $e) {
                Log::error('Fonnte Sapaan Reply Error: ' . $e->getMessage());
            }

            return response()->json([
                'status'  => 'guidance_sent',
                'message' => 'Pesan sapaan terdeteksi. Panduan format berhasil dikirim tanpa membuat tiket.',
            ]);
        }

        if ($message === 'non-text message') {
            $message = 'Laporan berupa foto (Tanpa teks penjelasan).';
        }

        // Cek apakah ada file lampiran (Fonnte mengirimkannya di field 'url')
        $fileUrl = $request->input('url');
        $downloadedFotoPath = null;
        if (!empty($fileUrl)) {
            try {
                $fileResponse = Http::timeout(15)->withHeaders([
                    'Authorization' => env('FONNTE_TOKEN')
                ])->get($fileUrl);

                if ($fileResponse->successful()) {
                    $filename = 'tickets/' . uniqid() . '.jpg';
                    \Illuminate\Support\Facades\Storage::disk('public')->put($filename, $fileResponse->body());
                    $downloadedFotoPath = $filename;
                } else {
                    Log::error('Fonnte Download Image Failed: ' . $fileResponse->body());
                }
            } catch (\Exception $e) {
                Log::error('Fonnte Download Image Exception: ' . $e->getMessage());
            }
        }
        
        // Panggil OpenAI API untuk kategorisasi & deteksi intent laporan
        $isLaporan = true;
        $balasanPanduan = null;
        $kategori = 'Infrastruktur';
        $ruangan = 'Umum';
        $prioritas = 'Sedang';
        $rangkumanAi = null;

        $openAiKey = env('OPENAI_API_KEY');
        if ($openAiKey) {
            try {
                $response = Http::timeout(15)
                    ->withToken($openAiKey)
                    ->post('https://api.openai.com/v1/chat/completions', [
                        'model' => 'gpt-4o-mini',
                        'response_format' => ['type' => 'json_object'],
                        'messages' => [
                            [
                                'role' => 'system',
                                'content' => "Anda adalah Asisten IT & Sarana Prasarana Sekolah. Analisis pesan WhatsApp pengguna berikut ini.\n\nTugas Anda:\n1. Tentukan apakah pesan ini BENAR-BENAR merupakan laporan kerusakan/kendala fasilitas sekolah atau BUKAN (misalnya hanya sapaan, ucapan terima kasih, pesan iseng, kata kasar, atau pesan yang tidak jelas maksudnya).\n2. Jika BUKAN laporan (is_laporan: false), buatkan kalimat balasan ramah dalam bahasa Indonesia yang memandu cara lapor dengan format: Ruangan : [nama] Laporan : [kerusakan].\n3. Jika BENAR laporan (is_laporan: true), ekstraksi kategori (Elektronik/Infrastruktur/Kebersihan/Lainnya), ruangan (nama ruangan/lokasi, jika tidak ada isi 'Umum'), prioritas (Rendah/Sedang/Tinggi), dan rangkuman profesional.\n\nFormat output WAJIB JSON:\n{\n  \"is_laporan\": true atau false,\n  \"tipe_pesan\": \"laporan\" / \"sapaan\" / \"tidak_jelas\" / \"bukan_laporan\",\n  \"balasan_panduan\": \"(kalimat balasan jika bukan laporan)\",\n  \"kategori\": \"(Elektronik/Infrastruktur/Kebersihan/Lainnya)\",\n  \"ruangan\": \"(nama ruangan/lokasi)\",\n  \"prioritas\": \"(Rendah/Sedang/Tinggi)\",\n  \"rangkuman\": \"(kalimat singkat, baku, profesional)\"\n}"
                            ],
                            [
                                'role' => 'user',
                                'content' => $message
                            ]
                        ],
                        'temperature' => 0.2
                    ]);

                if ($response->successful()) {
                    $result = json_decode($response->json('choices')[0]['message']['content'], true);
                    $isLaporan = isset($result['is_laporan']) ? (bool) $result['is_laporan'] : true;
                    $balasanPanduan = $result['balasan_panduan'] ?? null;
                    $kategori = $result['kategori'] ?? 'Infrastruktur';
                    $ruangan = $result['ruangan'] ?? 'Umum';
                    $prioritas = $result['prioritas'] ?? 'Sedang';
                    $rangkumanAi = $result['rangkuman'] ?? null;
                } else {
                    Log::error('OpenAI Error: ' . $response->body());
                }
            } catch (\Exception $e) {
                Log::error('OpenAI API Exception: ' . $e->getMessage());
            }
        } else {
            // Fallback sederhana jika API Key belum dipasang / offline
            $keluhanKeywords = ['ac', 'listrik', 'kabel', 'komputer', 'pc', 'proyektor', 'lampu', 'tv', 'lcd', 'kipas', 'rusak', 'bocor', 'mati', 'patah', 'putus', 'meja', 'kursi', 'wc', 'toilet', 'keran', 'air', 'pintu', 'jendela', 'saklar', 'stopkontak', 'laporan'];
            $foundKeyword = false;
            foreach ($keluhanKeywords as $kw) {
                if (stripos($message, $kw) !== false) {
                    $foundKeyword = true;
                    break;
                }
            }
            
            // Jika ada foto, anggap sebagai laporan
            if ($downloadedFotoPath) {
                $foundKeyword = true;
            }

            if (!$foundKeyword && strlen(trim($message)) < 15) {
                $isLaporan = false;
            }

            if ($foundKeyword) {
                $elektronikKeywords = ['ac', 'listrik', 'kabel', 'komputer', 'proyektor', 'lampu', 'tv', 'lcd', 'kipas'];
                foreach ($elektronikKeywords as $ekw) {
                    if (stripos($message, $ekw) !== false) {
                        $kategori = 'Elektronik';
                        break;
                    }
                }
                if (preg_match('/di\s+([a-zA-Z0-9\s]+)/i', $message, $matches)) {
                    $ruangan = trim(substr($matches[1], 0, 20));
                }
            }
        }

        // Jika pesan BUKAN laporan fasilitas (misal: sapaan, chat iseng, atau pertanyaan tidak jelas)
        if (!$isLaporan) {
            $pesanKirim = !empty($balasanPanduan) ? $balasanPanduan : $pesanTemplatePanduan;
            try {
                Http::timeout(10)->withHeaders([
                    'Authorization' => env('FONNTE_TOKEN')
                ])->post('https://api.fonnte.com/send', [
                    'target'  => $cleanPhone,
                    'message' => $pesanKirim,
                ]);
            } catch (\Exception $e) {
                Log::error('Fonnte Non-Report Reply Error: ' . $e->getMessage());
            }

            return response()->json([
                'status'  => 'guidance_sent',
                'message' => 'Pesan bukan laporan fasilitas. Panduan format berhasil dikirimkan.',
            ]);
        }

        // Susun payload agar bisa dilempar ke method store() kita untuk membuat tiket resmi
        $request->merge([
            'phone_number'  => $cleanPhone,
            'nama_pengirim' => $name,
            'kategori'      => $kategori,
            'ruangan'       => $ruangan,
            'masalah_asli'  => $message,
            'masalah_baku'  => $rangkumanAi ?: $message,
            'rangkuman_ai'  => $rangkumanAi,
            'prioritas'     => strtolower($prioritas),
            'foto_path'     => $downloadedFotoPath,
        ]);

        // Simpan tiket dan kirim notif ke grup sarpras
        $this->store($request);
        
        // Return success status
        return response()->json([
            'status' => 'success'
        ]);
    }
}
