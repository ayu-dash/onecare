<x-layout>
    <x-slot:title>{{ $title ?? 'Keluhan Saya' }}</x-slot:title>

    <x-page role="tenant">
        <header class="flex flex-col gap-4 pt-6 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm text-neutral-500">Kelola laporan kendala unit Anda</p>
                <h1 class="text-2xl font-semibold leading-tight text-secondary">Keluhan Saya</h1>
            </div>
            @if(($hasTenantProfile ?? true) && auth()->user()->can('complaints.create'))
            <button type="button" onclick="document.getElementById('modal-buat-keluhan').showModal()"
                    class="inline-flex h-11 items-center justify-center gap-2 rounded-full bg-tertiary px-5 text-sm font-semibold text-white transition hover:opacity-90">
                <span class="material-symbols-outlined text-[18px]!">add</span> Buat Keluhan
            </button>
            @endif
        </header>

        @if(!($hasTenantProfile ?? true))
            <div class="rounded-2xl bg-warning-50 px-4 py-3 text-sm text-warning-700 ring-1 ring-warning-200">
                Akun Anda belum memiliki profil tenant. Fitur keluhan memerlukan profil tenant yang aktif.
            </div>
        @endif

        <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <x-stat-card label="Total Keluhan" :value="$stats['total']" icon="assignment" icon-class="bg-primary-50 text-primary" />
            <x-stat-card label="Menunggu" :value="$stats['menunggu']" icon="hourglass_top" icon-class="bg-warning-100 text-warning-600" />
            <x-stat-card label="Diproses" :value="$stats['diproses']" icon="engineering" icon-class="bg-info-50 text-info-600" />
            <x-stat-card label="Selesai" :value="$stats['selesai']" icon="task_alt" icon-class="bg-success-50 text-success-700" />
        </section>

        <section class="card shadow-sm">
            <div class="flex flex-wrap items-center gap-3">
                <div class="w-full">
                    <h2 class="text-xl font-bold">Daftar Keluhan</h2>
                    <p class="text-sm text-neutral-500">Pantau status semua keluhan yang Anda ajukan.</p>
                </div>

                <form method="GET" class="flex w-full flex-wrap items-center gap-3">
                    <label class="relative min-w-0 basis-full lg:basis-0 lg:flex-1">
                        <span class="material-symbols-outlined pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[20px]! text-neutral-400">search</span>
                        <input type="search" name="q" value="{{ request('q') }}"
                               placeholder="Cari kode atau judul keluhan..."
                               class="h-11 w-full rounded-full bg-neutral-100 pl-11 pr-4 text-sm placeholder:text-neutral-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30">
                    </label>

                    <div class="relative w-full sm:w-auto sm:flex-1 lg:flex-none lg:w-44">
                        <select name="status" class="select-filter">
                            <option value="">Semua Status</option>
                            <option value="menunggu" @selected(request('status') === 'menunggu')>Menunggu</option>
                            <option value="diproses" @selected(request('status') === 'diproses')>Diproses</option>
                            <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
                            <option value="ditolak" @selected(request('status') === 'ditolak')>Ditolak</option>
                            <option value="dibatalkan" @selected(request('status') === 'dibatalkan')>Dibatalkan</option>
                        </select>
                        <span class="material-symbols-outlined select-chevron">expand_more</span>
                    </div>

                    <div class="relative w-full sm:w-auto sm:flex-1 lg:flex-none lg:w-44">
                        <select name="prioritas" class="select-filter">
                            <option value="">Semua Prioritas</option>
                            <option value="tinggi" @selected(request('prioritas') === 'tinggi')>Tinggi</option>
                            <option value="sedang" @selected(request('prioritas') === 'sedang')>Sedang</option>
                            <option value="rendah" @selected(request('prioritas') === 'rendah')>Rendah</option>
                        </select>
                        <span class="material-symbols-outlined select-chevron">expand_more</span>
                    </div>
                </form>
            </div>

            <x-data-table min-width="min-w-[820px]" class="mt-6">
                <x-slot:head>
                    <th class="table-th">Kode</th>
                    <th class="table-th">Judul Keluhan</th>
                    <th class="table-th">Kategori</th>
                    <th class="table-th">Tanggal</th>
                    <th class="table-th">Prioritas</th>
                    <th class="table-th">Status</th>
                    <th class="table-th w-px text-right">Aksi</th>
                </x-slot:head>

                @forelse ($complaints as $k)
                    @php
                        $canEdit = $k->status === \App\Enums\ComplaintStatus::Menunggu;
                        $canCancel = ! in_array($k->status, [\App\Enums\ComplaintStatus::Selesai, \App\Enums\ComplaintStatus::Ditolak, \App\Enums\ComplaintStatus::Dibatalkan]);
                        $payload = [
                            'kode' => $k->kode,
                            'judul' => $k->judul,
                            'kategori' => $k->kategori,
                            'prioritas' => $k->prioritas->value,
                            'deskripsi' => $k->deskripsi,
                            'update_url' => route('tenant.keluhan.update', $k),
                        ];
                    @endphp
                    <tr class="transition hover:bg-neutral-50">
                        <td class="table-td font-mono text-xs text-neutral-500">{{ $k->kode }}</td>
                        <td class="table-td max-w-65">
                            <p class="truncate font-medium" title="{{ $k->judul }}">{{ $k->judul }}</p>
                        </td>
                        <td class="table-td">{{ $k->kategori }}</td>
                        <td class="table-td text-neutral-500">{{ $k->tanggal_lapor?->translatedFormat('d M Y') ?? '-' }}</td>
                        <td class="table-td">
                            <x-badge type="prioritas" :value="$k->prioritas->value" />
                        </td>
                        <td class="table-td">
                            <x-badge type="status" :value="$k->status->value" />
                        </td>
                        <td class="table-td">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('keluhan.show', $k) }}" class="grid size-8 place-items-center rounded-full text-neutral-500 transition hover:bg-neutral-100" aria-label="Lihat detail">
                                    <span class="material-symbols-outlined text-[18px]!">visibility</span>
                                </a>
                                @if ($canEdit)
                                    <button type="button" data-edit-keluhan='@json($payload)'
                                            class="grid size-8 place-items-center rounded-full text-primary transition hover:bg-primary-50" aria-label="Ubah">
                                        <span class="material-symbols-outlined text-[18px]!">edit</span>
                                    </button>
                                @endif
                                @if ($canCancel)
                                    <form method="POST" action="{{ route('keluhan.cancel', $k) }}" class="inline" onsubmit="return confirm('Batalkan keluhan ini?')">
                                        @csrf
                                        <button type="submit" class="grid size-8 place-items-center rounded-full text-danger-500 transition hover:bg-danger-50" aria-label="Batalkan">
                                            <span class="material-symbols-outlined text-[18px]!">cancel</span>
                                        </button>
                                    </form>
                                @endif
                                @if ($canEdit)
                                    <button type="button" data-delete-keluhan data-delete-name="{{ $k->judul }}" data-delete-url="{{ route('keluhan.destroy', $k) }}"
                                            class="grid size-8 place-items-center rounded-full text-danger-500 transition hover:bg-danger-50" aria-label="Hapus">
                                        <span class="material-symbols-outlined text-[18px]!">delete</span>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="table-td text-center text-neutral-400">Belum ada keluhan.</td>
                    </tr>
                @endforelse

                <x-slot:footer>
                    <x-pagination :paginator="$complaints" label="keluhan" />
                </x-slot:footer>
            </x-data-table>
        </section>
    </x-page>

    @can('complaints.create')
    <x-modal-buat-keluhan :action="route('keluhan.store')" />
    @endcan

    <dialog id="modal-edit-keluhan"
            class="m-auto w-[calc(100%-2rem)] max-w-xl overflow-hidden rounded-3xl bg-white p-0 shadow-2xl backdrop:bg-black/40 backdrop:backdrop-blur-sm">
        <form method="POST" action="#" id="form-edit-keluhan" enctype="multipart/form-data" class="flex max-h-[90vh] flex-col">
            @csrf
            @method('PUT')

            <div class="flex items-center gap-4 border-b border-neutral-100 px-6 py-5">
                <div class="grid size-12 shrink-0 place-items-center rounded-full bg-primary-50 text-primary">
                    <span class="material-symbols-outlined">edit</span>
                </div>
                <div class="min-w-0 flex-1">
                    <h3 class="text-lg font-bold">Edit Keluhan</h3>
                    <p class="text-xs text-neutral-500">Perbarui informasi keluhan Anda</p>
                </div>
                <button type="button" data-close-edit
                        class="grid size-9 shrink-0 place-items-center rounded-full bg-neutral-100 text-neutral-500 transition hover:bg-neutral-200" aria-label="Tutup">
                    <span class="material-symbols-outlined text-[20px]!">close</span>
                </button>
            </div>

            <div class="flex-1 space-y-4 overflow-y-auto px-6 py-5">
                <div>
                    <label for="edit-keluhan-judul" class="field-label">Judul Keluhan <span class="text-danger-500">*</span></label>
                    <input type="text" id="edit-keluhan-judul" name="judul" required class="input">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="edit-keluhan-kategori" class="field-label">Kategori <span class="text-danger-500">*</span></label>
                        <div class="relative">
                            <select id="edit-keluhan-kategori" name="kategori" required class="select">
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
                        <label for="edit-keluhan-prioritas" class="field-label">Prioritas <span class="text-danger-500">*</span></label>
                        <div class="relative">
                            <select id="edit-keluhan-prioritas" name="prioritas" required class="select">
                                <option value="Rendah">Rendah</option>
                                <option value="Sedang">Sedang</option>
                                <option value="Tinggi">Tinggi</option>
                            </select>
                            <span class="material-symbols-outlined select-chevron">expand_more</span>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="edit-keluhan-deskripsi" class="field-label">Deskripsi <span class="text-danger-500">*</span></label>
                    <textarea id="edit-keluhan-deskripsi" name="deskripsi" rows="4" required
                              class="w-full rounded-xl bg-neutral-100 px-4 py-3 text-sm text-secondary placeholder:text-neutral-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30"></textarea>
                </div>

                <div>
                    <label for="edit-keluhan-foto" class="field-label">Tambah Foto Bukti <span class="font-normal text-neutral-400">(Opsional)</span></label>
                    <input type="file" id="edit-keluhan-foto" name="foto[]" multiple accept="image/png,image/jpeg,image/webp"
                           class="block w-full rounded-xl bg-neutral-100 px-4 py-2.5 text-sm text-secondary file:mr-3 file:rounded-full file:border-0 file:bg-white file:px-4 file:py-2 file:text-xs file:font-semibold file:text-secondary hover:file:bg-neutral-50">
                    <p class="mt-1 text-[11px] text-neutral-400">JPG, PNG, atau WebP. Bisa lebih dari satu foto.</p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-neutral-100 px-6 py-4">
                <button type="button" data-close-edit
                        class="h-11 rounded-full bg-neutral-100 px-6 text-sm font-semibold text-secondary transition hover:bg-neutral-200">
                    Batal
                </button>
                <button type="submit"
                        class="inline-flex h-11 items-center gap-2 rounded-full bg-tertiary px-6 text-sm font-semibold text-white transition hover:opacity-90">
                    <span class="material-symbols-outlined text-[18px]!">save</span> Simpan Perubahan
                </button>
            </div>
        </form>
    </dialog>

    <x-modal-delete id="modal-hapus-keluhan" title="Hapus Keluhan" message="Apakah Anda yakin ingin menghapus keluhan ini? Tindakan ini tidak dapat dibatalkan." action="#" />

    <script>
        (() => {
            const editModal = document.getElementById('modal-edit-keluhan');
            const editForm = document.getElementById('form-edit-keluhan');
            document.querySelectorAll('[data-edit-keluhan]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const k = JSON.parse(btn.dataset.editKeluhan);
                    editForm.action = k.update_url || '#';
                    document.getElementById('edit-keluhan-judul').value = k.judul || '';
                    document.getElementById('edit-keluhan-kategori').value = k.kategori || '';
                    document.getElementById('edit-keluhan-prioritas').value = k.prioritas || 'Sedang';
                    document.getElementById('edit-keluhan-deskripsi').value = k.deskripsi || '';
                    editModal.showModal();
                });
            });
            editModal?.querySelectorAll('[data-close-edit]').forEach((b) => b.addEventListener('click', () => editModal.close()));
            editModal?.addEventListener('click', (e) => { if (e.target === editModal) editModal.close(); });

            const deleteModal = document.getElementById('modal-hapus-keluhan');
            const deleteForm = document.getElementById('modal-hapus-keluhan-form');
            const deleteMsg = document.getElementById('modal-hapus-keluhan-message');
            document.querySelectorAll('[data-delete-keluhan]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const nama = btn.dataset.deleteName || 'keluhan ini';
                    if (deleteForm) deleteForm.action = btn.dataset.deleteUrl || '#';
                    if (deleteMsg) deleteMsg.textContent = `Apakah Anda yakin ingin menghapus "${nama}"? Tindakan ini tidak dapat dibatalkan.`;
                    deleteModal?.showModal();
                });
            });
        })();
    </script>
</x-layout>
