<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('message_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->nullable()->constrained('tickets')->nullOnDelete();
            $table->enum('channel', ['telegram', 'whatsapp', 'web'])->default('telegram');
            $table->enum('direction', ['inbound', 'outbound'])->default('inbound');
            $table->string('sender_identifier', 100)->nullable();
            $table->string('sender_name', 150)->nullable();
            $table->text('message_body');
            $table->enum('ai_provider', ['gemini', 'hybrid_fallback', 'none'])->default('none');
            $table->string('detected_department', 30)->nullable();
            $table->json('ai_response_json')->nullable();
            $table->unsignedInteger('response_time_ms')->nullable();
            $table->enum('delivery_status', ['received', 'processed', 'sent', 'failed'])->default('received');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('message_logs');
    }
};
