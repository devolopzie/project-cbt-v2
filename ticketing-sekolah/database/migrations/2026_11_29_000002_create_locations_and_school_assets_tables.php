<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('locations')->nullOnDelete();
            $table->string('code', 30)->nullable()->unique();
            $table->string('name', 100);
            $table->enum('type', ['gedung', 'lantai', 'ruangan']);
            $table->timestamps();
        });

        Schema::create('school_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('location_id')->nullable()->constrained('locations')->nullOnDelete();
            $table->string('asset_code', 50)->unique();
            $table->string('name', 150);
            $table->string('category', 80)->nullable();
            $table->enum('condition', ['baik', 'rusak_ringan', 'rusak_berat', 'perbaikan'])->default('baik');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_assets');
        Schema::dropIfExists('locations');
    }
};
