<x-layout>
    <x-slot:title>{{ $title ?? 'Unit' }}</x-slot:title>

    {{-- main container --}}
    <div class="min-h-screen flex flex-col gap-6 px-4 pb-28 sm:pb-6 sm:pl-24">
        {{-- navbar --}}
        <x-navbar></x-navbar>

        {{-- header --}}
        <x-header></x-header>

        {{-- bento grid --}}
        <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <x-stat-card label="Total Unit" value="128" icon="domain" icon-class="bg-primary-50 text-primary" />
            <x-stat-card label="Tersewa" value="86" icon="key" icon-class="bg-blue-50 text-blue-600" />
            <x-stat-card label="Tersedia" value="37" icon="door_open" icon-class="bg-emerald-50 text-emerald-600" />
            <x-stat-card label="Dalam Perbaikan" value="5" icon="construction" icon-class="bg-amber-100 text-amber-600" />

            {{-- ================= KELOLA UNIT ================= --}}
            @php
                $units = [
                    ['id' => 1, 'kode' => 'A-0310', 'nama' => 'Tower A - 0310', 'tipe' => 'Studio',   'lantai' => 'Lt. 3',  'luas' => '28 m²', 'harga' => 'Rp 4.500.000', 'status' => 'Tersedia',         'penyewa' => null],
                    ['id' => 2, 'kode' => 'A-1201', 'nama' => 'Tower A - 1201', 'tipe' => '2BR',      'lantai' => 'Lt. 12', 'luas' => '54 m²', 'harga' => 'Rp 8.200.000', 'status' => 'Tersewa',          'penyewa' => 'Hendro Kusumo'],
                    ['id' => 3, 'kode' => 'B-0502', 'nama' => 'Tower B - 0502', 'tipe' => '2BR',      'lantai' => 'Lt. 5',  'luas' => '54 m²', 'harga' => 'Rp 8.000.000', 'status' => 'Tersewa',          'penyewa' => 'Siti Rahmawati'],
                    ['id' => 4, 'kode' => 'B-0701', 'nama' => 'Tower B - 0701', 'tipe' => '1BR',      'lantai' => 'Lt. 8',  'luas' => '36 m²', 'harga' => 'Rp 5.800.000', 'status' => 'Tersewa',          'penyewa' => 'Dewi Lestari'],
                    ['id' => 5, 'kode' => 'B-1505', 'nama' => 'Tower B - 1505', 'tipe' => '2BR',      'lantai' => 'Lt. 15', 'luas' => '56 m²', 'harga' => 'Rp 8.500.000', 'status' => 'Dalam Perbaikan',  'penyewa' => null],
                    ['id' => 6, 'kode' => 'RK-A02', 'nama' => 'Ruko Blok A-02', 'tipe' => 'Ruko',     'lantai' => 'Ground', 'luas' => '72 m²', 'harga' => 'Rp 12.000.000','status' => 'Tersewa',          'penyewa' => 'Nadia Pratama'],
                    ['id' => 7, 'kode' => 'RK-C08', 'nama' => 'Ruko Blok C-08', 'tipe' => 'Ruko',     'lantai' => 'Ground', 'luas' => '68 m²', 'harga' => 'Rp 11.500.000','status' => 'Tersewa',          'penyewa' => 'Budi Santoso'],
                ];

                $statusClass = [
                    'Tersedia'        => 'bg-emerald-50 text-emerald-700',
                    'Tersewa'         => 'bg-primary-50 text-primary-700',
                    'Dalam Perbaikan' => 'bg-amber-100 text-amber-700',
                ];

                $selectClass = 'h-11 w-full appearance-none rounded-full bg-gray-100 pl-4 pr-10 text-sm font-medium text-gray-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30';
                $chevron     = 'material-symbols-outlined pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[18px]! text-gray-400';
                $aksiBtn     = 'grid size-8 place-items-center rounded-full transition';

                $label     = 'mb-1.5 block text-xs font-medium text-gray-700';
                $fieldWrap = 'relative';
                $fieldIcon = 'material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-[18px]! text-gray-400';
                $input     = 'h-11 w-full rounded-xl bg-gray-100 px-4 text-sm text-gray-800 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30';
                $inputIcon = 'h-11 w-full rounded-xl bg-gray-100 pl-10 pr-4 text-sm text-gray-800 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30';
            @endphp

            <div class="card shadow-sm col-span-full">
                <div class="flex flex-wrap items-center gap-3">
                    <div class="w-full">
                        <h2 class="text-xl font-bold">Kelola Unit</h2>
                    </div>

                    <form method="GET" class="flex w-full flex-wrap items-center gap-3">
                        <label class="relative min-w-0 basis-full lg:basis-0 lg:flex-1">
                            <span class="material-symbols-outlined pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[20px]! text-gray-400">search</span>
                            <input type="search" name="q" value="{{ request('q') }}"
                                   placeholder="Cari kode, nama, atau tipe unit..."
                                   class="h-11 w-full rounded-full bg-gray-100 pl-11 pr-4 text-sm placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30">
                        </label>

                        <div class="relative w-full sm:w-auto sm:flex-1 lg:flex-none lg:w-44">
                            <select name="lantai" class="{{ $selectClass }}">
                                <option value="">Semua Lantai</option>
                                <option value="ground" @selected(request('lantai') === 'ground')>Ground</option>
                                <option value="lt-3" @selected(request('lantai') === 'lt-3')>Lt. 3</option>
                                <option value="lt-5" @selected(request('lantai') === 'lt-5')>Lt. 5</option>
                                <option value="lt-8" @selected(request('lantai') === 'lt-8')>Lt. 8</option>
                                <option value="lt-12" @selected(request('lantai') === 'lt-12')>Lt. 12</option>
                                <option value="lt-15" @selected(request('lantai') === 'lt-15')>Lt. 15</option>
                            </select>
                            <span class="{{ $chevron }}">expand_more</span>
                        </div>

                        <div class="relative w-full sm:w-auto sm:flex-1 lg:flex-none lg:w-44">
                            <select name="status" class="{{ $selectClass }}">
                                <option value="">Semua Status</option>
                                <option value="tersedia" @selected(request('status') === 'tersedia')>Tersedia</option>
                                <option value="tersewa" @selected(request('status') === 'tersewa')>Tersewa</option>
                                <option value="perbaikan" @selected(request('status') === 'perbaikan')>Dalam Perbaikan</option>
                            </select>
                            <span class="{{ $chevron }}">expand_more</span>
                        </div>

                        <button type="button" id="btn-tambah-unit"
                                class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-full bg-tertiary px-5 text-sm font-semibold text-white transition hover:opacity-90 sm:w-auto">
                            <span class="material-symbols-outlined text-[18px]!">add</span> Tambah Unit
                        </button>
                    </form>
                </div>

                <x-data-table min-width="min-w-[900px]" class="mt-6">
                    <x-slot:head>
                        <th class="table-th">Kode Unit</th>
                        <th class="table-th">Tipe</th>
                        <th class="table-th">Lantai</th>
                        <th class="table-th">Luas</th>
                        <th class="table-th">Harga Sewa</th>
                        <th class="table-th">Penyewa</th>
                        <th class="table-th">Status</th>
                        <th class="table-th w-px text-right">Aksi</th>
                    </x-slot:head>

                    @foreach ($units as $u)
                        @php
                            $payload = [
                                'kode' => $u['kode'],
                                'nama' => $u['nama'],
                                'tipe' => $u['tipe'],
                                'lantai' => $u['lantai'],
                                'luas' => $u['luas'],
                                'harga' => $u['harga'],
                                'status' => $u['status'],
                                'update_url' => '#',
                            ];
                        @endphp
                        <tr class="transition hover:bg-gray-50">
                            <td class="table-td">
                                <p class="font-mono text-xs text-gray-500">{{ $u['kode'] }}</p>
                                <p class="text-sm font-bold text-gray-800">{{ $u['nama'] }}</p>
                            </td>
                            <td class="table-td">{{ $u['tipe'] }}</td>
                            <td class="table-td">{{ $u['lantai'] }}</td>
                            <td class="table-td">{{ $u['luas'] }}</td>
                            <td class="table-td whitespace-nowrap">{{ $u['harga'] }}</td>
                            <td class="table-td">
                                @if ($u['penyewa'])
                                    {{ $u['penyewa'] }}
                                @else
                                    <span class="italic text-gray-400">Belum ada</span>
                                @endif
                            </td>
                            <td class="table-td whitespace-nowrap">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $statusClass[$u['status']] ?? 'bg-gray-100 text-gray-500' }}">
                                    {{ $u['status'] }}
                                </span>
                            </td>
                            <td class="table-td">
                                <div class="flex items-center justify-end gap-1">
                                    <button type="button" data-edit-unit data-unit="{{ json_encode($payload) }}"
                                            class="{{ $aksiBtn }} text-primary hover:bg-primary-50" aria-label="Ubah">
                                        <span class="material-symbols-outlined text-[18px]!">edit</span>
                                    </button>
                                    <button type="button"
                                            data-delete-unit
                                            data-delete-name="{{ $u['nama'] }}"
                                            data-delete-url="#"
                                            class="{{ $aksiBtn }} text-red-500 hover:bg-red-50" aria-label="Hapus">
                                        <span class="material-symbols-outlined text-[18px]!">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                    <x-slot:footer>
                        <x-pagination from="1" to="7" total="128" label="unit">
                            <button type="button" disabled class="grid size-9 place-items-center rounded-full bg-gray-100 text-gray-400 disabled:cursor-not-allowed" aria-label="Sebelumnya">
                                <span class="material-symbols-outlined text-[20px]">chevron_left</span>
                            </button>
                            <a href="#" class="grid size-9 place-items-center rounded-full bg-gray-900 text-sm font-semibold text-white" aria-current="page">1</a>
                            <a href="#" class="grid size-9 place-items-center rounded-full text-sm font-medium text-gray-700 transition hover:bg-gray-100">2</a>
                            <a href="#" class="grid size-9 place-items-center rounded-full text-sm font-medium text-gray-700 transition hover:bg-gray-100">3</a>
                            <span class="grid size-9 place-items-center text-sm text-gray-400">…</span>
                            <a href="#" class="grid size-9 place-items-center rounded-full text-sm font-medium text-gray-700 transition hover:bg-gray-100">19</a>
                            <a href="#" class="grid size-9 place-items-center rounded-full bg-gray-100 text-gray-600 transition hover:bg-gray-200" aria-label="Berikutnya">
                                <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                            </a>
                        </x-pagination>
                    </x-slot:footer>
                </x-data-table>
            </div>
        </section>
    </div>

    {{-- ================= MODAL TAMBAH / EDIT UNIT ================= --}}
    <dialog id="modal-unit"
            class="m-auto w-[calc(100%-2rem)] max-w-xl overflow-hidden rounded-3xl bg-white p-0 shadow-2xl backdrop:bg-black/40 backdrop:backdrop-blur-sm">
        <form method="POST" action="#" id="form-unit" data-store-action="#" class="flex max-h-[90vh] flex-col">
            @csrf
            <input type="hidden" name="_method" value="PUT" id="form-unit-method" disabled>

            <div class="flex items-center gap-4 border-b border-gray-100 px-6 py-5">
                <div class="grid size-12 shrink-0 place-items-center rounded-full bg-primary-50 text-primary">
                    <span class="material-symbols-outlined" id="modal-unit-ikon">add_home</span>
                </div>
                <div class="min-w-0 flex-1">
                    <h3 class="text-lg font-bold" id="modal-unit-judul">Tambah Unit Baru</h3>
                    <p class="text-xs text-gray-500" id="modal-unit-sub">Daftarkan unit baru ke dalam sistem</p>
                </div>
                <button type="button" data-tutup-unit
                        class="grid size-9 shrink-0 place-items-center rounded-full bg-gray-100 text-gray-500 transition hover:bg-gray-200"
                        aria-label="Tutup">
                    <span class="material-symbols-outlined text-[20px]!">close</span>
                </button>
            </div>

            <div class="flex-1 space-y-4 overflow-y-auto px-6 py-5">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="unit-kode" class="{{ $label }}">Kode Unit <span class="text-red-500">*</span></label>
                        <input type="text" id="unit-kode" name="kode" required class="{{ $input }}" placeholder="Contoh: B-0502">
                    </div>
                    <div>
                        <label for="unit-nama" class="{{ $label }}">Nama Unit <span class="text-red-500">*</span></label>
                        <input type="text" id="unit-nama" name="nama" required class="{{ $input }}" placeholder="Tower B - 0502">
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="unit-tipe" class="{{ $label }}">Tipe <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select id="unit-tipe" name="tipe" required class="{{ $input }} appearance-none pr-10">
                                <option value="" disabled selected>Pilih tipe</option>
                                <option value="Studio">Studio</option>
                                <option value="1BR">1BR</option>
                                <option value="2BR">2BR</option>
                                <option value="3BR">3BR</option>
                                <option value="Ruko">Ruko</option>
                            </select>
                            <span class="{{ $chevron }}">expand_more</span>
                        </div>
                    </div>
                    <div>
                        <label for="unit-lantai" class="{{ $label }}">Lantai <span class="text-red-500">*</span></label>
                        <input type="text" id="unit-lantai" name="lantai" required class="{{ $input }}" placeholder="Contoh: Lt. 5">
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="unit-luas" class="{{ $label }}">Luas <span class="text-red-500">*</span></label>
                        <input type="text" id="unit-luas" name="luas" required class="{{ $input }}" placeholder="Contoh: 54 m²">
                    </div>
                    <div>
                        <label for="unit-harga" class="{{ $label }}">Harga Sewa <span class="text-red-500">*</span></label>
                        <input type="text" id="unit-harga" name="harga" required class="{{ $input }}" placeholder="Contoh: Rp 8.000.000">
                    </div>
                </div>

                <div>
                    <label for="unit-status" class="{{ $label }}">Status <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <select id="unit-status" name="status" required class="{{ $input }} appearance-none pr-10">
                            <option value="Tersedia">Tersedia</option>
                            <option value="Tersewa">Tersewa</option>
                            <option value="Dalam Perbaikan">Dalam Perbaikan</option>
                        </select>
                        <span class="{{ $chevron }}">expand_more</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-gray-100 px-6 py-4">
                <button type="button" data-tutup-unit
                        class="h-11 rounded-full bg-gray-100 px-6 text-sm font-semibold text-gray-700 transition hover:bg-gray-200">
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

    <script>
        (() => {
            const modal = document.getElementById('modal-unit');
            const form = document.getElementById('form-unit');
            const methodInput = document.getElementById('form-unit-method');
            const el = (id) => document.getElementById(id);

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

            el('btn-tambah-unit').addEventListener('click', () => {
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
                    el('unit-tipe').value = u.tipe || '';
                    el('unit-lantai').value = u.lantai || '';
                    el('unit-luas').value = u.luas || '';
                    el('unit-harga').value = u.harga || '';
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
