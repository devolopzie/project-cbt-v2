<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Ticket;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

Schema::disableForeignKeyConstraints();
\App\Models\TicketHistory::truncate();
Ticket::truncate();
Schema::enableForeignKeyConstraints();

$gurus = [
    ['nomor_induk' => '19800101', 'nama_lengkap' => 'Budi Santoso', 'posisi' => 'Guru'],
    ['nomor_induk' => '19820202', 'nama_lengkap' => 'Siti Aminah', 'posisi' => 'Guru'],
    ['nomor_induk' => '19850303', 'nama_lengkap' => 'Agus Setiawan', 'posisi' => 'Guru'],
];

$guruUsers = [];
foreach ($gurus as $guruData) {
    Warga::updateOrCreate(
        ['nomor_induk' => $guruData['nomor_induk']],
        $guruData
    );

    $user = User::updateOrCreate(
        ['email' => strtolower(str_replace(' ', '', $guruData['nama_lengkap'])) . '@sekolah.com'],
        [
            'name' => $guruData['nama_lengkap'],
            'password' => Hash::make('password123'),
            'role' => 'guru',
            'nomor_induk' => $guruData['nomor_induk'],
        ]
    );
    $guruUsers[] = $user;
}

$tickets = [
    [
        'user_id' => $guruUsers[0]->id,
        'lokasi' => 'Gedung Utama',
        'ruangan' => '322',
        'kategori' => 'AC',
        'masalah_asli' => 'AC mati total panas banget min.',
        'masalah_baku' => 'AC ruangan mati total.',
        'rangkuman_ai' => 'AC mati total di Ruangan 322, perlu pengecekan kelistrikan atau freon.',
        'status' => 'pending',
        'created_at' => now()->subHours(2),
        'updated_at' => now()->subHours(2),
    ],
    [
        'user_id' => $guruUsers[1]->id,
        'lokasi' => 'Gedung Utama',
        'ruangan' => '322',
        'kategori' => 'Hardware',
        'masalah_asli' => 'Kabel proyektor putus gak bisa dipake presentasi.',
        'masalah_baku' => 'Kabel proyektor putus.',
        'rangkuman_ai' => 'Kabel proyektor terputus di Ruangan 322, butuh penggantian kabel VGA/HDMI.',
        'status' => 'proses',
        'created_at' => now()->subHours(5),
        'updated_at' => now()->subHours(5),
    ],
    [
        'user_id' => $guruUsers[2]->id,
        'lokasi' => 'Gedung Utama',
        'ruangan' => '322',
        'kategori' => 'Fasilitas',
        'masalah_asli' => 'Meja guru kaki nya patah satu bahaya kalau dipake.',
        'masalah_baku' => 'Kaki meja guru patah.',
        'rangkuman_ai' => 'Kaki meja guru patah di Ruangan 322, perlu diperbaiki atau diganti.',
        'status' => 'selesai',
        'created_at' => now()->subDays(1),
        'updated_at' => now()->subDays(1),
    ],
    [
        'user_id' => $guruUsers[0]->id,
        'lokasi' => 'Gedung Sayap Kiri',
        'ruangan' => '128',
        'kategori' => 'Kelistrikan',
        'masalah_asli' => 'Lampu belakang mati gelap banget kalau nulis.',
        'masalah_baku' => 'Lampu bagian belakang ruangan mati.',
        'rangkuman_ai' => 'Lampu belakang ruangan 128 mati, perlu penggantian bohlam.',
        'status' => 'pending',
        'created_at' => now()->subHours(1),
        'updated_at' => now()->subHours(1),
    ],
    [
        'user_id' => $guruUsers[1]->id,
        'lokasi' => 'Gedung Utama',
        'ruangan' => '323',
        'kategori' => 'Fasilitas',
        'masalah_asli' => 'Kipas angin suaranya berisik banget ngeganggu konsentrasi.',
        'masalah_baku' => 'Kipas angin mengeluarkan suara berisik.',
        'rangkuman_ai' => 'Kipas angin berisik di Ruangan 323, butuh pelumasan atau pengecekan dinamo.',
        'status' => 'proses',
        'created_at' => now()->subHours(3),
        'updated_at' => now()->subHours(3),
    ],
    [
        'user_id' => $guruUsers[2]->id,
        'lokasi' => 'Gedung Sayap Kanan',
        'ruangan' => '145',
        'kategori' => 'Fasilitas',
        'masalah_asli' => 'Pintu susah ditutup engselnya kayanya rusak.',
        'masalah_baku' => 'Engsel pintu rusak sehingga sulit ditutup.',
        'rangkuman_ai' => 'Engsel pintu rusak di Ruangan 145, butuh perbaikan agar bisa ditutup rapat.',
        'status' => 'pending',
        'created_at' => now()->subDays(2),
        'updated_at' => now()->subDays(2),
    ],
    [
        'user_id' => $guruUsers[0]->id,
        'lokasi' => 'Gedung Belakang',
        'ruangan' => '412',
        'kategori' => 'Fasilitas',
        'masalah_asli' => 'Jendela kacanya retak takut pecah kena angin.',
        'masalah_baku' => 'Kaca jendela retak.',
        'rangkuman_ai' => 'Kaca jendela retak di Ruangan 412, perlu diganti segera agar tidak membahayakan.',
        'status' => 'selesai',
        'created_at' => now()->subDays(4),
        'updated_at' => now()->subDays(4),
    ],
    [
        'user_id' => $guruUsers[1]->id,
        'lokasi' => 'Gedung Sayap Kiri',
        'ruangan' => '101',
        'kategori' => 'Saluran Air',
        'masalah_asli' => 'Wastafel kerannya bocor air netes terus mubazir.',
        'masalah_baku' => 'Keran wastafel bocor.',
        'rangkuman_ai' => 'Keran air bocor di wastafel Ruangan 101, perlu perbaikan seal atau ganti keran.',
        'status' => 'pending',
        'created_at' => now()->subMinutes(30),
        'updated_at' => now()->subMinutes(30),
    ],
    [
        'user_id' => $guruUsers[2]->id,
        'lokasi' => 'Gedung Sayap Kanan',
        'ruangan' => '204',
        'kategori' => 'Fasilitas',
        'masalah_asli' => 'Kursi murid kurang 2 buah ada murid yg terpaksa duduk berdua.',
        'masalah_baku' => 'Kekurangan dua buah kursi murid.',
        'rangkuman_ai' => 'Ruangan 204 kekurangan dua kursi murid, perlu penambahan dari gudang.',
        'status' => 'proses',
        'created_at' => now()->subHours(12),
        'updated_at' => now()->subHours(12),
    ],
    [
        'user_id' => $guruUsers[0]->id,
        'lokasi' => 'Gedung Atas',
        'ruangan' => '505',
        'kategori' => 'Kelistrikan',
        'masalah_asli' => 'Stop kontak bau gosong dan keluar percikan api.',
        'masalah_baku' => 'Stop kontak korslet (bau gosong dan memercikkan api).',
        'rangkuman_ai' => 'Korsleting pada stop kontak di Ruangan 505 (bahaya kebakaran), perlu segera diputus alirannya dan diganti.',
        'status' => 'pending',
        'created_at' => now()->subMinutes(15),
        'updated_at' => now()->subMinutes(15),
    ]
];

foreach ($tickets as $t) {
    Ticket::create($t);
}

echo "10 Dummy Tickets Created Successfully with Guru users.\n";
