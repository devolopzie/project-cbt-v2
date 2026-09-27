<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Warga;
use Illuminate\Http\Request;

class WargaController extends Controller
{
    public function index()
    {
        $wargas = Warga::orderBy('created_at', 'desc')->get();
        return view('admin.warga.index', compact('wargas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_induk' => 'required|string|max:255|unique:wargas',
            'nama_lengkap' => 'required|string|max:255',
            'posisi' => 'required|in:Siswa,Guru,Staf',
        ]);

        Warga::create($validated);

        return redirect()->back()->with('success', 'Data Warga berhasil ditambahkan.');
    }

    public function update(Request $request, Warga $warga)
    {
        $validated = $request->validate([
            'nomor_induk' => 'required|string|max:255|unique:wargas,nomor_induk,' . $warga->id,
            'nama_lengkap' => 'required|string|max:255',
            'posisi' => 'required|in:Siswa,Guru,Staf',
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


