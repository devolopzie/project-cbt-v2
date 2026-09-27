<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Ticket;
use Carbon\Carbon;

$guru = User::where('role', 'guru')->first();
if (!$guru) {
    $guru = User::create([
        'name' => 'Bpk. Budi (Guru)',
        'email' => 'budi_' . uniqid() . '@sekolah.com',
        'password' => bcrypt('password'),
        'role' => 'guru',
        'phone_number' => '0812' . rand(10000000, 99999999)
    ]);
}

$ruangan_sama = 'Lab Komputer 1'; 

$masalah = [
    'AC menetes ke lantai', 'Kabel proyektor putus', 'Komputer guru tidak bisa menyala',
    'Kipas angin copot', 'Pintu macet tidak bisa dikunci', 'Kaca jendela retak',
    'Lampu mati satu', 'Stop kontak korsleting', 'Spidol habis', 'Meja guru goyang parah',
    'Keramik pecah', 'Wastafel mampet', 'Air kran mati', 'Kunci lemari patah', 'Tembok rembes'
];

for ($i = 0; $i < 30; $i++) {
    // Acak tanggal mulai dari 1 Agustus 2026 sampai hari ini
    $startDate = Carbon::create(2026, 8, 1);
    $diffDays = now()->diffInDays($startDate);
    
    $randomDate = $startDate->copy()->addDays(rand(0, $diffDays))->addHours(rand(7, 16));

    Ticket::create([
        'user_id' => $guru->id,
        'ruangan' => $i < 5 ? $ruangan_sama : 'Ruang Kelas 10-' . (($i % 10) + 1), 
        'masalah_asli' => 'Laporan: ' . strtolower($masalah[$i % count($masalah)]),
        'masalah_baku' => $masalah[$i % count($masalah)],
        'kategori' => $i % 2 == 0 ? 'Elektronik' : 'Infrastruktur',
        'status' => ['pending', 'proses', 'selesai'][rand(0, 2)],
        'prioritas' => ['rendah', 'sedang', 'tinggi'][rand(0, 2)],
        'created_at' => $randomDate,
        'updated_at' => $randomDate,
    ]);
}

echo "30 Dummy tickets created successfully!";
