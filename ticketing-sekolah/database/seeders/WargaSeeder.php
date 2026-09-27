<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class WargaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $wargas = [
            ['nomor_induk' => '198001012005011001', 'nama_lengkap' => 'Budi Santoso, S.Pd', 'posisi' => 'Guru'],
            ['nomor_induk' => '198502152010012003', 'nama_lengkap' => 'Siti Aminah, M.Kom', 'posisi' => 'Guru'],
            ['nomor_induk' => '2023001', 'nama_lengkap' => 'Ahmad Fais', 'posisi' => 'Siswa'],
            ['nomor_induk' => '2023002', 'nama_lengkap' => 'Dewi Lestari', 'posisi' => 'Siswa'],
            ['nomor_induk' => 'PEG-001', 'nama_lengkap' => 'Rahmat Hidayat', 'posisi' => 'Staf'],
        ];

        foreach ($wargas as $w) {
            \App\Models\Warga::create($w);
        }
    }
}
