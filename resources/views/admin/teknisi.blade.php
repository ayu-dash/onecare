<x-layout>
    <x-slot:title>{{ $title ?? 'Teknisi' }}</x-slot:title>

    {{-- main container --}}
    <div class="min-h-screen flex flex-col gap-6 px-4 pb-28 sm:pb-6 sm:pl-24">
        {{-- navbar --}}
        <x-navbar></x-navbar>

        {{-- header --}}
        <x-header></x-header>

        {{-- bento grid --}}
        <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <x-stat-card label="Total Teknisi" value="12" icon="engineering" icon-class="bg-primary-50 text-primary" />
            <x-stat-card label="Tersedia" value="5" icon="person_check" icon-class="bg-emerald-50 text-emerald-600" />
            <x-stat-card label="Bertugas" value="6" icon="handyman" icon-class="bg-amber-100 text-amber-600" />
            <x-stat-card label="Nonaktif" value="1" icon="person_off" icon-class="bg-neutral-100 text-neutral-500" />

            {{-- ================= KELOLA TEKNISI ================= --}}
            @php
                $teknisi = [
                    ['id' => 1, 'nama' => 'Hendra Kurniawan', 'email' => 'hendra.k@onecare.id', 'hp' => '+62 812-1100-2201', 'keahlian' => 'AC & Pendingin',        'status' => 'Tersedia', 'aktif' => 1, 'selesai' => 52, 'foto' => null],
                    ['id' => 2, 'nama' => 'Rizky Pratama',    'email' => 'rizky.p@onecare.id',  'hp' => '+62 813-2200-3302', 'keahlian' => 'Kelistrikan',           'status' => 'Bertugas', 'aktif' => 3, 'selesai' => 41, 'foto' => null],
                    ['id' => 3, 'nama' => 'Bambang Sudiro',   'email' => 'bambang.s@onecare.id','hp' => '+62 811-3300-4403', 'keahlian' => 'Plumbing & Sanitasi',   'status' => 'Bertugas', 'aktif' => 2, 'selesai' => 45, 'foto' => null],
                    ['id' => 4, 'nama' => 'Dimas Wahyudi',    'email' => 'dimas.w@onecare.id',  'hp' => '+62 815-4400-5504', 'keahlian' => 'Struktural & Fasilitas','status' => 'Tersedia', 'aktif' => 0, 'selesai' => 29, 'foto' => null],
                    ['id' => 5, 'nama' => 'Agus Santoso',     'email' => 'agus.s@onecare.id',   'hp' => '+62 816-5500-6605', 'keahlian' => 'AC & Pendingin',        'status' => 'Bertugas', 'aktif' => 2, 'selesai' => 37, 'foto' => null],
                    ['id' => 6, 'nama' => 'Fajar Nugroho',    'email' => 'fajar.n@onecare.id',  'hp' => '+62 817-6600-7706', 'keahlian' => 'Kelistrikan',           'status' => 'Nonaktif', 'aktif' => 0, 'selesai' => 18, 'foto' => null],
                ];

                $statusClass = [
                    'Tersedia' => 'bg-emerald-50 text-emerald-700',
                    'Bertugas' => 'bg-amber-100 text-amber-700',
                    'Nonaktif' => 'bg-gray-100 text-gray-500',
                ];

                $selectClass = 'h-11 w-full appearance-none rounded-full bg-gray-100 pl-4 pr-10 text-sm font-medium text-gray-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30';
                $chevron     = 'material-symbols-outlined pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[18px]! text-gray-400';
                $aksiBtn     = 'grid size-8 place-items-center rounded-full transition';

                $label     = 'mb-1.5 block text-xs font-medium text-gray-700';
                $input     = 'h-11 w-full rounded-xl bg-gray-100 px-4 text-sm text-gray-800 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30';
                $fieldWrap = 'relative';
                $fieldIcon = 'material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-[18px]! text-gray-400';
                $inputIcon = 'h-11 w-full rounded-xl bg-gray-100 pl-10 pr-4 text-sm text-gray-800 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30';
            @endphp

            <div class="card shadow-sm col-span-full">
                <div class="flex flex-wrap items-center gap-3">
                    <div class="w-full">
                        <h2 class="text-xl font-bold">Kelola Teknisi</h2>
                    </div>

                    <form method="GET" class="flex w-full flex-wrap items-center gap-3">
                        <label class="relative min-w-0 basis-full lg:basis-0 lg:flex-1">
                            <span class="material-symbols-outlined pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[20px]! text-gray-400">search</span>
                            <input type="search" name="q" value="{{ request('q') }}"
                                   placeholder="Cari nama, email, atau keahlian..."
                                   class="h-11 w-full rounded-full bg-gray-100 pl-11 pr-4 text-sm placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30">
                        </label>

                        <div class="relative w-full sm:w-auto sm:flex-1 lg:flex-none lg:w-48">
                            <select name="keahlian" class="{{ $selectClass }}">
                                <option value="">Semua Keahlian</option>
                                <option value="ac" @selected(request('keahlian') === 'ac')>AC & Pendingin</option>
                                <option value="listrik" @selected(request('keahlian') === 'listrik')>Kelistrikan</option>
                                <option value="plumbing" @selected(request('keahlian') === 'plumbing')>Plumbing & Sanitasi</option>
                                <option value="struktural" @selected(request('keahlian') === 'struktural')>Struktural & Fasilitas</option>
                            </select>
                            <span class="{{ $chevron }}">expand_more</span>
                        </div>

                        <div class="relative w-full sm:w-auto sm:flex-1 lg:flex-none lg:w-40">
                            <select name="status" class="{{ $selectClass }}">
                                <option value="">Semua Status</option>
                                <option value="tersedia" @selected(request('status') === 'tersedia')>Tersedia</option>
                                <option value="bertugas" @selected(request('status') === 'bertugas')>Bertugas</option>
                                <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
                            </select>
                            <span class="{{ $chevron }}">expand_more</span>
                        </div>

                        <button type="button" id="btn-tambah-teknisi"
                                class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-full bg-tertiary px-5 text-sm font-semibold text-white transition hover:opacity-90 sm:w-auto">
                            <span class="material-symbols-outlined text-[18px]!">person_add</span> Tambah Teknisi
                        </button>
                    </form>
                </div>

                <x-data-table min-width="min-w-[920px]" class="mt-6">
                    <x-slot:head>
                        <th class="table-th">Teknisi</th>
                        <th class="table-th">Keahlian</th>
                        <th class="table-th">Tugas Aktif</th>
                        <th class="table-th">Selesai</th>
                        <th class="table-th">Status</th>
                        <th class="table-th w-px text-right">Aksi</th>
                    </x-slot:head>

                    @foreach ($teknisi as $t)
                        @php
                            $payload = [
                                'nama' => $t['nama'],
                                'email' => $t['email'],
                                'hp' => $t['hp'],
                                'keahlian' => $t['keahlian'],
                                'status' => $t['status'],
                                'update_url' => '#',
                            ];
                        @endphp
                        <tr class="transition hover:bg-gray-50 {{ $t['status'] === 'Nonaktif' ? 'opacity-60' : '' }}">
                            <td class="table-td">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $t['foto'] ?? 'https://api.dicebear.com/9.x/initials/svg?seed=' . urlencode($t['nama']) }}"
                                         alt="{{ $t['nama'] }}"
                                         class="size-10 shrink-0 rounded-full bg-gray-200 object-cover">
                                    <div class="min-w-0">
                                        <p class="whitespace-nowrap text-sm font-bold">{{ $t['nama'] }}</p>
                                        <p class="text-[11px] text-gray-500">{{ $t['email'] }}</p>
                                        <p class="text-[11px] text-gray-400">{{ $t['hp'] }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="table-td">{{ $t['keahlian'] }}</td>
                            <td class="table-td">{{ $t['aktif'] }} tugas</td>
                            <td class="table-td">{{ $t['selesai'] }} keluhan</td>
                            <td class="table-td whitespace-nowrap">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $statusClass[$t['status']] ?? 'bg-gray-100 text-gray-500' }}">
                                    {{ $t['status'] }}
                                </span>
                            </td>
                            <td class="table-td">
                                <div class="flex items-center justify-end gap-1">
                                    <button type="button" data-edit-teknisi data-teknisi="{{ json_encode($payload) }}"
                                            class="{{ $aksiBtn }} text-primary hover:bg-primary-50" aria-label="Ubah">
                                        <span class="material-symbols-outlined text-[18px]!">edit</span>
                                    </button>
                                    <button type="button"
                                            data-delete-teknisi
                                            data-delete-name="{{ $t['nama'] }}"
                                            data-delete-url="#"
                                            class="{{ $aksiBtn }} text-red-500 hover:bg-red-50" aria-label="Hapus">
                                        <span class="material-symbols-outlined text-[18px]!">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                    <x-slot:footer>
                        <x-pagination from="1" to="6" total="12" label="teknisi">
                            <button type="button" disabled class="grid size-9 place-items-center rounded-full bg-gray-100 text-gray-400 disabled:cursor-not-allowed" aria-label="Sebelumnya">
                                <span class="material-symbols-outlined text-[20px]">chevron_left</span>
                            </button>
                            <a href="#" class="grid size-9 place-items-center rounded-full bg-gray-900 text-sm font-semibold text-white" aria-current="page">1</a>
                            <a href="#" class="grid size-9 place-items-center rounded-full text-sm font-medium text-gray-700 transition hover:bg-gray-100">2</a>
                            <a href="#" class="grid size-9 place-items-center rounded-full bg-gray-100 text-gray-600 transition hover:bg-gray-200" aria-label="Berikutnya">
                                <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                            </a>
                        </x-pagination>
                    </x-slot:footer>
                </x-data-table>
            </div>
        </section>
    </div>

    {{-- ================= MODAL TAMBAH / EDIT TEKNISI ================= --}}
    <dialog id="modal-teknisi"
            class="m-auto w-[calc(100%-2rem)] max-w-xl overflow-hidden rounded-3xl bg-white p-0 shadow-2xl backdrop:bg-black/40 backdrop:backdrop-blur-sm">
        <form method="POST" action="#" id="form-teknisi" data-store-action="#" class="flex max-h-[90vh] flex-col">
            @csrf
            <input type="hidden" name="_method" value="PUT" id="form-teknisi-method" disabled>

            <div class="flex items-center gap-4 border-b border-gray-100 px-6 py-5">
                <div class="grid size-12 shrink-0 place-items-center rounded-full bg-primary-50 text-primary">
                    <span class="material-symbols-outlined" id="modal-teknisi-ikon">person_add</span>
                </div>
                <div class="min-w-0 flex-1">
                    <h3 class="text-lg font-bold" id="modal-teknisi-judul">Tambah Teknisi Baru</h3>
                    <p class="text-xs text-gray-500" id="modal-teknisi-sub">Daftarkan teknisi baru ke dalam sistem</p>
                </div>
                <button type="button" data-tutup-teknisi
                        class="grid size-9 shrink-0 place-items-center rounded-full bg-gray-100 text-gray-500 transition hover:bg-gray-200"
                        aria-label="Tutup">
                    <span class="material-symbols-outlined text-[20px]!">close</span>
                </button>
            </div>

            <div class="flex-1 space-y-4 overflow-y-auto px-6 py-5">
                <div>
                    <label for="teknisi-nama" class="{{ $label }}">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" id="teknisi-nama" name="nama" required class="{{ $input }}" placeholder="Nama lengkap teknisi">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="teknisi-email" class="{{ $label }}">Email <span class="text-red-500">*</span></label>
                        <div class="{{ $fieldWrap }}">
                            <span class="{{ $fieldIcon }}">mail</span>
                            <input type="email" id="teknisi-email" name="email" required class="{{ $inputIcon }}" placeholder="nama@onecare.id">
                        </div>
                    </div>
                    <div>
                        <label for="teknisi-hp" class="{{ $label }}">Nomor HP <span class="text-red-500">*</span></label>
                        <div class="{{ $fieldWrap }}">
                            <span class="{{ $fieldIcon }}">call</span>
                            <input type="tel" id="teknisi-hp" name="hp" required class="{{ $inputIcon }}" placeholder="0812-0000-0000">
                        </div>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="teknisi-keahlian" class="{{ $label }}">Keahlian <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select id="teknisi-keahlian" name="keahlian" required class="{{ $input }} appearance-none pr-10">
                                <option value="" disabled selected>Pilih keahlian</option>
                                <option value="AC & Pendingin">AC & Pendingin</option>
                                <option value="Kelistrikan">Kelistrikan</option>
                                <option value="Plumbing & Sanitasi">Plumbing & Sanitasi</option>
                                <option value="Struktural & Fasilitas">Struktural & Fasilitas</option>
                            </select>
                            <span class="{{ $chevron }}">expand_more</span>
                        </div>
                    </div>
                    <div>
                        <label for="teknisi-status" class="{{ $label }}">Status <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select id="teknisi-status" name="status" required class="{{ $input }} appearance-none pr-10">
                                <option value="Tersedia">Tersedia</option>
                                <option value="Bertugas">Bertugas</option>
                                <option value="Nonaktif">Nonaktif</option>
                            </select>
                            <span class="{{ $chevron }}">expand_more</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-gray-100 px-6 py-4">
                <button type="button" data-tutup-teknisi
                        class="h-11 rounded-full bg-gray-100 px-6 text-sm font-semibold text-gray-700 transition hover:bg-gray-200">
                    Batal
                </button>
                <button type="submit"
                        class="inline-flex h-11 items-center gap-2 rounded-full bg-tertiary px-6 text-sm font-semibold text-white transition hover:opacity-90">
                    <span class="material-symbols-outlined text-[18px]!" id="submit-teknisi-ikon">check_circle</span>
                    <span id="submit-teknisi-label">Simpan Teknisi</span>
                </button>
            </div>
        </form>
    </dialog>

    <x-modal-delete id="modal-hapus-teknisi" title="Hapus Teknisi" message="Apakah Anda yakin ingin menghapus teknisi ini? Tindakan ini tidak dapat dibatalkan." action="#" />

    <script>
        (() => {
            const modal = document.getElementById('modal-teknisi');
            const form = document.getElementById('form-teknisi');
            const methodInput = document.getElementById('form-teknisi-method');
            const el = (id) => document.getElementById(id);

            const setMode = (mode) => {
                const edit = mode === 'edit';
                el('modal-teknisi-ikon').textContent = edit ? 'edit' : 'person_add';
                el('modal-teknisi-judul').textContent = edit ? 'Ubah Data Teknisi' : 'Tambah Teknisi Baru';
                el('modal-teknisi-sub').textContent = edit ? 'Perbarui informasi teknisi yang dipilih' : 'Daftarkan teknisi baru ke dalam sistem';
                el('submit-teknisi-ikon').textContent = edit ? 'save' : 'check_circle';
                el('submit-teknisi-label').textContent = edit ? 'Simpan Perubahan' : 'Simpan Teknisi';
                methodInput.disabled = !edit;
            };

            const resetForm = () => {
                form.reset();
                form.action = form.dataset.storeAction;
                setMode('tambah');
            };

            el('btn-tambah-teknisi').addEventListener('click', () => {
                resetForm();
                modal.showModal();
            });

            document.querySelectorAll('[data-edit-teknisi]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const t = JSON.parse(btn.dataset.teknisi);
                    resetForm();
                    setMode('edit');
                    form.action = t.update_url || '#';
                    el('teknisi-nama').value = t.nama || '';
                    el('teknisi-email').value = t.email || '';
                    el('teknisi-hp').value = t.hp || '';
                    el('teknisi-keahlian').value = t.keahlian || '';
                    el('teknisi-status').value = t.status || 'Tersedia';
                    modal.showModal();
                });
            });

            modal.querySelectorAll('[data-tutup-teknisi]').forEach((b) => b.addEventListener('click', () => modal.close()));
            modal.addEventListener('click', (e) => { if (e.target === modal) modal.close(); });
            modal.addEventListener('close', resetForm);

            const deleteModal = document.getElementById('modal-hapus-teknisi');
            const deleteForm = document.getElementById('modal-hapus-teknisi-form');
            const deleteMsg = document.getElementById('modal-hapus-teknisi-message');
            document.querySelectorAll('[data-delete-teknisi]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const nama = btn.dataset.deleteName || 'teknisi ini';
                    if (deleteForm) deleteForm.action = btn.dataset.deleteUrl || '#';
                    if (deleteMsg) deleteMsg.textContent = `Apakah Anda yakin ingin menghapus ${nama}? Tindakan ini tidak dapat dibatalkan.`;
                    deleteModal?.showModal();
                });
            });
        })();
    </script>
</x-layout>
