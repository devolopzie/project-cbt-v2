<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Department;
use App\Models\Location;
use App\Models\MessageLog;
use App\Models\SchoolAsset;
use App\Models\Ticket;
use App\Models\TicketAttachment;
use App\Models\TicketFeedback;
use App\Models\TicketHistory;
use App\Models\TicketKesiswaanDetail;
use App\Models\TicketLostFoundDetail;
use App\Models\TicketSarprasDetail;
use App\Models\TicketTransfer;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // =====================================================
        // 1. MASTER DEPARTMENTS (3 DIVISI)
        // =====================================================
        $sarpras = Department::create([
            'code' => 'SARPRAS',
            'name' => 'Sarana & Prasarana',
            'description' => 'Penanganan kerusakan fasilitas, aset kelas, kelistrikan, AC, dan infrastruktur IT sekolah.',
            'whatsapp_group_id' => '120363000001@g.us',
            'telegram_chat_id' => '-1002000000001',
            'is_active' => true,
        ]);

        $keamanan = Department::create([
            'code' => 'KEAMANAN',
            'name' => 'Keamanan & Lost & Found',
            'description' => 'Laporan barang hilang, barang temuan, dan keamanan lingkungan sekolah.',
            'whatsapp_group_id' => '120363000002@g.us',
            'telegram_chat_id' => '-1002000000002',
            'is_active' => true,
        ]);

        $kesiswaan = Department::create([
            'code' => 'KESISWAAN',
            'name' => 'Kesiswaan & BK',
            'description' => 'Aduan siswa, laporan perundungan (bullying), dan layanan konseling bersifat rahasia.',
            'whatsapp_group_id' => '120363000003@g.us',
            'telegram_chat_id' => '-1002000000003',
            'is_active' => true,
        ]);

        // =====================================================
        // 2. MASTER CATEGORIES + SLA HOURS
        // =====================================================
        $catAc = Category::create([
            'department_id' => $sarpras->id,
            'name' => 'Kelistrikan & AC',
            'default_priority' => 'Tinggi',
            'sla_hours' => 12,
            'is_confidential_default' => false,
        ]);
        $catKelas = Category::create([
            'department_id' => $sarpras->id,
            'name' => 'Fasilitas Kelas & Meubelair',
            'default_priority' => 'Sedang',
            'sla_hours' => 24,
            'is_confidential_default' => false,
        ]);
        $catIt = Category::create([
            'department_id' => $sarpras->id,
            'name' => 'Jaringan & Perangkat IT',
            'default_priority' => 'Tinggi',
            'sla_hours' => 8,
            'is_confidential_default' => false,
        ]);
        $catHilang = Category::create([
            'department_id' => $keamanan->id,
            'name' => 'Barang Hilang',
            'default_priority' => 'Sedang',
            'sla_hours' => 24,
            'is_confidential_default' => false,
        ]);
        $catTemuan = Category::create([
            'department_id' => $keamanan->id,
            'name' => 'Barang Temuan',
            'default_priority' => 'Rendah',
            'sla_hours' => 12,
            'is_confidential_default' => false,
        ]);
        $catBullying = Category::create([
            'department_id' => $kesiswaan->id,
            'name' => 'Laporan Bullying',
            'default_priority' => 'Tinggi',
            'sla_hours' => 4,
            'is_confidential_default' => true,
        ]);
        $catKonseling = Category::create([
            'department_id' => $kesiswaan->id,
            'name' => 'Konseling & Aduan Siswa',
            'default_priority' => 'Sedang',
            'sla_hours' => 24,
            'is_confidential_default' => true,
        ]);

        // =====================================================
        // 3. HIERARKI LOCATIONS (GEDUNG -> LANTAI -> RUANGAN)
        // =====================================================
        $gdUtama = Location::create(['code' => 'GD-A', 'name' => 'Gedung Utama', 'type' => 'gedung']);
        $gdA_L1 = Location::create(['parent_id' => $gdUtama->id, 'code' => 'GD-A-L1', 'name' => 'Lantai 1', 'type' => 'lantai']);
        $gdA_L2 = Location::create(['parent_id' => $gdUtama->id, 'code' => 'GD-A-L2', 'name' => 'Lantai 2', 'type' => 'lantai']);

        $ruangGuru = Location::create(['parent_id' => $gdA_L1->id, 'code' => 'R-GURU', 'name' => 'Ruang Guru', 'type' => 'ruangan']);
        $ruangBk = Location::create(['parent_id' => $gdA_L1->id, 'code' => 'R-BK', 'name' => 'Ruang BK', 'type' => 'ruangan']);
        $labPplg1 = Location::create(['parent_id' => $gdA_L2->id, 'code' => 'LAB-PPLG-1', 'name' => 'Lab PPLG 1', 'type' => 'ruangan']);
        $labPplg2 = Location::create(['parent_id' => $gdA_L2->id, 'code' => 'LAB-PPLG-2', 'name' => 'Lab PPLG 2', 'type' => 'ruangan']);
        $ruang204 = Location::create(['parent_id' => $gdA_L2->id, 'code' => 'R-204', 'name' => 'Ruang 204', 'type' => 'ruangan']);

        $gdProd = Location::create(['code' => 'GD-B', 'name' => 'Gedung Produktif', 'type' => 'gedung']);
        $gdB_L1 = Location::create(['parent_id' => $gdProd->id, 'code' => 'GD-B-L1', 'name' => 'Lantai 1', 'type' => 'lantai']);
        $lapangan = Location::create(['parent_id' => $gdB_L1->id, 'code' => 'LAP-UTAMA', 'name' => 'Lapangan Utama', 'type' => 'ruangan']);

        // =====================================================
        // 4. MASTER SCHOOL ASSETS
        // =====================================================
        $asetAc = SchoolAsset::create([
            'location_id' => $labPplg1->id,
            'asset_code' => 'AST-AC-001',
            'name' => 'AC Daikin Inverter 2PK',
            'category' => 'Pendingin Ruangan',
            'condition' => 'rusak_ringan',
        ]);
        $asetProyektor = SchoolAsset::create([
            'location_id' => $ruang204->id,
            'asset_code' => 'AST-PRJ-014',
            'name' => 'Proyektor Epson EB-X500',
            'category' => 'Perangkat Presentasi',
            'condition' => 'perbaikan',
        ]);
        $asetSwitch = SchoolAsset::create([
            'location_id' => $labPplg2->id,
            'asset_code' => 'AST-NET-008',
            'name' => 'Switch Cisco Catalyst 24-Port',
            'category' => 'Jaringan IT',
            'condition' => 'baik',
        ]);
        SchoolAsset::create([
            'location_id' => $ruangGuru->id,
            'asset_code' => 'AST-ELK-022',
            'name' => 'Dispenser Galon Bawah Sharp',
            'category' => 'Elektronik Umum',
            'condition' => 'baik',
        ]);

        // =====================================================
        // 5. AKUN ADMIN DEMO (4 AKUN) + PELAPOR (3 AKUN)
        // =====================================================
        $superAdmin = User::create([
            'name' => 'Super Admin Wikrama',
            'email' => 'superadmin@wikrama.sch.id',
            'password' => Hash::make('password123'),
            'phone_number' => '6281100000001',
            'telegram_chat_id' => '100000001',
            'role' => 'super_admin',
            'department_id' => null,
            'nomor_induk' => 'ADM-001',
        ]);

        $adminSarpras = User::create([
            'name' => 'Admin Sarpras (Pak Budi)',
            'email' => 'sarpras@wikrama.sch.id',
            'password' => Hash::make('password123'),
            'phone_number' => '6281100000002',
            'telegram_chat_id' => '100000002',
            'role' => 'admin_divisi',
            'department_id' => $sarpras->id,
            'nomor_induk' => 'ADM-SRP-01',
        ]);

        $adminKeamanan = User::create([
            'name' => 'Admin Keamanan (Pak Dedi)',
            'email' => 'keamanan@wikrama.sch.id',
            'password' => Hash::make('password123'),
            'phone_number' => '6281100000003',
            'telegram_chat_id' => '100000003',
            'role' => 'admin_divisi',
            'department_id' => $keamanan->id,
            'nomor_induk' => 'ADM-KMN-01',
        ]);

        $adminKesiswaan = User::create([
            'name' => 'Admin BK & Kesiswaan (Bu Sari)',
            'email' => 'kesiswaan@wikrama.sch.id',
            'password' => Hash::make('password123'),
            'phone_number' => '6281100000004',
            'telegram_chat_id' => '100000004',
            'role' => 'admin_divisi',
            'department_id' => $kesiswaan->id,
            'nomor_induk' => 'ADM-BK-01',
        ]);

        $siswa1 = User::create([
            'name' => 'Raka Pratama',
            'email' => 'raka.siswa@wikrama.sch.id',
            'password' => Hash::make('password123'),
            'phone_number' => '6281200001001',
            'telegram_chat_id' => '501001001',
            'role' => 'siswa',
            'nomor_induk' => '12409001',
        ]);

        $siswa2 = User::create([
            'name' => 'Nadia Putri',
            'email' => 'nadia.siswa@wikrama.sch.id',
            'password' => Hash::make('password123'),
            'phone_number' => '6281200001002',
            'telegram_chat_id' => '501001002',
            'role' => 'siswa',
            'nomor_induk' => '12409002',
        ]);

        $guru1 = User::create([
            'name' => 'Ibu Ratna Dewi',
            'email' => 'ratna.guru@wikrama.sch.id',
            'password' => Hash::make('password123'),
            'phone_number' => '6281200001003',
            'telegram_chat_id' => '501001003',
            'role' => 'guru',
            'nomor_induk' => '19870512001',
        ]);

        // =====================================================
        // 6. MASTER DATA WARGA SEKOLAH
        // =====================================================
        $wargas = [
            ['nomor_induk' => '12409001', 'nama_lengkap' => 'Raka Pratama', 'posisi' => 'Siswa', 'phone_number' => '6281200001001', 'telegram_chat_id' => '501001001'],
            ['nomor_induk' => '12409002', 'nama_lengkap' => 'Nadia Putri', 'posisi' => 'Siswa', 'phone_number' => '6281200001002', 'telegram_chat_id' => '501001002'],
            ['nomor_induk' => '12409003', 'nama_lengkap' => 'Fajar Nugroho', 'posisi' => 'Siswa', 'phone_number' => '6281200001004', 'telegram_chat_id' => '501001004'],
            ['nomor_induk' => '12409004', 'nama_lengkap' => 'Siti Aulia', 'posisi' => 'Siswa', 'phone_number' => '6281200001005', 'telegram_chat_id' => '501001005'],
            ['nomor_induk' => '19870512001', 'nama_lengkap' => 'Ibu Ratna Dewi', 'posisi' => 'Guru', 'phone_number' => '6281200001003', 'telegram_chat_id' => '501001003'],
            ['nomor_induk' => '19840319002', 'nama_lengkap' => 'Pak Hendra Wijaya', 'posisi' => 'Guru', 'phone_number' => '6281200001006', 'telegram_chat_id' => '501001006'],
            ['nomor_induk' => 'STF-2026-01', 'nama_lengkap' => 'Budi Santoso', 'posisi' => 'Staf', 'phone_number' => '6281100000002', 'telegram_chat_id' => '100000002'],
            ['nomor_induk' => 'STF-2026-02', 'nama_lengkap' => 'Dedi Kurniawan', 'posisi' => 'Staf', 'phone_number' => '6281100000003', 'telegram_chat_id' => '100000003'],
        ];
        foreach ($wargas as $w) {
            Warga::create($w);
        }

        // =====================================================
        // 7. DUMMY TICKETS MULTI-DIVISI + DETAIL 1:1 + LOGS
        // =====================================================

        // Tiket 1: SARPRAS (proses, via Telegram)
        $t1 = Ticket::create([
            'user_id' => $siswa1->id,
            'department_id' => $sarpras->id,
            'category_id' => $catAc->id,
            'kategori' => 'Kelistrikan & AC',
            'ruangan' => 'Lab PPLG 1',
            'lokasi' => $labPplg1->full_path,
            'masalah_asli' => 'Min tolong AC di Lab PPLG 1 bocor parah airnya netes ke meja komputer baris depan',
            'masalah_baku' => 'Unit AC di Lab PPLG 1 mengalami kebocoran air yang menetes ke meja komputer baris depan.',
            'prioritas' => 'Tinggi',
            'status' => 'proses',
            'petugas' => 'Pak Budi (Teknisi AC)',
            'assigned_to' => $adminSarpras->id,
            'rangkuman_ai' => 'Kebocoran AC di Lab PPLG 1 berisiko mengenai perangkat komputer, prioritas Tinggi.',
            'source_channel' => 'telegram',
            'is_confidential' => false,
            'sla_due_at' => now()->addHours(10),
            'created_at' => now()->subHours(3),
            'updated_at' => now()->subHours(1),
        ]);
        TicketSarprasDetail::create([
            'ticket_id' => $t1->id,
            'location_id' => $labPplg1->id,
            'school_asset_id' => $asetAc->id,
            'nama_aset' => $asetAc->name,
            'kode_aset' => $asetAc->asset_code,
            'tingkat_kerusakan' => 'sedang',
            'estimasi_biaya' => 250000,
        ]);
        TicketHistory::create([
            'ticket_id' => $t1->id,
            'action_by' => $siswa1->id,
            'action' => 'ticket_created',
            'notes' => 'Tiket dibuat otomatis melalui Telegram Bot AI Router.',
        ]);
        TicketHistory::create([
            'ticket_id' => $t1->id,
            'action_by' => $adminSarpras->id,
            'action' => 'status_changed',
            'notes' => 'Teknisi sedang membersihkan saluran pembuangan AC.',
        ]);
        MessageLog::create([
            'ticket_id' => $t1->id,
            'channel' => 'telegram',
            'direction' => 'inbound',
            'sender_identifier' => $siswa1->telegram_chat_id,
            'sender_name' => $siswa1->name,
            'message_body' => $t1->masalah_asli,
            'ai_provider' => 'gemini',
            'detected_department' => 'SARPRAS',
            'ai_response_json' => ['department' => 'SARPRAS', 'prioritas' => 'Tinggi', 'ruangan' => 'Lab PPLG 1'],
            'response_time_ms' => 640,
            'delivery_status' => 'processed',
        ]);

        // Tiket 2: SARPRAS (selesai + feedback + attachment)
        $t2 = Ticket::create([
            'user_id' => $guru1->id,
            'department_id' => $sarpras->id,
            'category_id' => $catIt->id,
            'kategori' => 'Jaringan & Perangkat IT',
            'ruangan' => 'Ruang 204',
            'lokasi' => $ruang204->full_path,
            'masalah_asli' => 'Proyektor di ruang 204 kabel HDMI nya lepas tidak muncul gambar saat KBM',
            'masalah_baku' => 'Proyektor di Ruang 204 tidak menampilkan gambar karena kabel HDMI bermasalah.',
            'prioritas' => 'Tinggi',
            'status' => 'pending',
            'petugas' => 'Tim IT Sarpras',
            'assigned_to' => $adminSarpras->id,
            'rangkuman_ai' => 'Gangguan proyektor Ruang 204 saat KBM berlangsung.',
            'source_channel' => 'whatsapp',
            'is_confidential' => false,
            'sla_due_at' => now()->subHours(4),
            'created_at' => now()->subDays(1),
            'updated_at' => now()->subHours(12),
        ]);
        TicketSarprasDetail::create([
            'ticket_id' => $t2->id,
            'location_id' => $ruang204->id,
            'school_asset_id' => $asetProyektor->id,
            'nama_aset' => $asetProyektor->name,
            'kode_aset' => $asetProyektor->asset_code,
            'tingkat_kerusakan' => 'ringan',
            'estimasi_biaya' => 120000,
        ]);
        // Update menjadi selesai agar SQLite Trigger trg_tickets_after_selesai ikut bekerja & tercatat!
        $t2->update(['status' => 'selesai']);
        TicketAttachment::create([
            'ticket_id' => $t2->id,
            'uploaded_by' => $adminSarpras->id,
            'stage' => 'after',
            'file_path' => 'attachments/sample-proyektor-fixed.jpg',
            'caption' => 'Kabel HDMI telah diganti dan tampilan proyektor normal kembali.',
        ]);
        TicketFeedback::create([
            'ticket_id' => $t2->id,
            'user_id' => $guru1->id,
            'rating' => 5,
            'comment' => 'Respon sangat cepat, belum 1 jam proyektor sudah bisa dipakai mengajar lagi.',
        ]);
        MessageLog::create([
            'ticket_id' => $t2->id,
            'channel' => 'whatsapp',
            'direction' => 'inbound',
            'sender_identifier' => $guru1->phone_number,
            'sender_name' => $guru1->name,
            'message_body' => $t2->masalah_asli,
            'ai_provider' => 'gemini',
            'detected_department' => 'SARPRAS',
            'ai_response_json' => ['department' => 'SARPRAS', 'prioritas' => 'Tinggi', 'ruangan' => 'Ruang 204'],
            'response_time_ms' => 710,
            'delivery_status' => 'processed',
        ]);

        // Tiket 3: KEAMANAN - Lost & Found (pending, unclaimed)
        $t3 = Ticket::create([
            'user_id' => $siswa2->id,
            'department_id' => $keamanan->id,
            'category_id' => $catHilang->id,
            'kategori' => 'Barang Hilang',
            'ruangan' => 'Lapangan Utama',
            'lokasi' => $lapangan->full_path,
            'masalah_asli' => 'Kak saya kehilangan tumbler Corkcicle warna biru dongker di sekitar lapangan utama habis olahraga',
            'masalah_baku' => 'Laporan kehilangan tumbler warna biru dongker di area Lapangan Utama seusai jam olahraga.',
            'prioritas' => 'Sedang',
            'status' => 'dibaca',
            'petugas' => 'Pak Dedi (Pos Satpam)',
            'assigned_to' => $adminKeamanan->id,
            'rangkuman_ai' => 'Laporan barang hilang berupa tumbler biru dongker di Lapangan Utama.',
            'source_channel' => 'telegram',
            'is_confidential' => false,
            'sla_due_at' => now()->addHours(20),
            'created_at' => now()->subHours(5),
            'updated_at' => now()->subHours(2),
        ]);
        TicketLostFoundDetail::create([
            'ticket_id' => $t3->id,
            'jenis_laporan' => 'hilang',
            'nama_barang' => 'Tumbler Biru Dongker',
            'ciri_barang' => 'Ada stiker logo PPLG di bagian bawah botol.',
            'lokasi_kejadian' => 'Lapangan Utama',
            'claim_status' => 'unclaimed',
        ]);
        MessageLog::create([
            'ticket_id' => $t3->id,
            'channel' => 'telegram',
            'direction' => 'inbound',
            'sender_identifier' => $siswa2->telegram_chat_id,
            'sender_name' => $siswa2->name,
            'message_body' => $t3->masalah_asli,
            'ai_provider' => 'hybrid_fallback',
            'detected_department' => 'KEAMANAN',
            'ai_response_json' => ['department' => 'KEAMANAN', 'jenis_laporan' => 'hilang', 'nama_barang' => 'Tumbler Biru Dongker'],
            'response_time_ms' => 18,
            'delivery_status' => 'processed',
        ]);

        // Tiket 4: KEAMANAN - Barang Temuan (selesai -> otomatis claimed via Trigger!)
        $t4 = Ticket::create([
            'user_id' => $siswa1->id,
            'department_id' => $keamanan->id,
            'category_id' => $catTemuan->id,
            'kategori' => 'Barang Temuan',
            'ruangan' => 'Lab PPLG 2',
            'lokasi' => $labPplg2->full_path,
            'masalah_asli' => 'Menemukan flashdisk Sandisk 32GB warna hitam merah tertinggal di PC 12 Lab PPLG 2',
            'masalah_baku' => 'Penemuan flashdisk SanDisk 32GB warna hitam-merah di PC 12 Lab PPLG 2.',
            'prioritas' => 'Rendah',
            'status' => 'proses',
            'petugas' => 'Pak Dedi (Pos Satpam)',
            'assigned_to' => $adminKeamanan->id,
            'rangkuman_ai' => 'Barang temuan flashdisk 32GB di Lab PPLG 2 telah diamankan.',
            'source_channel' => 'telegram',
            'is_confidential' => false,
            'sla_due_at' => now()->subHours(2),
            'created_at' => now()->subDays(2),
            'updated_at' => now()->subDays(1),
        ]);
        TicketLostFoundDetail::create([
            'ticket_id' => $t4->id,
            'jenis_laporan' => 'temuan',
            'nama_barang' => 'Flashdisk SanDisk 32GB',
            'ciri_barang' => 'Warna hitam merah dengan gantungan tali biru.',
            'lokasi_kejadian' => 'Lab PPLG 2 (PC 12)',
            'claim_status' => 'unclaimed',
            'claimed_by' => 'Fajar Nugroho (XI PPLG 1)',
        ]);
        // Trigger otomatis ubah claim_status = 'claimed' & isi resolved_at + ticket_histories!
        $t4->update(['status' => 'selesai']);
        TicketFeedback::create([
            'ticket_id' => $t4->id,
            'user_id' => $siswa1->id,
            'rating' => 5,
            'comment' => 'Barang sudah diambil pemiliknya dengan aman di pos satpam.',
        ]);

        // Tiket 5: KESISWAAN & BK (RAHASIA / is_confidential = true)
        $t5 = Ticket::create([
            'user_id' => $siswa2->id,
            'department_id' => $kesiswaan->id,
            'category_id' => $catBullying->id,
            'kategori' => 'Laporan Bullying',
            'ruangan' => 'Ruang BK',
            'lokasi' => $ruangBk->full_path,
            'masalah_asli' => 'Bu saya mau lapor rahasia, teman saya sering diejek dan dipalak di koridor lantai 2 saat istirahat',
            'masalah_baku' => 'Laporan rahasia dugaan perundungan verbal dan pemalakan terhadap siswa di koridor lantai 2 saat jam istirahat.',
            'prioritas' => 'Tinggi',
            'status' => 'proses',
            'petugas' => 'Bu Sari (Guru BK)',
            'assigned_to' => $adminKesiswaan->id,
            'rangkuman_ai' => 'Dugaan perundungan siswa di koridor lantai 2, ditandai rahasia dan butuh tindak lanjut cepat BK.',
            'source_channel' => 'telegram',
            'is_confidential' => true,
            'sla_due_at' => now()->addHours(2),
            'created_at' => now()->subHours(2),
            'updated_at' => now()->subMinutes(30),
        ]);
        TicketKesiswaanDetail::create([
            'ticket_id' => $t5->id,
            'jenis_kasus' => 'Perundungan / Bullying',
            'tingkat_kerahasiaan' => 'sangat_rahasia',
            'butuh_konseling' => true,
            'pelapor_anonim' => true,
            'catatan_bk' => 'Jadwal konseling privat dan pendampingan siswa dijadwalkan besok pukul 09.00 di Ruang BK.',
        ]);
        MessageLog::create([
            'ticket_id' => $t5->id,
            'channel' => 'telegram',
            'direction' => 'inbound',
            'sender_identifier' => $siswa2->telegram_chat_id,
            'sender_name' => 'Anonim (Terlindungi)',
            'message_body' => '[Pesan rahasia disensor di log publik]',
            'ai_provider' => 'gemini',
            'detected_department' => 'KESISWAAN',
            'ai_response_json' => ['department' => 'KESISWAAN', 'is_confidential' => true, 'prioritas' => 'Tinggi'],
            'response_time_ms' => 590,
            'delivery_status' => 'processed',
        ]);

        // Tiket 6: Contoh Oper / Disposisi Divisi (awalnya salah masuk SARPRAS, dioper Super Admin ke KEAMANAN)
        $t6 = Ticket::create([
            'user_id' => $guru1->id,
            'department_id' => $keamanan->id,
            'category_id' => $catTemuan->id,
            'kategori' => 'Barang Temuan',
            'ruangan' => 'Ruang Guru',
            'lokasi' => $ruangGuru->full_path,
            'masalah_asli' => 'Ada kunci motor Honda tertinggal di meja piket Ruang Guru sejak pagi',
            'masalah_baku' => 'Penemuan kunci sepeda motor Honda yang tertinggal di meja piket Ruang Guru.',
            'prioritas' => 'Sedang',
            'status' => 'pending',
            'petugas' => 'Pak Dedi (Pos Satpam)',
            'assigned_to' => $adminKeamanan->id,
            'rangkuman_ai' => 'Kunci motor tertinggal di Ruang Guru, didisposisikan ke divisi Keamanan.',
            'source_channel' => 'web',
            'is_confidential' => false,
            'sla_due_at' => now()->addHours(11),
            'created_at' => now()->subHours(1),
            'updated_at' => now()->subMinutes(15),
        ]);
        TicketLostFoundDetail::create([
            'ticket_id' => $t6->id,
            'jenis_laporan' => 'temuan',
            'nama_barang' => 'Kunci Motor Honda',
            'ciri_barang' => 'Gantungan kulit warna cokelat.',
            'lokasi_kejadian' => 'Meja Piket Ruang Guru',
            'claim_status' => 'unclaimed',
        ]);
        TicketTransfer::create([
            'ticket_id' => $t6->id,
            'from_department_id' => $sarpras->id,
            'to_department_id' => $keamanan->id,
            'transferred_by' => $superAdmin->id,
            'reason' => 'Laporan merupakan barang temuan (Lost & Found), bukan kerusakan fasilitas Sarpras.',
        ]);
        TicketHistory::create([
            'ticket_id' => $t6->id,
            'action_by' => $superAdmin->id,
            'action' => 'department_transferred',
            'notes' => 'Tiket dioper dari SARPRAS ke KEAMANAN oleh Super Admin.',
        ]);
    }
}
