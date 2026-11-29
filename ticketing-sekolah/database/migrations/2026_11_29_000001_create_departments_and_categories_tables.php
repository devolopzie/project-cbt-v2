<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique(); // SARPRAS, KEAMANAN, KESISWAAN
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->string('whatsapp_group_id', 100)->nullable();
            $table->string('telegram_chat_id', 100)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained('departments')->cascadeOnDelete();
            $table->string('name', 100);
            $table->enum('default_priority', ['Rendah', 'Sedang', 'Tinggi'])->default('Sedang');
            $table->unsignedInteger('sla_hours')->default(24);
            $table->boolean('is_confidential_default')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
        Schema::dropIfExists('departments');
    }
};
