<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WargaController extends Controller
{
    public function index()
    {
        $wargas = Warga::orderByDesc('created_at')->get();

        // Hitung jumlah tiket asli dari database per warga (tanpa angka hardcoded / rand)
        $ticketCountsByUser = Ticket::select('user_id', DB::raw('COUNT(*) as total'))
            ->groupBy('user_id')
            ->pluck('total', 'user_id');

        $users = User::select('id', 'nomor_induk', 'phone_number', 'telegram_chat_id')->get();
        $ticketCountByWarga = [];

        foreach ($wargas as $warga) {
            $matchedUserIds = $users->filter(function ($u) use ($warga) {
                return ($u->nomor_induk && $u->nomor_induk === $warga->nomor_induk)
                    || ($warga->phone_number && $u->phone_number === $warga->phone_number)
                    || ($warga->telegram_chat_id && $u->telegram_chat_id === $warga->telegram_chat_id);
            })->pluck('id');

            $ticketCountByWarga[$warga->id] = $matchedUserIds->sum(fn ($uid) => (int) ($ticketCountsByUser[$uid] ?? 0));
        }

        $totalWarga = $wargas->count();
        $totalInteraksi = Ticket::count();
        $rataRataLaporan = $totalWarga > 0 ? round($totalInteraksi / $totalWarga, 1) : 0;

        return view('admin.warga.index', compact(
            'wargas',
            'ticketCountByWarga',
            'totalWarga',
            'totalInteraksi',
            'rataRataLaporan'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_induk' => 'required|string|max:50|unique:wargas',
            'nama_lengkap' => 'required|string|max:255',
            'posisi' => 'required|in:Siswa,Guru,Staf',
            'phone_number' => 'nullable|string|max:30',
            'telegram_chat_id' => 'nullable|string|max:64',
        ]);

        Warga::create($validated);

        return redirect()->back()->with('success', 'Data Warga berhasil ditambahkan.');
    }

    public function update(Request $request, Warga $warga)
    {
        $validated = $request->validate([
            'nomor_induk' => 'required|string|max:50|unique:wargas,nomor_induk,' . $warga->id,
            'nama_lengkap' => 'required|string|max:255',
            'posisi' => 'required|in:Siswa,Guru,Staf',
            'phone_number' => 'nullable|string|max:30',
            'telegram_chat_id' => 'nullable|string|max:64',
        ]);

        $warga->update($validated);

        return redirect()->back()->with('success', 'Data Warga berhasil diperbarui.');
    }

    public function destroy(Warga $warga)
    {
        $warga->delete();

        return redirect()->back()->with('success', 'Data Warga berhasil dihapus (Soft Delete).');
    }
}
