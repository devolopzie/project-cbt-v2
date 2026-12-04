<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiTicketClassifierService
{
    /**
     * Deteksi apakah pesan warga hanyalah sapaan / percakapan umum (bukan laporan tiket).
     * Mengembalikan teks balasan conversational jika bukan laporan, atau null jika memang laporan.
     */
    public function detectConversationalReply(string $message, string $senderName = 'Kak'): ?string
    {
        $clean = trim(mb_strtolower(preg_replace('/[^\p{L}\p{N}\s\?]/u', ' ', $message)));
        $clean = preg_replace('/\s+/', ' ', $clean);

        if ($clean === '') {
            return "Halo {$senderName}! 👋 Ada yang bisa saya bantu hari ini? Silakan ceritakan kendala fasilitas, barang hilang/temuan, atau aduan yang ingin dilaporkan.";
        }

        // 0. Niat melapor tanpa detail masalah/lokasi (contoh: "saya mau laporan", "mau lapor min")
        $words = explode(' ', $clean);
        $intentOnlyPhrases = [
            'mau lapor', 'mau laporan', 'mau melapor', 'ingin lapor', 'ingin melapor',
            'saya mau lapor', 'saya mau laporan', 'saya ingin lapor', 'saya ingin melapor',
            'aku mau lapor', 'aku mau laporan', 'izin lapor', 'izin melapor',
            'mau buat laporan', 'mau bikin laporan', 'lapor', 'laporan', 'lapor min', 'lapor pak', 'lapor bu',
        ];
        if (in_array($clean, $intentOnlyPhrases, true) || (count($words) <= 5 && preg_match('/^(saya|aku|gue|gua|izin|mau|ingin|min|pak|bu|kak)?\s*(mau|ingin|izin)?\s*(buat|bikin)?\s*(lapor|laporan|melapor|ngadu|aduin|aduan)(\s+(min|pak|bu|kak|dong|nih|ya))?$/i', $clean))) {
            return "Siap, <b>{$senderName}</b>! Silakan ceritakan <b>detail kendala/kejadiannya</b> dan <b>lokasi/ruangannya</b> ya (boleh sekalian kirim foto bukti jika ada). Setelah jelas, langsung saya buatkan nomor tiketnya.";
        }

        // Jika mengandung kata kunci laporan nyata, langsung lanjut ke pembuatan tiket
        $reportIndicators = [
            'rusak', 'bocor', 'mati', 'patah', 'korslet', 'error', 'macet', 'panas', 'bermasalah', 'netes', 'pecah', 'jebol',
            'hilang', 'kehilangan', 'nemu', 'menemukan', 'temuan', 'tertinggal', 'ketinggalan', 'pencurian', 'maling',
            'bully', 'bullying', 'perundungan', 'palak', 'dipalak', 'konseling', 'berantem', 'berkelahi', 'ancam', 'ejek',
            'rokok', 'ngerokok', 'merokok', 'vape', 'bolos', 'tawuran', 'kelahi', 'nakal', 'melanggar',
            'tolong perbaiki', 'minta tolong',
        ];
        if ($this->containsAny($clean, $reportIndicators)) {
            return null;
        }

        // 1. Sapaan / salam / tes
        $greetings = [
            'halo', 'hallo', 'hello', 'hai', 'hay', 'hi', 'hey', 'p', 'ping', 'tes', 'test', 'testing',
            'assalamualaikum', 'assalamu alaikum', 'salam', 'selamat pagi', 'pagi', 'selamat siang', 'siang',
            'selamat sore', 'sore', 'selamat malam', 'malam', 'permisi', 'min', 'admin', 'bot', 'kak', 'pak', 'bu',
        ];
        if (in_array($clean, $greetings, true) || (count($words) <= 3 && $this->containsAny($clean, ['halo', 'hallo', 'hai', 'hello', 'assalamualaikum', 'permisi', 'pagi', 'siang', 'sore', 'malam', 'tes', 'test']))) {
            return "Halo <b>{$senderName}</b>! 👋\n\n"
                . "Saya asisten <b>Aduanku.AI SMK Wikrama Bogor</b>. Ada kendala atau hal yang ingin Anda laporkan hari ini?\n\n"
                . "Anda bisa langsung ceritakan dengan bahasa santai, misalnya:\n"
                . "• 🔧 <i>\"AC di Lab PPLG 1 bocor airnya netes\"</i> (Sarpras)\n"
                . "• 🛡️ <i>\"Saya kehilangan tumbler biru di kantin\"</i> (Keamanan)\n"
                . "• 🔒 <i>\"Bu saya mau konseling/lapor rahasia...\"</i> (Kesiswaan &amp; BK)\n\n"
                . "Silakan ketik detail laporannya ya, nanti langsung saya buatkan nomor tiketnya! 😊";
        }

        // 2. Ucapan terima kasih / penutup
        if (count($words) <= 5 && $this->containsAny($clean, ['makasih', 'terima kasih', 'thanks', 'thank you', 'thx', 'ok', 'oke', 'okay', 'siap', 'mantap', 'sip', 'baik'])) {
            return "Sama-sama, <b>{$senderName}</b>! 😊 Kalau ada kendala lain di sekolah, langsung chat saya kapan saja ya.";
        }

        // 3. Pertanyaan cara pakai / info bot
        if ($this->containsAny($clean, ['cara lapor', 'gimana cara', 'bagaimana cara', 'bisa apa', 'fitur', 'bantuan', 'help', 'menu'])) {
            return "Gampang banget, <b>{$senderName}</b>! 🙌\n\n"
                . "Cukup kirim pesan berisi <b>masalah</b> dan <b>lokasi/ruangan</b> (boleh sekalian kirim foto). Sistem AI akan otomatis meneruskan ke divisi yang tepat (<b>Sarpras</b>, <b>Keamanan</b>, atau <b>Kesiswaan &amp; BK</b>) dan membalas dengan kode tiket Anda.";
        }

        // 4. Pesan terlalu singkat (<= 2 kata) dan tidak punya indikasi masalah
        if (count($words) <= 2 && mb_strlen($clean) <= 15) {
            return "Halo <b>{$senderName}</b>! Pesan Anda masih terlalu singkat nih 😅\n"
                . "Boleh jelaskan lebih detail apa yang terjadi dan di ruangan/lokasi mana? Nanti langsung saya proses menjadi tiket laporan.";
        }

        return null;
    }

    /**
     * Analisis pesan masuk menggunakan Google Gemini API dengan fallback lokal smartHybridAnalyze().
     *
     * @return array<string, mixed>
     */
    public function analyze(string $message): array
    {
        $startedAt = microtime(true);
        $apiKey = config('services.gemini.api_key');
        $model = config('services.gemini.model', 'gemini-3.5-flash-lite');

        if (!empty($apiKey)) {
            try {
                $geminiResult = $this->callGemini($message, $apiKey, $model);
                if ($geminiResult !== null) {
                    $geminiResult['ai_provider'] = 'gemini';
                    $geminiResult['response_time_ms'] = (int) round((microtime(true) - $startedAt) * 1000);
                    return $this->normalizeResult($geminiResult, $message);
                }
            } catch (\Throwable $e) {
                Log::warning('Gemini API failed, falling back to smartHybridAnalyze: ' . $e->getMessage());
            }
        }

        $fallback = $this->smartHybridAnalyze($message);
        $fallback['ai_provider'] = 'hybrid_fallback';
        $fallback['response_time_ms'] = (int) round((microtime(true) - $startedAt) * 1000);

        return $this->normalizeResult($fallback, $message);
    }

    /**
     * Memanggil Google Gemini REST API untuk klasifikasi JSON terstruktur.
     */
    protected function callGemini(string $message, string $apiKey, string $model): ?array
    {
        $prompt = <<<PROMPT
Anda adalah AI Smart Router untuk Sistem Helpdesk Terpadu SMK Wikrama Bogor.
Analisis pesan laporan warga sekolah berikut lalu kembalikan HANYA JSON valid (tanpa markdown) dengan struktur persis:
{
  "department_code": "SARPRAS" | "KEAMANAN" | "KESISWAAN",
  "kategori": "nama kategori singkat",
  "prioritas": "Rendah" | "Sedang" | "Tinggi",
  "ruangan": "nama ruangan atau lokasi spesifik (default: Umum)",
  "masalah_baku": "kalimat laporan dalam bahasa Indonesia baku dan rapi",
  "rangkuman_ai": "ringkasan 1 kalimat untuk admin",
  "is_confidential": true | false,
  "detail": {
    "nama_aset": "jika SARPRAS, sebutkan nama aset/fasilitas atau null",
    "tingkat_kerusakan": "ringan" | "sedang" | "berat",
    "jenis_laporan": "hilang" | "temuan",
    "nama_barang": "jika KEAMANAN, sebutkan nama barang atau null",
    "ciri_barang": "ciri barang atau null",
    "jenis_kasus": "jika KESISWAAN, misal Perundungan / Konseling / Kedisiplinan",
    "tingkat_kerahasiaan": "rahasia" | "sangat_rahasia",
    "butuh_konseling": true | false
  }
}

Aturan Routing:
- SARPRAS: kerusakan fasilitas (AC, listrik, lampu, proyektor, meja/kursi, toilet, WiFi, komputer lab) DAN semua laporan barang hilang / kehilangan barang (kategori wajib: "Barang Hilang", detail.jenis_laporan: "hilang").
- KEAMANAN: barang temuan (ditemukan/nemu barang), keamanan lingkungan sekolah, penjagaan pos satpam.
- KESISWAAN: bullying/perundungan, pemalakan, konflik siswa, stres/curhat/konseling, aduan perilaku siswa. WAJIB is_confidential = true.

Pesan warga:
"{$message}"
PROMPT;

        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

        $response = Http::timeout(12)->post($endpoint, [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt],
                    ],
                ],
            ],
            'generationConfig' => [
                'temperature' => 0.15,
                'responseMimeType' => 'application/json',
            ],
        ]);

        if (!$response->successful()) {
            Log::warning('Gemini HTTP error: ' . $response->status() . ' - ' . $response->body());
            return null;
        }

        $rawText = data_get($response->json(), 'candidates.0.content.parts.0.text');
        if (!is_string($rawText) || trim($rawText) === '') {
            return null;
        }

        $cleanJson = preg_replace('/^```json\s*|\s*```$/i', '', trim($rawText));
        $decoded = json_decode($cleanJson, true);

        return is_array($decoded) ? $decoded : null;
    }

    /**
     * Fallback lokal berbasis heuristik & kata kunci bahasa Indonesia (tanpa ketergantungan internet).
     */
    public function smartHybridAnalyze(string $message): array
    {
        $lower = mb_strtolower($message);

        // 1. Deteksi KESISWAAN & BK (Prioritas deteksi privasi tertinggi)
        $kesiswaanKeywords = [
            'bully', 'bullying', 'dirundung', 'perundungan', 'palak', 'dipalak', 'ejek', 'diejek',
            'konseling', 'curhat', 'bk', 'kesiswaan', 'berantem', 'berkelahi', 'tawuran', 'tauran',
            'intimidasi', 'ancam', 'diancam', 'rahasia', 'stres', 'depresi', 'pelecehan', 'bolos',
            'rokok', 'ngerokok', 'merokok', 'vape', 'pelanggaran', 'siswa', 'siswi', 'murid',
            'kekerasan', 'pukul', 'dipukul', 'tonjok', 'ditonjok', 'keroyok', 'dikeroyok',
            'bacok', 'sajam', 'ribut', 'hantam', 'antem', 'aniaya', 'geng', 'miras', 'mabuk', 'anak wikrama',
        ];
        if ($this->containsAny($lower, $kesiswaanKeywords)) {
            $isUrgentViolence = $this->containsAny($lower, [
                'bully', 'bullying', 'perundungan', 'palak', 'dipalak', 'ancam', 'pelecehan', 'berkelahi',
                'berantem', 'tawuran', 'tauran', 'kekerasan', 'pukul', 'dipukul', 'tonjok', 'keroyok',
                'dikeroyok', 'bacok', 'sajam', 'aniaya', 'hantam', 'antem',
            ]);

            return [
                'department_code' => 'KESISWAAN',
                'kategori' => $isUrgentViolence ? 'Kekerasan / Bullying & Tawuran' : 'Konseling & Aduan Siswa',
                'prioritas' => $isUrgentViolence ? 'Tinggi' : 'Sedang',
                'ruangan' => $this->extractRoom($message) ?? 'Ruang BK',
                'masalah_baku' => 'Laporan pengaduan siswa bersifat rahasia: ' . trim($message),
                'rangkuman_ai' => $isUrgentViolence
                    ? 'Dugaan kasus kekerasan/tawuran/perundungan siswa, ditandai sangat rahasia dan butuh penanganan segera oleh Kesiswaan & BK.'
                    : 'Permintaan pendampingan/konseling atau aduan siswa bersifat rahasia untuk tim Kesiswaan & BK.',
                'is_confidential' => true,
                'detail' => [
                    'jenis_kasus' => $isUrgentViolence ? 'Kekerasan / Bullying / Tawuran' : 'Konseling & Aduan Siswa',
                    'tingkat_kerahasiaan' => $isUrgentViolence ? 'sangat_rahasia' : 'rahasia',
                    'butuh_konseling' => true,
                ],
            ];
        }

        // 2. Deteksi BARANG HILANG (masuk SARPRAS) vs BARANG TEMUAN / KEAMANAN (masuk KEAMANAN)
        $itemKeywords = [
            'hilang', 'kehilangan', 'ketinggalan', 'tertinggal', 'nemu', 'menemukan', 'temuan',
            'ditemukan', 'lost', 'found', 'satpam', 'keamanan', 'pencurian', 'maling',
            'dompet', 'tumbler', 'botol minum', 'kunci', 'flashdisk', 'helm', 'kartu pelajar', 'jaket', 'hp hilang',
        ];
        if ($this->containsAny($lower, $itemKeywords)) {
            $isTemuan = $this->containsAny($lower, ['nemu', 'menemukan', 'temuan', 'ditemukan']);
            $isSecurityOnly = !$this->containsAny($lower, ['hilang', 'kehilangan', 'ketinggalan'])
                && $this->containsAny($lower, ['satpam', 'keamanan', 'pencurian', 'maling']);
            $barang = $this->extractLostItem($message);

            if ($isTemuan || $isSecurityOnly) {
                return [
                    'department_code' => 'KEAMANAN',
                    'kategori' => $isTemuan ? 'Barang Temuan' : 'Keamanan Lingkungan',
                    'prioritas' => $isSecurityOnly ? 'Tinggi' : 'Rendah',
                    'ruangan' => $this->extractRoom($message) ?? 'Area Sekolah',
                    'masalah_baku' => ($isTemuan ? 'Laporan penemuan barang: ' : 'Laporan keamanan sekolah: ') . trim($message),
                    'rangkuman_ai' => ($isTemuan ? 'Barang temuan' : 'Laporan keamanan') . " ({$barang}) diteruskan ke Divisi Keamanan / Pos Satpam.",
                    'is_confidential' => false,
                    'detail' => [
                        'jenis_laporan' => 'temuan',
                        'nama_barang' => $barang,
                        'ciri_barang' => trim($message),
                    ],
                ];
            }

            return [
                'department_code' => 'SARPRAS',
                'kategori' => 'Barang Hilang',
                'prioritas' => $this->containsAny($lower, ['hp', 'laptop', 'dompet', 'kunci']) ? 'Tinggi' : 'Sedang',
                'ruangan' => $this->extractRoom($message) ?? 'Area Sekolah',
                'masalah_baku' => 'Laporan kehilangan barang: ' . trim($message),
                'rangkuman_ai' => "Laporan barang hilang ({$barang}) diteruskan ke Divisi Sarpras (Halaman Barang Hilang).",
                'is_confidential' => false,
                'detail' => [
                    'jenis_laporan' => 'hilang',
                    'nama_barang' => $barang,
                    'ciri_barang' => trim($message),
                ],
            ];
        }

        // 3. Default: SARPRAS (Kerusakan Fasilitas & Aset)
        $isHigh = $this->containsAny($lower, ['bocor', 'korslet', 'listrik', 'kebakar', 'meledak', 'mati total', 'parah', 'darurat', 'ac', 'proyektor', 'wifi', 'server', 'komputer']);
        $isIt = $this->containsAny($lower, ['wifi', 'internet', 'proyektor', 'komputer', 'pc', 'monitor', 'keyboard', 'jaringan', 'hdmi', 'switch']);
        $isAcElectric = $this->containsAny($lower, ['ac', 'listrik', 'lampu', 'stopkontak', 'kipas', 'korslet', 'saklar']);

        $kategori = $isIt ? 'Jaringan & Perangkat IT' : ($isAcElectric ? 'Kelistrikan & AC' : 'Fasilitas Kelas & Meubelair');
        $ruangan = $this->extractRoom($message) ?? 'Umum';
        $aset = $this->extractAssetName($lower);

        return [
            'department_code' => 'SARPRAS',
            'kategori' => $kategori,
            'prioritas' => $isHigh ? 'Tinggi' : 'Sedang',
            'ruangan' => $ruangan,
            'masalah_baku' => 'Laporan kendala fasilitas/aset di ' . $ruangan . ': ' . trim($message),
            'rangkuman_ai' => "Gangguan {$kategori} ({$aset}) di {$ruangan} membutuhkan pengecekan tim Sarpras.",
            'is_confidential' => false,
            'detail' => [
                'nama_aset' => $aset,
                'tingkat_kerusakan' => $this->containsAny($lower, ['parah', 'mati total', 'patah', 'korslet', 'hancur']) ? 'berat' : ($isHigh ? 'sedang' : 'ringan'),
            ],
        ];
    }

    /**
     * Normalisasi output agar konsisten dengan Enum Title Case (Rendah, Sedang, Tinggi) dan 3 kode divisi.
     */
    protected function normalizeResult(array $result, string $originalMessage): array
    {
        $dept = strtoupper(trim((string) ($result['department_code'] ?? 'SARPRAS')));
        if (!in_array($dept, ['SARPRAS', 'KEAMANAN', 'KESISWAAN'], true)) {
            $dept = 'SARPRAS';
        }

        $rawPriority = mb_strtolower(trim((string) ($result['prioritas'] ?? 'sedang')));
        $prioritas = match (true) {
            str_contains($rawPriority, 'tinggi') || str_contains($rawPriority, 'high') || str_contains($rawPriority, 'urgent') => 'Tinggi',
            str_contains($rawPriority, 'rendah') || str_contains($rawPriority, 'low') => 'Rendah',
            default => 'Sedang',
        };

        $isConfidential = (bool) ($result['is_confidential'] ?? false);
        if ($dept === 'KESISWAAN') {
            $isConfidential = true;
        }

        return [
            'department_code' => $dept,
            'kategori' => trim((string) ($result['kategori'] ?? 'Umum')),
            'prioritas' => $prioritas,
            'ruangan' => trim((string) ($result['ruangan'] ?? 'Umum')) ?: 'Umum',
            'masalah_baku' => trim((string) ($result['masalah_baku'] ?? $originalMessage)),
            'rangkuman_ai' => trim((string) ($result['rangkuman_ai'] ?? 'Laporan diterima oleh AI Smart Router.')),
            'is_confidential' => $isConfidential,
            'detail' => is_array($result['detail'] ?? null) ? $result['detail'] : [],
            'ai_provider' => $result['ai_provider'] ?? 'hybrid_fallback',
            'response_time_ms' => (int) ($result['response_time_ms'] ?? 0),
        ];
    }

    protected function containsAny(string $haystack, array $needles): bool
    {
        foreach ($needles as $needle) {
            if (str_contains($haystack, $needle)) {
                return true;
            }
        }
        return false;
    }

    protected function extractRoom(string $message): ?string
    {
        $patterns = [
            '/(lab\s+[a-z0-9\s]{2,15})/i',
            '/(ruang(?:an)?\s+[a-z0-9\s]{1,15})/i',
            '/(kelas\s+[a-z0-9\-\s]{2,15})/i',
            '/(lapangan(?:\s+utama)?|kantin|masjid|perpustakaan|toilet|parkiran|koridor(?:\s+lantai\s+\d)?|lobby)/i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $message, $matches)) {
                return trim(preg_replace('/\s+/', ' ', $matches[1]));
            }
        }

        return null;
    }

    protected function extractLostItem(string $message): string
    {
        $items = [
            'tumbler' => 'Tumbler / Botol Minum',
            'botol' => 'Botol Minum',
            'dompet' => 'Dompet',
            'kunci' => 'Kunci',
            'flashdisk' => 'Flashdisk',
            'helm' => 'Helm',
            'hp' => 'Handphone',
            'handphone' => 'Handphone',
            'laptop' => 'Laptop',
            'jaket' => 'Jaket / Sweater',
            'tas' => 'Tas',
            'kartu' => 'Kartu Pelajar / Identitas',
            'jam tangan' => 'Jam Tangan',
        ];

        $lower = mb_strtolower($message);
        foreach ($items as $key => $label) {
            if (str_contains($lower, $key)) {
                return $label;
            }
        }

        return 'Barang Pribadi';
    }

    protected function extractAssetName(string $lower): string
    {
        $assets = [
            'ac' => 'Unit AC',
            'proyektor' => 'Proyektor',
            'komputer' => 'Komputer Lab',
            'pc' => 'Komputer Lab',
            'lampu' => 'Lampu Ruangan',
            'kipas' => 'Kipas Angin',
            'wifi' => 'Access Point / WiFi',
            'meja' => 'Meja Belajar',
            'kursi' => 'Kursi Kelas',
            'pintu' => 'Pintu Ruangan',
            'keran' => 'Keran Air / Sanitasi',
            'dispenser' => 'Dispenser',
        ];

        foreach ($assets as $key => $label) {
            if (str_contains($lower, $key)) {
                return $label;
            }
        }

        return 'Fasilitas Sekolah';
    }
}
