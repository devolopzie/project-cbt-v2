<!-- Modal Tambah Tiket Manual -->
<div id="modalTambahTiket" class="fixed inset-0 z-50 hidden bg-zinc-950/40 backdrop-blur-[2px] flex items-center justify-center p-4">
    <div class="bg-white border border-zinc-200 rounded-2xl max-w-lg w-full p-6 shadow-xl max-h-[90vh] overflow-y-auto custom-scroll">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-base text-zinc-950">Buat Laporan Tiket Manual</h3>
            <button type="button" onclick="document.getElementById('modalTambahTiket').classList.add('hidden')" class="text-zinc-400 hover:text-zinc-900 cursor-pointer">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form action="{{ route('tiket.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1">Divisi Tujuan</label>
                    @if(auth()->user()->isSuperAdmin())
                        <select id="create_department_id" name="department_id" required onchange="filterCategoryOptions('create_department_id', 'create_category_id')" class="w-full bg-white border border-zinc-300 rounded-xl px-3 py-2 text-sm text-zinc-950">
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->code }} - {{ $dept->name }}</option>
                            @endforeach
                        </select>
                    @else
                        <input type="hidden" id="create_department_id" name="department_id" value="{{ auth()->user()->department_id }}">
                        <div class="w-full bg-zinc-100 border border-zinc-200 rounded-xl px-3 py-2 text-sm font-semibold text-zinc-800">
                            {{ auth()->user()->department?->name ?? 'Divisi Saya' }}
                        </div>
                    @endif
                </div>

                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1">Kategori</label>
                    <select id="create_category_id" name="category_id" class="w-full bg-white border border-zinc-300 rounded-xl px-3 py-2 text-sm text-zinc-950">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" data-dept="{{ $cat->department_id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1">Ruangan / Lokasi</label>
                    <input type="text" name="ruangan" required placeholder="Contoh: Lab PPLG 1 / Kantin" class="w-full bg-white border border-zinc-300 rounded-xl px-3.5 py-2 text-sm text-zinc-950">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1">Prioritas</label>
                    <select name="prioritas" required class="w-full bg-white border border-zinc-300 rounded-xl px-3 py-2 text-sm text-zinc-950">
                        <option value="Rendah">Rendah</option>
                        <option value="Sedang" selected>Sedang</option>
                        <option value="Tinggi">Tinggi</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-700 mb-1">Detail Laporan / Masalah</label>
                <textarea name="masalah_asli" rows="3" required placeholder="Tuliskan detail kendala, barang hilang, atau aduan..." class="w-full bg-white border border-zinc-300 rounded-xl px-3.5 py-2 text-sm text-zinc-950"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1">Petugas Penanganan (Opsional)</label>
                    <input type="text" name="petugas" placeholder="Nama petugas..." class="w-full bg-white border border-zinc-300 rounded-xl px-3.5 py-2 text-sm text-zinc-950">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1">Foto Bukti (Opsional)</label>
                    <input type="file" name="foto" accept="image/*" class="w-full text-xs text-zinc-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-zinc-200 file:bg-zinc-50 file:text-zinc-800 file:text-xs file:font-semibold">
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalTambahTiket').classList.add('hidden')" class="px-3.5 py-2 rounded-xl border border-zinc-200 text-xs font-semibold text-zinc-600 cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-zinc-950 hover:bg-zinc-800 text-white text-xs font-semibold cursor-pointer">Simpan Tiket</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Tiket Manual -->
<div id="modalEditTiket" class="fixed inset-0 z-50 hidden bg-zinc-950/40 backdrop-blur-[2px] flex items-center justify-center p-4">
    <div class="bg-white border border-zinc-200 rounded-2xl max-w-lg w-full p-6 shadow-xl max-h-[90vh] overflow-y-auto custom-scroll">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-base text-zinc-950">Edit Tiket <span id="edit_tiket_kode" class="font-mono text-emerald-600"></span></h3>
            <button type="button" onclick="document.getElementById('modalEditTiket').classList.add('hidden')" class="text-zinc-400 hover:text-zinc-900 cursor-pointer">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="formEditTiket" method="POST" enctype="multipart/form-data" class="space-y-3.5">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1">Divisi</label>
                    @if(auth()->user()->isSuperAdmin())
                        <select id="edit_department_id" name="department_id" required onchange="filterCategoryOptions('edit_department_id', 'edit_category_id')" class="w-full bg-white border border-zinc-300 rounded-xl px-3 py-2 text-sm text-zinc-950">
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->code }} - {{ $dept->name }}</option>
                            @endforeach
                        </select>
                    @else
                        <input type="hidden" id="edit_department_id" name="department_id" value="{{ auth()->user()->department_id }}">
                        <div class="w-full bg-zinc-100 border border-zinc-200 rounded-xl px-3 py-2 text-sm font-semibold text-zinc-800">
                            {{ auth()->user()->department?->name ?? 'Divisi Saya' }}
                        </div>
                    @endif
                </div>

                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1">Kategori</label>
                    <select id="edit_category_id" name="category_id" class="w-full bg-white border border-zinc-300 rounded-xl px-3 py-2 text-sm text-zinc-950">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" data-dept="{{ $cat->department_id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1">Ruangan / Lokasi</label>
                    <input type="text" id="edit_ruangan" name="ruangan" required class="w-full bg-white border border-zinc-300 rounded-xl px-3.5 py-2 text-sm text-zinc-950">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1">Prioritas</label>
                    <select id="edit_prioritas" name="prioritas" required class="w-full bg-white border border-zinc-300 rounded-xl px-3 py-2 text-sm text-zinc-950">
                        <option value="Rendah">Rendah</option>
                        <option value="Sedang">Sedang</option>
                        <option value="Tinggi">Tinggi</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1">Status</label>
                    <select id="edit_status" name="status" required class="w-full bg-white border border-zinc-300 rounded-xl px-3 py-2 text-sm text-zinc-950">
                        <option value="pending">Pending</option>
                        <option value="dibaca">Dibaca</option>
                        <option value="proses">Proses</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-700 mb-1">Detail Laporan / Masalah</label>
                <textarea id="edit_masalah_asli" name="masalah_asli" rows="3" required class="w-full bg-white border border-zinc-300 rounded-xl px-3.5 py-2 text-sm text-zinc-950"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1">Petugas Penanganan</label>
                    <input type="text" id="edit_petugas" name="petugas" placeholder="Nama petugas..." class="w-full bg-white border border-zinc-300 rounded-xl px-3.5 py-2 text-sm text-zinc-950">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1">Ganti / Tambah Foto (Opsional)</label>
                    <input type="file" name="foto" accept="image/*" class="w-full text-xs text-zinc-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-zinc-200 file:bg-zinc-50 file:text-zinc-800 file:text-xs file:font-semibold">
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalEditTiket').classList.add('hidden')" class="px-3.5 py-2 rounded-xl border border-zinc-200 text-xs font-semibold text-zinc-600 cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-zinc-950 hover:bg-zinc-800 text-white text-xs font-semibold cursor-pointer">Update Tiket</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function filterCategoryOptions(deptElId, catElId, selectedCatId) {
    const deptEl = document.getElementById(deptElId);
    const catEl = document.getElementById(catElId);
    if (!deptEl || !catEl) return;

    const deptId = String(deptEl.value || '');
    let firstVisible = null;

    Array.from(catEl.options).forEach(opt => {
        const match = !deptId || opt.dataset.dept === deptId;
        opt.hidden = !match;
        opt.disabled = !match;
        if (match && !firstVisible) firstVisible = opt.value;
    });

    if (selectedCatId && catEl.querySelector('option[value="' + selectedCatId + '"]:not([hidden])')) {
        catEl.value = String(selectedCatId);
    } else if (firstVisible) {
        catEl.value = firstVisible;
    }
}

function openCreateTicketModal() {
    filterCategoryOptions('create_department_id', 'create_category_id');
    document.getElementById('modalTambahTiket')?.classList.remove('hidden');
}

function openEditTicketModal(ticket) {
    if (!ticket) return;
    document.getElementById('formEditTiket').action = '/tiket/' + ticket.id;
    document.getElementById('edit_tiket_kode').innerText = ticket.kode || '';
    document.getElementById('edit_department_id').value = ticket.department_id || '';
    filterCategoryOptions('edit_department_id', 'edit_category_id', ticket.category_id);
    document.getElementById('edit_ruangan').value = ticket.ruangan || '';
    document.getElementById('edit_prioritas').value = ticket.prioritas || 'Sedang';
    document.getElementById('edit_status').value = ticket.status || 'pending';
    document.getElementById('edit_masalah_asli').value = ticket.masalah_asli || '';
    document.getElementById('edit_petugas').value = ticket.petugas || '';
    document.getElementById('modalEditTiket')?.classList.remove('hidden');
}

document.addEventListener('DOMContentLoaded', () => {
    filterCategoryOptions('create_department_id', 'create_category_id');
});
</script>
@endpush
