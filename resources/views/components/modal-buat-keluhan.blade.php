@props([
    'id' => 'modal-buat-keluhan',
    'action' => '#',
])

@php
    $label = 'mb-1.5 block text-xs font-medium text-gray-700';
    $input = 'h-11 w-full rounded-xl bg-gray-100 px-4 text-sm text-gray-800 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30';
    $selectClass = $input . ' appearance-none pr-10';
    $chevron = 'material-symbols-outlined pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[18px]! text-gray-400';
@endphp

<dialog id="{{ $id }}"
        class="m-auto w-[calc(100%-2rem)] max-w-xl overflow-hidden rounded-3xl bg-white p-0 shadow-2xl backdrop:bg-black/40 backdrop:backdrop-blur-sm">
    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="flex max-h-[90vh] flex-col">
        @csrf

        <div class="flex items-center gap-4 border-b border-gray-100 px-6 py-5">
            <div class="grid size-12 shrink-0 place-items-center rounded-full bg-primary-50 text-primary">
                <span class="material-symbols-outlined">add_circle</span>
            </div>
            <div class="min-w-0 flex-1">
                <h3 class="text-lg font-bold">Buat Keluhan Baru</h3>
                <p class="text-xs text-gray-500">Laporkan kendala pada unit Anda</p>
            </div>
            <button type="button" data-close-modal
                    class="grid size-9 shrink-0 place-items-center rounded-full bg-gray-100 text-gray-500 transition hover:bg-gray-200" aria-label="Tutup">
                <span class="material-symbols-outlined text-[20px]!">close</span>
            </button>
        </div>

        <div class="flex-1 space-y-4 overflow-y-auto px-6 py-5">
            <div>
                <label for="{{ $id }}-judul" class="{{ $label }}">Judul Keluhan <span class="text-red-500">*</span></label>
                <input type="text" id="{{ $id }}-judul" name="judul" required class="{{ $input }}" placeholder="Contoh: AC kamar utama tidak dingin">
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="{{ $id }}-kategori" class="{{ $label }}">Kategori <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <select id="{{ $id }}-kategori" name="kategori" required class="{{ $selectClass }}">
                            <option value="" disabled selected>Pilih kategori</option>
                            <option value="ac">AC & Sirkulasi</option>
                            <option value="plumbing">Plumbing</option>
                            <option value="kelistrikan">Kelistrikan</option>
                            <option value="fasilitas">Fasilitas</option>
                            <option value="struktural">Struktural</option>
                        </select>
                        <span class="{{ $chevron }}">expand_more</span>
                    </div>
                </div>
                <div>
                    <label for="{{ $id }}-prioritas" class="{{ $label }}">Prioritas <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <select id="{{ $id }}-prioritas" name="prioritas" required class="{{ $selectClass }}">
                            <option value="rendah">Rendah</option>
                            <option value="sedang" selected>Sedang</option>
                            <option value="tinggi">Tinggi</option>
                        </select>
                        <span class="{{ $chevron }}">expand_more</span>
                    </div>
                </div>
            </div>

            <div>
                <label for="{{ $id }}-deskripsi" class="{{ $label }}">Deskripsi <span class="text-red-500">*</span></label>
                <textarea id="{{ $id }}-deskripsi" name="deskripsi" rows="4" required
                          class="w-full rounded-xl bg-gray-100 px-4 py-3 text-sm text-gray-800 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30"
                          placeholder="Jelaskan kendala yang terjadi secara detail..."></textarea>
            </div>

            <div>
                <label for="{{ $id }}-foto" class="{{ $label }}">Foto Bukti <span class="font-normal text-gray-400">(Opsional)</span></label>
                <input type="file" id="{{ $id }}-foto" name="foto[]" multiple accept="image/png,image/jpeg,image/webp"
                       class="block w-full rounded-xl bg-gray-100 px-4 py-2.5 text-sm text-gray-700 file:mr-3 file:rounded-full file:border-0 file:bg-white file:px-4 file:py-2 file:text-xs file:font-semibold file:text-gray-700 hover:file:bg-gray-50">
                <p class="mt-1 text-[11px] text-gray-400">JPG, PNG, atau WebP. Bisa lebih dari satu foto.</p>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 border-t border-gray-100 px-6 py-4">
            <button type="button" data-close-modal
                    class="h-11 rounded-full bg-gray-100 px-6 text-sm font-semibold text-gray-700 transition hover:bg-gray-200">
                Batal
            </button>
            <button type="submit"
                    class="inline-flex h-11 items-center gap-2 rounded-full bg-tertiary px-6 text-sm font-semibold text-white transition hover:opacity-90">
                <span class="material-symbols-outlined text-[18px]!">send</span> Kirim Keluhan
            </button>
        </div>
    </form>
</dialog>

<script>
    (() => {
        const modal = document.getElementById(@json($id));
        if (!modal) return;
        modal.querySelectorAll('[data-close-modal]').forEach((b) => b.addEventListener('click', () => modal.close()));
        modal.addEventListener('click', (e) => { if (e.target === modal) modal.close(); });
    })();
</script>
