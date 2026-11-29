<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_sarpras_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->unique()->constrained('tickets')->cascadeOnDelete();
            $table->foreignId('location_id')->nullable()->constrained('locations')->nullOnDelete();
            $table->foreignId('school_asset_id')->nullable()->constrained('school_assets')->nullOnDelete();
            $table->string('nama_aset', 150)->nullable();
            $table->string('kode_aset', 50)->nullable();
            $table->enum('tingkat_kerusakan', ['ringan', 'sedang', 'berat'])->default('sedang');
            $table->unsignedInteger('estimasi_biaya')->nullable();
            $table->timestamps();
        });

        Schema::create('ticket_lost_found_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->unique()->constrained('tickets')->cascadeOnDelete();
            $table->enum('jenis_laporan', ['hilang', 'temuan'])->default('hilang');
            $table->string('nama_barang', 150);
            $table->text('ciri_barang')->nullable();
            $table->string('lokasi_kejadian', 150)->nullable();
            $table->enum('claim_status', ['unclaimed', 'claimed'])->default('unclaimed');
            $table->string('claimed_by', 150)->nullable();
            $table->timestamp('claimed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('ticket_kesiswaan_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->unique()->constrained('tickets')->cascadeOnDelete();
            $table->string('jenis_kasus', 100)->default('Konseling');
            $table->enum('tingkat_kerahasiaan', ['rahasia', 'sangat_rahasia'])->default('rahasia');
            $table->boolean('butuh_konseling')->default(false);
            $table->boolean('pelapor_anonim')->default(true);
            $table->text('catatan_bk')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_kesiswaan_details');
        Schema::dropIfExists('ticket_lost_found_details');
        Schema::dropIfExists('ticket_sarpras_details');
    }
};
