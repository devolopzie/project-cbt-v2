<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Http;

$dummyPath = storage_path('app/dummy_test.jpg');

// Bikin gambar merah kotak asli pakai GD (Laragon pasti punya)
if (function_exists('imagecreatetruecolor')) {
    $im = imagecreatetruecolor(300, 300);
    $bg = imagecolorallocate($im, 46, 68, 52); // Sage green background
    $text_color = imagecolorallocate($im, 255, 255, 255);
    imagefill($im, 0, 0, $bg);
    imagestring($im, 5, 50, 140, 'INI FOTO KERUSAKAN', $text_color);
    imagejpeg($im, $dummyPath);
    imagedestroy($im);
} else {
    // Kalau GD ga ada, bikin file teks palsu yang nyamar jadi jpg
    file_put_contents($dummyPath, 'ini file palsu');
}

echo "Membuat tiket baru beserta upload foto...\n\n";

$response = Http::attach('foto', file_get_contents($dummyPath), 'dummy_test.jpg')
    ->post('http://127.0.0.1:8000/api/webhook/tickets', [
        'phone_number' => '087743674815',
        'nama_pengirim' => 'Testing Foto Terminal',
        'kategori' => 'Infrastruktur',
        'ruangan' => 'Ruang Lab',
        'masalah_asli' => 'AC bocor netes air banyak banget',
        'masalah_baku' => 'AC bocor dan meneteskan banyak air.',
        'prioritas' => 'Tinggi'
    ]);

echo "HTTP Status : " . $response->status() . "\n";
echo "Respons API : " . $response->body() . "\n";

// Bersihin sisa file tes
if (file_exists($dummyPath)) {
    unlink($dummyPath);
}
