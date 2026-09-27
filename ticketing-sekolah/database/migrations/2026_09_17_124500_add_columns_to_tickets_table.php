<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tambahkan kolom-kolom baru
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('ruangan')->after('kategori');
            $table->text('rangkuman_ai')->nullable()->after('status');
            $table->string('group_id')->nullable()->after('rangkuman_ai');
        });

        // 2. Ubah kolom status menjadi tipe data STRING/VARCHAR sementara 
        //    agar kita bisa mengubah datanya tanpa terkena aturan ENUM lama
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('status')->change();
        });

        // 3. Konversi data lama ke value yang baru
        DB::table('tickets')->where('status', 'Open')->update(['status' => 'pending']);
        DB::table('tickets')->where('status', 'In_Progress')->update(['status' => 'proses']);
        DB::table('tickets')->where('status', 'Resolved')->update(['status' => 'selesai']);

        // 4. Ubah kolom status menjadi ENUM yang baru
        Schema::table('tickets', function (Blueprint $table) {
            $table->enum('status', ['pending', 'dibaca', 'proses', 'selesai'])
                  ->default('pending')
                  ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Saat rollback, ubah kembali ke STRING sementara
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('status')->change();
        });

        // Konversi balik data
        DB::table('tickets')->where('status', 'pending')->update(['status' => 'Open']);
        DB::table('tickets')->where('status', 'dibaca')->update(['status' => 'Open']); // fallback
        DB::table('tickets')->where('status', 'proses')->update(['status' => 'In_Progress']);
        DB::table('tickets')->where('status', 'selesai')->update(['status' => 'Resolved']);

        // Ubah kembali kolom status menjadi ENUM lama dan hapus kolom baru
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn(['ruangan', 'rangkuman_ai', 'group_id']);
            
            $table->enum('status', ['Open', 'In_Progress', 'Resolved'])
                  ->default('Open')
                  ->change();
        });
    }
};
