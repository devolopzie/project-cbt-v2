<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            DB::unprepared("DROP TRIGGER IF EXISTS trg_tickets_after_selesai;");
            DB::unprepared("
                CREATE TRIGGER trg_tickets_after_selesai
                AFTER UPDATE OF status ON tickets
                WHEN NEW.status = 'selesai' AND OLD.status <> 'selesai'
                BEGIN
                    UPDATE tickets
                    SET resolved_at = COALESCE(resolved_at, CURRENT_TIMESTAMP)
                    WHERE id = NEW.id;

                    UPDATE ticket_lost_found_details
                    SET claim_status = 'claimed',
                        claimed_at = COALESCE(claimed_at, CURRENT_TIMESTAMP),
                        updated_at = CURRENT_TIMESTAMP
                    WHERE ticket_id = NEW.id AND claim_status <> 'claimed';

                    INSERT INTO ticket_histories (ticket_id, action_by, action, notes, created_at, updated_at)
                    VALUES (
                        NEW.id,
                        COALESCE(NEW.assigned_to, NEW.user_id),
                        'status_resolved_trigger',
                        'Status tiket otomatis ditandai selesai oleh Database Trigger.',
                        CURRENT_TIMESTAMP,
                        CURRENT_TIMESTAMP
                    );
                END;
            ");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            DB::unprepared("DROP TRIGGER IF EXISTS trg_tickets_after_selesai;");
        }
    }
};
