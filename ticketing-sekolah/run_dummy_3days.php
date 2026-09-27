<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Ticket;
use Carbon\Carbon;

// Hapus tiket yang baru saja kita buat hari ini (supaya tidak numpuk terlalu banyak)
Ticket::where('created_at', '>=', Carbon::now()->startOfDay())->delete();

$guru = User::where('role', 'guru')->first();

$masalah = [
    'AC menetes ke lantai', 'Kabel proyektor putus', 'Komputer guru tidak bisa menyala',
    'Kipas angin copot', 'Pintu macet tidak bisa dikunci', 'Kaca jendela retak',
    'Lampu mati satu', 'Stop kontak korsleting', 'Spidol habis', 'Meja guru goyang parah'
];

// Buat 30 tiket tersebar merata dalam 3 hari ke belakang
for ($i = 0; $i < 30; $i++) {
    // 0 = hari ini, 1 = kemarin, 2 = lusa, 3 = 3 hari lalu
    $daysBack = $i % 4; // Biar pasti terdistribusi merata ke 4 hari (0, 1, 2, 3)
    $randomDate = Carbon::now()->subDays($daysBack)->setHour(rand(7, 15))->setMinute(rand(0, 59));

    Ticket::create([
        'user_id' => $guru->id,
        'ruangan' => 'Ruang Kelas 10-' . (($i % 10) + 1), 
        'masalah_asli' => 'Laporan: ' . strtolower($masalah[$i % count($masalah)]),
        'masalah_baku' => $masalah[$i % count($masalah)],
        'kategori' => $i % 2 == 0 ? 'Elektronik' : 'Infrastruktur',
        'status' => ['pending', 'proses', 'selesai'][rand(0, 2)],
        'prioritas' => ['rendah', 'sedang', 'tinggi'][rand(0, 2)],
        'created_at' => $randomDate,
        'updated_at' => $randomDate,
    ]);
}

echo "30 new tickets created (distributed evenly 3 days back)!";
