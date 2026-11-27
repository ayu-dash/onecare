@props([
    'id' => 'modal-buat-keluhan',
    'action' => '#',
    'tenants' => collect(),
    'subtitle' => 'Laporkan kendala pada unit Anda',
])

@php
    $tenants = collect($tenants);
@endphp

<dialog id="{{ $id }}"
        class="m-auto w-[calc(100%-2rem)] max-w-xl overflow-hidden rounded-3xl bg-white p-0 shadow-2xl backdrop:bg-black/40 backdrop:backdrop-blur-sm">
    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="flex max-h-[90vh] flex-col">
        @csrf

        <div class="flex items-center gap-4 border-b border-neutral-100 px-6 py-5">
            <div class="grid size-12 shrink-0 place-items-center rounded-full bg-primary-50 text-primary">
                <span class="material-symbols-outlined">add_circle</span>
            </div>
            <div class="min-w-0 flex-1">
                <h3 class="text-lg font-bold">Buat Keluhan Baru</h3>
                <p class="text-xs text-neutral-500">{{ $subtitle }}</p>
            </div>
            <button type="button" data-close-modal
                    class="grid size-9 shrink-0 place-items-center rounded-full bg-neutral-100 text-neutral-500 transition hover:bg-neutral-200" aria-label="Tutup">
                <span class="material-symbols-outlined text-[20px]!">close</span>
            </button>
        </div>

        <div class="flex-1 space-y-4 overflow-y-auto px-6 py-5">
            @if ($tenants->isNotEmpty())
                <div>
                    <label for="{{ $id }}-tenant" class="field-label">Tenant <span class="text-danger-500">*</span></label>
                    <div class="relative">
                        <select id="{{ $id }}-tenant" name="tenant_id" required class="select">
                            <option value="" disabled selected>Pilih tenant</option>
                            @foreach ($tenants as $tenant)
                                <option value="{{ $tenant->id }}">
                                    {{ $tenant->user?->name ?? 'Tenant #'.$tenant->id }}{{ $tenant->unit ? ' — '.$tenant->unit->nama : '' }}
                                </option>
                            @endforeach
                        </select>
                        <span class="material-symbols-outlined select-chevron">expand_more</span>
                    </div>
                </div>
            @endif

            <div>
                <label for="{{ $id }}-judul" class="field-label">Judul Keluhan <span class="text-danger-500">*</span></label>
                <input type="text" id="{{ $id }}-judul" name="judul" required class="input" placeholder="Contoh: AC kamar utama tidak dingin">
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="{{ $id }}-kategori" class="field-label">Kategori <span class="text-danger-500">*</span></label>
                    <div class="relative">
                        <select id="{{ $id }}-kategori" name="kategori" required class="select">
                            <option value="" disabled selected>Pilih kategori</option>
                            <option value="AC & Sirkulasi">AC & Sirkulasi</option>
                            <option value="Plumbing">Plumbing</option>
                            <option value="Kelistrikan">Kelistrikan</option>
                            <option value="Fasilitas">Fasilitas</option>
                            <option value="Struktural">Struktural</option>
                        </select>
                        <span class="material-symbols-outlined select-chevron">expand_more</span>
                    </div>
                </div>
                <div>
                    <label for="{{ $id }}-prioritas" class="field-label">Prioritas <span class="text-danger-500">*</span></label>
                    <div class="relative">
                        <select id="{{ $id }}-prioritas" name="prioritas" required class="select">
                            <option value="Rendah">Rendah</option>
                            <option value="Sedang" selected>Sedang</option>
                            <option value="Tinggi">Tinggi</option>
                        </select>
                        <span class="material-symbols-outlined select-chevron">expand_more</span>
                    </div>
                </div>
            </div>

            <div>
                <label for="{{ $id }}-deskripsi" class="field-label">Deskripsi <span class="text-danger-500">*</span></label>
                <textarea id="{{ $id }}-deskripsi" name="deskripsi" rows="4" required
                          class="w-full rounded-xl bg-neutral-100 px-4 py-3 text-sm text-secondary placeholder:text-neutral-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30"
                          placeholder="Jelaskan kendala yang terjadi secara detail..."></textarea>
            </div>

            <div>
                <label for="{{ $id }}-foto" class="field-label">Foto Bukti <span class="font-normal text-neutral-400">(Opsional)</span></label>
                <input type="file" id="{{ $id }}-foto" name="foto[]" multiple accept="image/png,image/jpeg,image/webp"
                       class="block w-full rounded-xl bg-neutral-100 px-4 py-2.5 text-sm text-secondary file:mr-3 file:rounded-full file:border-0 file:bg-white file:px-4 file:py-2 file:text-xs file:font-semibold file:text-secondary hover:file:bg-neutral-50">
                <p class="mt-1 text-[11px] text-neutral-400">JPG, PNG, atau WebP. Bisa lebih dari satu foto.</p>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 border-t border-neutral-100 px-6 py-4">
            <button type="button" data-close-modal
                    class="btn btn-secondary px-6">
                Batal
            </button>
            <button type="submit"
                    class="btn btn-primary px-6">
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
