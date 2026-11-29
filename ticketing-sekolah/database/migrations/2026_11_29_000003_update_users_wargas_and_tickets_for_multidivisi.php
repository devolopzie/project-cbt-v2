<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('department_id')->nullable()->after('role')->constrained('departments')->nullOnDelete();
            $table->string('telegram_chat_id', 64)->nullable()->unique()->after('phone_number');
        });

        Schema::table('wargas', function (Blueprint $table) {
            $table->string('phone_number', 30)->nullable()->after('posisi');
            $table->string('telegram_chat_id', 64)->nullable()->after('phone_number');
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->foreignId('department_id')->nullable()->after('user_id')->constrained('departments')->nullOnDelete();
            $table->foreignId('category_id')->nullable()->after('department_id')->constrained('categories')->nullOnDelete();
            $table->enum('source_channel', ['whatsapp', 'telegram', 'web'])->default('telegram')->after('group_id');
            $table->boolean('is_confidential')->default(false)->after('source_channel');
            $table->timestamp('sla_due_at')->nullable()->after('assigned_to');
            $table->timestamp('resolved_at')->nullable()->after('sla_due_at');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropConstrainedForeignId('department_id');
            $table->dropConstrainedForeignId('category_id');
            $table->dropColumn(['source_channel', 'is_confidential', 'sla_due_at', 'resolved_at']);
        });

        Schema::table('wargas', function (Blueprint $table) {
            $table->dropColumn(['phone_number', 'telegram_chat_id']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('department_id');
            $table->dropColumn('telegram_chat_id');
        });
    }
};
