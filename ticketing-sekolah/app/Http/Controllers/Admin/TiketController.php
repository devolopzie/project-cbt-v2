<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Department;
use App\Models\Ticket;
use App\Models\TicketAttachment;
use App\Models\TicketHistory;
use App\Models\TicketKesiswaanDetail;
use App\Models\TicketLostFoundDetail;
use App\Models\TicketSarprasDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TiketController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $departmentFilter = $user->isSuperAdmin() ? $request->input('department_id') : null;
        $statusFilter = $request->input('status');

        $tickets = Ticket::forAdmin($user)
            ->with([
                'user',
                'department',
                'category',
                'sarprasDetail.location.parent',
                'lostFoundDetail',
                'kesiswaanDetail',
                'attachments',
            ])
            ->when($departmentFilter, fn ($q) => $q->where('department_id', $departmentFilter))
            ->when($statusFilter, fn ($q) => $q->where('status', $statusFilter))
            ->orderByDesc('created_at')
            ->get();

        $departments = Department::where('is_active', true)->orderBy('id')->get();
        $categories = Category::orderBy('department_id')->orderBy('id')->get();

        return view('admin.tiket.index', compact('tickets', 'departments', 'categories', 'departmentFilter', 'statusFilter'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'department_id' => $user->isSuperAdmin() ? 'required|exists:departments,id' : 'nullable|exists:departments,id',
            'category_id' => 'nullable|exists:categories,id',
            'ruangan' => 'required|string|max:120',
            'prioritas' => 'required|in:Rendah,Sedang,Tinggi',
            'masalah_asli' => 'required|string|max:2000',
            'petugas' => 'nullable|string|max:100',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $departmentId = $user->isSuperAdmin()
            ? (int) $validated['department_id']
            : (int) ($user->department_id ?: $validated['department_id']);

        $department = Department::findOrFail($departmentId);
        $category = !empty($validated['category_id'])
            ? Category::where('id', $validated['category_id'])->where('department_id', $department->id)->first()
            : Category::where('department_id', $department->id)->first();

        $fotoPath = $request->hasFile('foto') ? $request->file('foto')->store('tickets/manual', 'public') : null;

        $ticket = DB::transaction(function () use ($user, $department, $category, $validated, $fotoPath, $request) {
            $isConfidential = $department->code === 'KESISWAAN'
                || ($category?->is_confidential_default ?? false)
                || $request->boolean('is_confidential');

            $ticket = Ticket::create([
                'user_id' => $user->id,
                'department_id' => $department->id,
                'category_id' => $category?->id,
                'kategori' => $category?->name ?? 'Laporan Manual',
                'ruangan' => trim($validated['ruangan']),
                'lokasi' => trim($validated['ruangan']),
                'masalah_asli' => trim($validated['masalah_asli']),
                'masalah_baku' => trim($validated['masalah_asli']),
                'prioritas' => $validated['prioritas'],
                'foto' => $fotoPath,
                'status' => 'pending',
                'petugas' => trim((string) ($validated['petugas'] ?? '')) ?: null,
                'rangkuman_ai' => 'Laporan manual diinput oleh ' . $user->name . ' (' . $department->name . ').',
                'source_channel' => 'web',
                'is_confidential' => $isConfidential,
                'sla_due_at' => now()->addHours($category?->sla_hours ?? 24),
            ]);

            $this->ensureDivisionDetail($ticket, $department->code);

            if ($fotoPath) {
                TicketAttachment::create([
                    'ticket_id' => $ticket->id,
                    'uploaded_by' => $user->id,
                    'stage' => 'before',
                    'file_path' => $fotoPath,
                    'caption' => 'Lampiran foto laporan manual oleh ' . $user->name,
                ]);
            }

            TicketHistory::create([
                'ticket_id' => $ticket->id,
                'action_by' => $user->id,
                'action' => 'ticket_created_manual',
                'notes' => "Tiket dibuat manual oleh {$user->name} pada divisi {$department->name}.",
            ]);

            return $ticket;
        });

        return redirect()->back()->with('success', "Tiket {$ticket->kode_tiket} berhasil ditambahkan.");
    }

    public function update(Request $request, Ticket $tiket)
    {
        $user = Auth::user();
        if (!$user->isSuperAdmin() && (int) $tiket->department_id !== (int) $user->department_id) {
            abort(403, 'Anda tidak memiliki akses mengubah tiket divisi lain.');
        }

        $validated = $request->validate([
            'department_id' => $user->isSuperAdmin() ? 'required|exists:departments,id' : 'nullable|exists:departments,id',
            'category_id' => 'nullable|exists:categories,id',
            'ruangan' => 'required|string|max:120',
            'prioritas' => 'required|in:Rendah,Sedang,Tinggi',
            'status' => 'required|in:pending,dibaca,proses,selesai',
            'masalah_asli' => 'required|string|max:2000',
            'petugas' => 'nullable|string|max:100',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $departmentId = $user->isSuperAdmin()
            ? (int) $validated['department_id']
            : (int) $tiket->department_id;

        $department = Department::findOrFail($departmentId);
        $category = !empty($validated['category_id'])
            ? Category::where('id', $validated['category_id'])->where('department_id', $department->id)->first()
            : Category::where('department_id', $department->id)->first();

        $fotoPath = $request->hasFile('foto') ? $request->file('foto')->store('tickets/manual', 'public') : null;

        DB::transaction(function () use ($tiket, $user, $department, $category, $validated, $fotoPath) {
            $tiket->department_id = $department->id;
            $tiket->category_id = $category?->id;
            $tiket->kategori = $category?->name ?? $tiket->kategori;
            $tiket->ruangan = trim($validated['ruangan']);
            $tiket->lokasi = trim($validated['ruangan']);
            $tiket->prioritas = $validated['prioritas'];
            $tiket->status = $validated['status'];
            $tiket->masalah_asli = trim($validated['masalah_asli']);
            $tiket->masalah_baku = trim($validated['masalah_asli']);
            $tiket->petugas = trim((string) ($validated['petugas'] ?? '')) ?: null;

            if ($department->code === 'KESISWAAN') {
                $tiket->is_confidential = true;
            }
            if ($validated['status'] === 'selesai' && !$tiket->resolved_at) {
                $tiket->resolved_at = now();
            }
            if ($fotoPath) {
                $tiket->foto = $fotoPath;
                TicketAttachment::create([
                    'ticket_id' => $tiket->id,
                    'uploaded_by' => $user->id,
                    'stage' => $validated['status'] === 'selesai' ? 'after' : 'progress',
                    'file_path' => $fotoPath,
                    'caption' => 'Pembaruan foto tiket oleh ' . $user->name,
                ]);
            }

            $tiket->save();
            $this->ensureDivisionDetail($tiket, $department->code);

            TicketHistory::create([
                'ticket_id' => $tiket->id,
                'action_by' => $user->id,
                'action' => 'ticket_updated_manual',
                'notes' => "Tiket diperbarui oleh {$user->name} (Status: " . strtoupper($tiket->status) . ').',
            ]);
        });

        return redirect()->back()->with('success', "Tiket {$tiket->kode_tiket} berhasil diperbarui.");
    }

    public function destroy(Ticket $tiket)
    {
        $user = Auth::user();
        if (!$user->isSuperAdmin() && (int) $tiket->department_id !== (int) $user->department_id) {
            abort(403, 'Anda tidak memiliki akses menghapus tiket divisi lain.');
        }

        $kode = $tiket->kode_tiket;
        if ($tiket->foto && Storage::disk('public')->exists($tiket->foto)) {
            Storage::disk('public')->delete($tiket->foto);
        }
        $tiket->delete();

        return redirect()->back()->with('success', "Tiket {$kode} berhasil dihapus.");
    }

    protected function ensureDivisionDetail(Ticket $ticket, string $deptCode): void
    {
        $isLostItem = $deptCode === 'KEAMANAN' || str_contains(strtolower($ticket->kategori ?? ''), 'hilang');

        if ($isLostItem && !$ticket->lostFoundDetail) {
            TicketLostFoundDetail::create([
                'ticket_id' => $ticket->id,
                'jenis_laporan' => str_contains(strtolower($ticket->kategori ?? ''), 'temu') ? 'temuan' : 'hilang',
                'nama_barang' => $ticket->kategori ?: 'Barang Hilang',
                'ciri_barang' => $ticket->masalah_asli,
                'lokasi_kejadian' => $ticket->lokasi ?? $ticket->ruangan,
                'claim_status' => $ticket->status === 'selesai' ? 'claimed' : 'unclaimed',
            ]);
        } elseif ($deptCode === 'SARPRAS' && !$isLostItem && !$ticket->sarprasDetail) {
            TicketSarprasDetail::create([
                'ticket_id' => $ticket->id,
                'nama_aset' => $ticket->kategori ?: 'Fasilitas Sekolah',
                'tingkat_kerusakan' => $ticket->prioritas === 'Tinggi' ? 'berat' : 'sedang',
            ]);
        } elseif ($deptCode === 'KESISWAAN' && !$ticket->kesiswaanDetail) {
            TicketKesiswaanDetail::create([
                'ticket_id' => $ticket->id,
                'jenis_kasus' => $ticket->kategori ?: 'Konseling & Aduan',
                'tingkat_kerahasiaan' => $ticket->prioritas === 'Tinggi' ? 'sangat_rahasia' : 'rahasia',
                'butuh_konseling' => true,
                'pelapor_anonim' => true,
            ]);
        }
    }
}
