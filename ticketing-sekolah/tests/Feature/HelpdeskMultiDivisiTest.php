<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\MessageLog;
use App\Models\Ticket;
use App\Models\TicketHistory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class HelpdeskMultiDivisiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Config::set('services.gemini.api_key', '');
        Config::set('services.telegram.bot_token', '');
        Config::set('services.fonnte.token', '');
        Config::set('services.telegram.webhook_secret', 'test-tg-secret');
        Config::set('services.fonnte.webhook_secret', 'test-wa-secret');
    }

    public function test_webhook_rejects_invalid_secret_and_accepts_valid_telegram_and_fonnte(): void
    {
        // Tanpa secret ditolak 401
        $this->postJson('/api/webhook/telegram', ['message' => ['text' => 'AC rusak']])
            ->assertStatus(401);

        $this->postJson('/api/webhook/fonnte', ['sender' => '62812345', 'message' => 'AC rusak'])
            ->assertStatus(401);

        // Telegram valid -> SARPRAS
        $resTg = $this->withHeaders(['X-Telegram-Bot-Api-Secret-Token' => 'test-tg-secret'])
            ->postJson('/api/webhook/telegram', [
                'message' => [
                    'chat' => ['id' => 999001, 'type' => 'private'],
                    'from' => ['first_name' => 'Dimas', 'last_name' => 'RPL'],
                    'text' => 'AC di Lab PPLG 1 bocor parah',
                ],
            ]);

        $resTg->assertOk()
            ->assertJsonPath('result.department', 'SARPRAS')
            ->assertJsonPath('result.type', 'ticket_created');

        // Fonnte valid -> KESISWAAN (rahasia + sensor message_logs)
        $resWa = $this->withHeaders(['X-Webhook-Secret' => 'test-wa-secret'])
            ->postJson('/api/webhook/fonnte', [
                'sender' => '6281999111222',
                'name' => 'Siswa Uji',
                'message' => 'Bu saya mau lapor bullying dan pemalakan rahasia di kelas',
            ]);

        $resWa->assertStatus(201)
            ->assertJsonPath('result.department', 'KESISWAAN');

        // Sapaan / basa-basi (halo, makasih) tidak boleh langsung membuat tiket
        $countBefore = Ticket::count();
        $resHalo = $this->withHeaders(['X-Telegram-Bot-Api-Secret-Token' => 'test-tg-secret'])
            ->postJson('/api/webhook/telegram', [
                'message' => [
                    'chat' => ['id' => 999002, 'type' => 'private'],
                    'from' => ['first_name' => 'Hannan'],
                    'text' => 'halo',
                ],
            ]);
        $resHalo->assertOk()->assertJsonPath('result.type', 'conversation');
        $this->assertEquals($countBefore, Ticket::count());

        $ticketId = $resWa->json('result.ticket.id');
        $ticket = Ticket::find($ticketId);
        $this->assertTrue($ticket->is_confidential);

        $log = MessageLog::where('ticket_id', $ticketId)->where('direction', 'inbound')->first();
        $this->assertStringContainsString('disensor', $log->message_body);
    }

    public function test_sqlite_trigger_sets_resolved_claimed_and_history_on_complete(): void
    {
        // Tiket #3 dari seeder adalah KEAMANAN (unclaimed, dibaca)
        $ticket = Ticket::with('lostFoundDetail')->findOrFail(3);
        $this->assertEquals('unclaimed', $ticket->lostFoundDetail->claim_status);

        $ticket->update(['status' => 'selesai']);
        $ticket->refresh()->load('lostFoundDetail');

        $this->assertNotNull($ticket->resolved_at);
        $this->assertEquals('claimed', $ticket->lostFoundDetail->claim_status);
        $this->assertDatabaseHas('ticket_histories', [
            'ticket_id' => $ticket->id,
            'action' => 'status_resolved_trigger',
        ]);
    }

    public function test_public_register_cannot_create_admin_and_rbac_enforces_department_scope(): void
    {
        // Registrasi publik harus membuat role siswa, bukan admin
        $this->post('/register', [
            'name' => 'Warga Baru',
            'email' => 'wargabaru@wikrama.sch.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/');

        $newUser = User::where('email', 'wargabaru@wikrama.sch.id')->firstOrFail();
        $this->assertEquals('siswa', $newUser->role);
        $this->assertFalse($newUser->isAdmin());

        // RBAC scope
        $super = User::where('email', 'superadmin@wikrama.sch.id')->firstOrFail();
        $sarpras = User::where('email', 'sarpras@wikrama.sch.id')->firstOrFail();
        $keamananDept = Department::where('code', 'KEAMANAN')->firstOrFail();

        $this->assertEquals(6, Ticket::forAdmin($super)->count());
        $this->assertEquals(3, Ticket::forAdmin($sarpras)->count());

        // Admin divisi ditolak saat mencoba oper divisi (403)
        $this->actingAs($sarpras)
            ->post('/dashboard/tickets/1/transfer', [
                'to_department_id' => $keamananDept->id,
                'reason' => 'Coba ilegal',
            ])
            ->assertStatus(403);

        // Super Admin diizinkan oper divisi
        $this->actingAs($super)
            ->post('/dashboard/tickets/1/transfer', [
                'to_department_id' => $keamananDept->id,
                'reason' => 'Disposisi ke Keamanan',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('ticket_transfers', [
            'ticket_id' => 1,
            'to_department_id' => $keamananDept->id,
        ]);
    }

    public function test_public_portal_hides_and_censors_confidential_tickets_and_accepts_feedback(): void
    {
        // Beranda tidak menampilkan tiket rahasia #5
        $this->get('/')
            ->assertOk()
            ->assertDontSee('#TK-00005')
            ->assertDontSee('dipalak');

        // Lacak tiket rahasia #5 disensor & menampilkan kolom petugas
        $this->get('/lacak-tiket?ticket_id=5')
            ->assertOk()
            ->assertSee('Konten Dilindungi Privasi')
            ->assertDontSee('dipalak')
            ->assertSee('Bu Sari (Guru BK)');

        // Feedback pada tiket selesai #2
        $this->post('/lacak-tiket/2/feedback', [
            'rating' => 5,
            'comment' => 'Penanganan sangat cepat dan memuaskan.',
        ])->assertRedirect();

        $this->assertDatabaseHas('ticket_feedbacks', [
            'ticket_id' => 2,
            'rating' => 5,
        ]);
    }

    public function test_admin_dashboard_sqlite_charts_and_dompdf_export(): void
    {
        $super = User::where('email', 'superadmin@wikrama.sch.id')->firstOrFail();

        $this->actingAs($super)->get('/dashboard')->assertOk();
        $this->actingAs($super)->get('/dashboard?filter=year')->assertOk();
        $this->actingAs($super)->get('/dashboard?custom_date=' . date('Y-m-d'))->assertOk();
        $this->actingAs($super)->get('/statistik')->assertOk();
        $this->actingAs($super)->get('/warga')->assertOk();
        $this->actingAs($super)->get('/tiket')->assertOk();
        $this->actingAs($super)->get('/log-pesan')
            ->assertOk()
            ->assertDontSee('Bot Helpdesk AI');

        $pdfResponse = $this->actingAs($super)->get('/dashboard/export/pdf');
        $pdfResponse->assertOk();
        $this->assertStringStartsWith('%PDF-', $pdfResponse->getContent());
    }

    public function test_manual_ticket_crud_works_across_all_divisions_with_rbac(): void
    {
        $super = User::where('email', 'superadmin@wikrama.sch.id')->firstOrFail();
        $sarpras = User::where('email', 'sarpras@wikrama.sch.id')->firstOrFail();

        $sarprasDept = Department::where('code', 'SARPRAS')->firstOrFail();
        $keamananDept = Department::where('code', 'KEAMANAN')->firstOrFail();
        $kesiswaanDept = Department::where('code', 'KESISWAAN')->firstOrFail();

        // 1. Admin Sarpras membuat, mengubah, dan menghapus tiket di divisinya sendiri
        $this->actingAs($sarpras)->post('/tiket', [
            'ruangan' => 'Lab RPL 2',
            'prioritas' => 'Tinggi',
            'masalah_asli' => 'Proyektor mati mendadak saat KBM',
            'petugas' => 'Pak Budi',
        ])->assertRedirect();

        $sarprasTicket = Ticket::where('masalah_asli', 'Proyektor mati mendadak saat KBM')->firstOrFail();
        $this->assertEquals($sarprasDept->id, $sarprasTicket->department_id);
        $this->assertNotNull($sarprasTicket->sarprasDetail);

        $this->actingAs($sarpras)->put('/tiket/' . $sarprasTicket->id, [
            'ruangan' => 'Lab RPL 2',
            'prioritas' => 'Sedang',
            'status' => 'proses',
            'masalah_asli' => 'Kabel HDMI proyektor sedang diganti',
            'petugas' => 'Pak Budi',
        ])->assertRedirect();
        $this->assertEquals('proses', $sarprasTicket->fresh()->status);

        // 2. Super Admin membuat tiket manual untuk KEAMANAN dan KESISWAAN
        $this->actingAs($super)->post('/tiket', [
            'department_id' => $keamananDept->id,
            'ruangan' => 'Parkiran Motor',
            'prioritas' => 'Sedang',
            'masalah_asli' => 'Helm hitam tertinggal di pos satpam',
        ])->assertRedirect();
        $keamananTicket = Ticket::where('masalah_asli', 'Helm hitam tertinggal di pos satpam')->firstOrFail();
        $this->assertNotNull($keamananTicket->lostFoundDetail);

        $this->actingAs($super)->post('/tiket', [
            'department_id' => $kesiswaanDept->id,
            'ruangan' => 'Ruang BK',
            'prioritas' => 'Tinggi',
            'masalah_asli' => 'Permintaan konseling siswa kelas XI',
        ])->assertRedirect();
        $bkTicket = Ticket::where('masalah_asli', 'Permintaan konseling siswa kelas XI')->firstOrFail();
        $this->assertTrue($bkTicket->is_confidential);
        $this->assertNotNull($bkTicket->kesiswaanDetail);

        // 3. RBAC: Admin Sarpras ditolak (403) jika mencoba edit/hapus tiket Keamanan
        $this->actingAs($sarpras)->delete('/tiket/' . $keamananTicket->id)->assertStatus(403);

        // 4. Hapus tiket oleh pemilik akses yang sah
        $this->actingAs($sarpras)->delete('/tiket/' . $sarprasTicket->id)->assertRedirect();
        $this->assertDatabaseMissing('tickets', ['id' => $sarprasTicket->id]);

        $this->actingAs($super)->delete('/tiket/' . $keamananTicket->id)->assertRedirect();
        $this->actingAs($super)->delete('/tiket/' . $bkTicket->id)->assertRedirect();
    }

    public function test_barang_hilang_routes_to_sarpras_and_renders_dedicated_page(): void
    {
        // 1. Chatbot / Webhook laporan kehilangan masuk ke SARPRAS + kategori Barang Hilang
        $resLost = $this->withHeaders(['X-Telegram-Bot-Api-Secret-Token' => 'test-tg-secret'])
            ->postJson('/api/webhook/telegram', [
                'message' => [
                    'chat' => ['id' => 999888, 'type' => 'private'],
                    'from' => ['first_name' => 'Rafi'],
                    'text' => 'Saya kehilangan dompet coklat di kantin sekolah',
                ],
            ]);

        $resLost->assertOk()
            ->assertJsonPath('result.department', 'SARPRAS')
            ->assertJsonPath('result.type', 'ticket_created');

        $ticketId = $resLost->json('result.ticket.id');
        $ticket = Ticket::with('lostFoundDetail')->findOrFail($ticketId);
        $this->assertEquals('Barang Hilang', $ticket->kategori);
        $this->assertEquals('hilang', $ticket->lostFoundDetail?->jenis_laporan);

        // 2. Halaman publik /barang-hilang dapat diakses tanpa login & hanya menampilkan barang hilang Sarpras
        $this->get('/barang-hilang')
            ->assertOk()
            ->assertSee($ticket->kode_tiket)
            ->assertSee('Tumbler Biru Dongker')
            ->assertDontSee('Flashdisk SanDisk 32GB')
            ->assertDontSee('dipalak');
    }
}
