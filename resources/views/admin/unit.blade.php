<x-layout>
    <x-slot:title>{{ $title ?? 'Unit' }}</x-slot:title>

    <x-page :role="auth()->user()->role">
        @if($canView ?? true)
        <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <x-stat-card label="Total Unit" :value="$stats['total']" icon="domain" icon-class="bg-primary-50 text-primary" />
            <x-stat-card label="Tersewa" :value="$stats['tersewa']" icon="key" icon-class="bg-info-50 text-info-600" />
            <x-stat-card label="Tersedia" :value="$stats['tersedia']" icon="door_open" icon-class="bg-success-50 text-success-700" />
            <x-stat-card label="Dalam Perbaikan" :value="$stats['perbaikan']" icon="construction" icon-class="bg-warning-100 text-warning-600" />

            <div class="card shadow-sm col-span-full">
                <div class="flex flex-wrap items-center gap-3">
                    <div class="w-full">
                        <h2 class="text-xl font-bold">Kelola Unit</h2>
                    </div>

                    <form method="GET" class="flex w-full flex-wrap items-center gap-3">
                        <label class="relative min-w-0 basis-full lg:basis-0 lg:flex-1">
                            <span class="material-symbols-outlined pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[20px]! text-neutral-400">search</span>
                            <input type="search" name="q" value="{{ request('q') }}"
                                   placeholder="Cari kode, nama, atau tipe unit..."
                                   class="h-11 w-full rounded-full bg-neutral-100 pl-11 pr-4 text-sm placeholder:text-neutral-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30">
                        </label>

                        <div class="relative w-full sm:w-auto sm:flex-1 lg:flex-none lg:w-44">
                            <select name="lantai" class="select-filter">
                                <option value="">Semua Lantai</option>
                                @foreach ($lantaiOptions as $lantai)
                                    @php
                                        $value = (string) $lantai;
                                        $label = (int) $lantai === 0 ? 'Ground' : 'Lt. ' . $lantai;
                                        $selected = (string) request('lantai') === $value
                                            || request('lantai') === ((int) $lantai === 0 ? 'ground' : 'lt-' . $lantai);
                                    @endphp
                                    <option value="{{ $value }}" @selected($selected)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined select-chevron">expand_more</span>
                        </div>

                        <div class="relative w-full sm:w-auto sm:flex-1 lg:flex-none lg:w-44">
                            <select name="status" class="select-filter">
                                <option value="">Semua Status</option>
                                <option value="tersedia" @selected(request('status') === 'tersedia')>Tersedia</option>
                                <option value="tersewa" @selected(request('status') === 'tersewa')>Tersewa</option>
                                <option value="perbaikan" @selected(request('status') === 'perbaikan')>Dalam Perbaikan</option>
                            </select>
                            <span class="material-symbols-outlined select-chevron">expand_more</span>
                        </div>

                        <button type="submit" class="sr-only">Filter</button>

                        @can('units.create')
                        <button type="button" id="btn-tambah-unit"
                                class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-full bg-tertiary px-5 text-sm font-semibold text-white transition hover:opacity-90 sm:w-auto">
                            <span class="material-symbols-outlined text-[18px]!">add</span> Tambah Unit
                        </button>
                        @endcan
                    </form>
                </div>

                <x-data-table min-width="min-w-[900px]" class="mt-6">
                    <x-slot:head>
                        <th class="table-th">Kode Unit</th>
                        <th class="table-th">Gedung</th>
                        <th class="table-th">Tipe</th>
                        <th class="table-th">Lantai</th>
                        <th class="table-th">Luas</th>
                        <th class="table-th">Harga Sewa</th>
                        <th class="table-th">Penyewa</th>
                        <th class="table-th">Status</th>
                        <th class="table-th w-px text-right">Aksi</th>
                    </x-slot:head>

                    @forelse ($units as $u)
                        @php
                            $penyewa = $u->activeTenant?->user?->name;
                            $payload = [
                                'kode' => $u->kode,
                                'nama' => $u->nama,
                                'gedung' => $u->gedung,
                                'tipe' => $u->tipe,
                                'lantai' => $u->lantai,
                                'luas' => $u->luas,
                                'harga' => $u->harga_sewa,
                                'status' => $u->status->value,
                                'update_url' => route('unit.update', $u),
                            ];
                        @endphp
                        <tr class="transition hover:bg-neutral-50">
                            <td class="table-td">
                                <p class="font-mono text-xs text-neutral-500">{{ $u->kode }}</p>
                                <p class="text-sm font-bold text-secondary">{{ $u->nama }}</p>
                            </td>
                            <td class="table-td">{{ $u->gedung ?? '-' }}</td>
                            <td class="table-td">{{ $u->tipe }}</td>
                            <td class="table-td">{{ $u->lantai_label }}</td>
                            <td class="table-td">{{ $u->luas_label }}</td>
                            <td class="table-td whitespace-nowrap">Rp {{ number_format($u->harga_sewa, 0, ',', '.') }}</td>
                            <td class="table-td">
                                @if ($penyewa)
                                    {{ $penyewa }}
                                @else
                                    <span class="italic text-neutral-400">Belum ada</span>
                                @endif
                            </td>
                            <td class="table-td whitespace-nowrap">
                                <x-badge type="unit" :value="$u->status->value" />
                            </td>
                            <td class="table-td">
                                <div class="flex items-center justify-end gap-1">
                                    @can('units.update')
                                    <button type="button" data-edit-unit data-unit="{{ json_encode($payload) }}"
                                            class="btn-icon text-primary hover:bg-primary-50" aria-label="Ubah">
                                        <span class="material-symbols-outlined text-[18px]!">edit</span>
                                    </button>
                                    @endcan
                                    @can('units.delete')
                                    <button type="button"
                                            data-delete-unit
                                            data-delete-name="{{ $u->nama }}"
                                            data-delete-url="{{ route('unit.destroy', $u) }}"
                                            class="btn-icon text-danger-500 hover:bg-danger-50" aria-label="Hapus">
                                        <span class="material-symbols-outlined text-[18px]!">delete</span>
                                    </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="table-td text-center text-neutral-400">Belum ada data unit.</td>
                        </tr>
                    @endforelse

                    <x-slot:footer>
                        <x-pagination :paginator="$units" label="unit" />
                    </x-slot:footer>
                </x-data-table>
            </div>
        </section>

        @else
        <section class="card shadow-sm">
            <div class="flex flex-col items-start gap-4 py-4">
                <div>
                    <h2 class="text-xl font-bold">Kelola Unit</h2>
                    <p class="text-sm text-neutral-500">Anda memiliki akses untuk membuat unit baru.</p>
                </div>
                @can('units.create')
                <button type="button" id="btn-tambah-unit"
                        class="inline-flex h-11 items-center justify-center gap-2 rounded-full bg-tertiary px-5 text-sm font-semibold text-white transition hover:opacity-90">
                    <span class="material-symbols-outlined text-[18px]!">add_home</span> Tambah Unit
                </button>
                @endcan
            </div>
        </section>
        @endif

        <dialog id="modal-unit"
                class="m-auto w-[calc(100%-2rem)] max-w-xl overflow-hidden rounded-3xl bg-white p-0 shadow-2xl backdrop:bg-black/40 backdrop:backdrop-blur-sm">
            <form method="POST" action="{{ route('unit.store') }}" id="form-unit" data-store-action="{{ route('unit.store') }}" class="flex max-h-[90vh] flex-col">
                @csrf
                <input type="hidden" name="_method" value="PUT" id="form-unit-method" disabled>

                <div class="flex items-center gap-4 border-b border-neutral-100 px-6 py-5">
                    <div class="grid size-12 shrink-0 place-items-center rounded-full bg-primary-50 text-primary">
                        <span class="material-symbols-outlined" id="modal-unit-ikon">add_home</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-lg font-bold" id="modal-unit-judul">Tambah Unit Baru</h3>
                        <p class="text-xs text-neutral-500" id="modal-unit-sub">Daftarkan unit baru ke dalam sistem</p>
                    </div>
                    <button type="button" data-tutup-unit
                            class="grid size-9 shrink-0 place-items-center rounded-full bg-neutral-100 text-neutral-500 transition hover:bg-neutral-200"
                            aria-label="Tutup">
                        <span class="material-symbols-outlined text-[20px]!">close</span>
                    </button>
                </div>

                <div class="flex-1 space-y-4 overflow-y-auto px-6 py-5">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="unit-kode" class="field-label">Kode Unit <span class="text-danger-500">*</span></label>
                            <input type="text" id="unit-kode" name="kode" required class="input" placeholder="Contoh: B-0502">
                        </div>
                        <div>
                            <label for="unit-nama" class="field-label">Nama Unit <span class="text-danger-500">*</span></label>
                            <input type="text" id="unit-nama" name="nama" required class="input" placeholder="Tower B - 0502">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="unit-gedung" class="field-label">Gedung/Bangunan <span class="text-danger-500">*</span></label>
                            <div class="relative">
                                <select id="unit-gedung" name="gedung" required class="select">
                                    <option value="" disabled selected>Pilih gedung</option>
                                    <option value="Tower A">Tower A</option>
                                    <option value="Tower B">Tower B</option>
                                    <option value="Tower C">Tower C</option>
                                    <option value="Ruko">Ruko</option>
                                </select>
                                <span class="material-symbols-outlined select-chevron">expand_more</span>
                            </div>
                        </div>
                        <div>
                            <label for="unit-tipe" class="field-label">Tipe <span class="text-danger-500">*</span></label>
                            <div class="relative">
                                <select id="unit-tipe" name="tipe" required class="select">
                                    <option value="" disabled selected>Pilih tipe</option>
                                    <option value="Studio">Studio</option>
                                    <option value="1BR">1BR</option>
                                    <option value="2BR">2BR</option>
                                    <option value="3BR">3BR</option>
                                    <option value="Ruko">Ruko</option>
                                </select>
                                <span class="material-symbols-outlined select-chevron">expand_more</span>
                            </div>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="unit-lantai" class="field-label">Lantai <span class="text-danger-500">*</span></label>
                            <input type="number" id="unit-lantai" name="lantai" required min="0" step="1" class="input" placeholder="Contoh: 5">
                        </div>
                        <div>
                            <label for="unit-luas" class="field-label">Luas (m²) <span class="text-danger-500">*</span></label>
                            <input type="number" id="unit-luas" name="luas" required min="0" step="1" class="input" placeholder="Contoh: 54">
                        </div>
                    </div>

                    <div>
                        <label for="unit-harga" class="field-label">Harga Sewa <span class="text-danger-500">*</span></label>
                        <input type="text" id="unit-harga" name="harga" required inputmode="numeric" class="input" placeholder="Contoh: 8.000.000">
                    </div>

                    <div>
                        <label for="unit-status" class="field-label">Status <span class="text-danger-500">*</span></label>
                        <div class="relative">
                            <select id="unit-status" name="status" required class="select">
                                <option value="Tersedia">Tersedia</option>
                                <option value="Tersewa">Tersewa</option>
                                <option value="Dalam Perbaikan">Dalam Perbaikan</option>
                            </select>
                            <span class="material-symbols-outlined select-chevron">expand_more</span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-neutral-100 px-6 py-4">
                    <button type="button" data-tutup-unit
                            class="h-11 rounded-full bg-neutral-100 px-6 text-sm font-semibold text-secondary transition hover:bg-neutral-200">
                        Batal
                    </button>
                    <button type="submit"
                            class="inline-flex h-11 items-center gap-2 rounded-full bg-tertiary px-6 text-sm font-semibold text-white transition hover:opacity-90">
                        <span class="material-symbols-outlined text-[18px]!" id="submit-unit-ikon">check_circle</span>
                        <span id="submit-unit-label">Simpan Unit</span>
                    </button>
                </div>
            </form>
        </dialog>

        <x-modal-delete id="modal-hapus-unit" title="Hapus Unit" message="Apakah Anda yakin ingin menghapus unit ini? Tindakan ini tidak dapat dibatalkan." action="#" />
    </x-page>

    <script>
        (() => {
            const modal = document.getElementById('modal-unit');
            const form = document.getElementById('form-unit');
            const methodInput = document.getElementById('form-unit-method');
            const el = (id) => document.getElementById(id);
            const hargaInput = el('unit-harga');

            const formatRupiah = (value) => {
                const digits = String(value ?? '').replace(/\D/g, '');
                if (!digits) return '';
                return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            };

            hargaInput.addEventListener('input', (e) => {
                const posFromEnd = e.target.value.length - e.target.selectionStart;
                e.target.value = formatRupiah(e.target.value);
                const newPos = Math.max(0, e.target.value.length - posFromEnd);
                e.target.setSelectionRange(newPos, newPos);
            });

            const setMode = (mode) => {
                const edit = mode === 'edit';
                el('modal-unit-ikon').textContent = edit ? 'edit' : 'add_home';
                el('modal-unit-judul').textContent = edit ? 'Ubah Data Unit' : 'Tambah Unit Baru';
                el('modal-unit-sub').textContent = edit ? 'Perbarui informasi unit yang dipilih' : 'Daftarkan unit baru ke dalam sistem';
                el('submit-unit-ikon').textContent = edit ? 'save' : 'check_circle';
                el('submit-unit-label').textContent = edit ? 'Simpan Perubahan' : 'Simpan Unit';
                methodInput.disabled = !edit;
            };

            const resetForm = () => {
                form.reset();
                form.action = form.dataset.storeAction;
                setMode('tambah');
            };

            el('btn-tambah-unit')?.addEventListener('click', () => {
                resetForm();
                modal.showModal();
            });

            document.querySelectorAll('[data-edit-unit]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const u = JSON.parse(btn.dataset.unit);
                    resetForm();
                    setMode('edit');
                    form.action = u.update_url || '#';
                    el('unit-kode').value = u.kode || '';
                    el('unit-nama').value = u.nama || '';
                    el('unit-gedung').value = u.gedung || '';
                    el('unit-tipe').value = u.tipe || '';
                    el('unit-lantai').value = u.lantai || '';
                    el('unit-luas').value = u.luas || '';
                    el('unit-harga').value = formatRupiah(u.harga || '');
                    el('unit-status').value = u.status || 'Tersedia';
                    modal.showModal();
                });
            });

            modal.querySelectorAll('[data-tutup-unit]').forEach((b) => b.addEventListener('click', () => modal.close()));
            modal.addEventListener('click', (e) => { if (e.target === modal) modal.close(); });
            modal.addEventListener('close', resetForm);

            const deleteModal = document.getElementById('modal-hapus-unit');
            const deleteForm = document.getElementById('modal-hapus-unit-form');
            const deleteMsg = document.getElementById('modal-hapus-unit-message');
            document.querySelectorAll('[data-delete-unit]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const nama = btn.dataset.deleteName || 'unit ini';
                    if (deleteForm) deleteForm.action = btn.dataset.deleteUrl || '#';
                    if (deleteMsg) deleteMsg.textContent = `Apakah Anda yakin ingin menghapus ${nama}? Tindakan ini tidak dapat dibatalkan.`;
                    deleteModal?.showModal();
                });
            });
        })();
    </script>
</x-layout>
