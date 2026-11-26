<x-layout>
    <x-slot:title>{{ $title ?? 'Keluhan Saya' }}</x-slot:title>

    <div class="min-h-screen flex flex-col gap-6 px-4 pb-28 sm:pb-6 sm:pl-24">
        <x-tenant-navbar></x-tenant-navbar>
        <x-header></x-header>
        
        <header class="flex flex-col gap-4 pt-6 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm text-gray-500">Kelola laporan kendala unit Anda</p>
                <h1 class="text-2xl font-semibold leading-tight text-gray-900">Keluhan Saya</h1>
            </div>
            <button type="button" onclick="document.getElementById('modal-buat-keluhan').showModal()"
                    class="inline-flex h-11 items-center justify-center gap-2 rounded-full bg-tertiary px-5 text-sm font-semibold text-white transition hover:opacity-90">
                <span class="material-symbols-outlined text-[18px]!">add</span> Buat Keluhan
            </button>
        </header>

        @php
            $keluhan = [
                ['kode' => 'KLH-2026-0012', 'judul' => 'AC kamar utama tidak dingin',       'kategori' => 'AC & Sirkulasi', 'tanggal' => '25 Nov 2026', 'status' => 'Menunggu', 'prioritas' => 'Tinggi'],
                ['kode' => 'KLH-2026-0009', 'judul' => 'Keran wastafel bocor',              'kategori' => 'Plumbing',       'tanggal' => '20 Nov 2026', 'status' => 'Diproses', 'prioritas' => 'Sedang'],
                ['kode' => 'KLH-2026-0007', 'judul' => 'Lampu koridor mati',                'kategori' => 'Kelistrikan',    'tanggal' => '18 Nov 2026', 'status' => 'Selesai',  'prioritas' => 'Rendah'],
                ['kode' => 'KLH-2026-0003', 'judul' => 'Pintu balkon sulit dikunci',        'kategori' => 'Fasilitas',      'tanggal' => '12 Nov 2026', 'status' => 'Selesai',  'prioritas' => 'Sedang'],
                ['kode' => 'KLH-2026-0001', 'judul' => 'Rembesan air plafon kamar tidur',   'kategori' => 'Struktural',     'tanggal' => '05 Nov 2026', 'status' => 'Selesai',  'prioritas' => 'Tinggi'],
            ];

            $statusClass = [
                'Menunggu' => 'bg-amber-100 text-amber-700',
                'Diproses' => 'bg-primary-50 text-primary-700',
                'Selesai'  => 'bg-emerald-50 text-emerald-700',
                'Ditolak'  => 'bg-red-100 text-red-600',
            ];
            $prioritasClass = [
                'Tinggi' => 'bg-red-100 text-red-600',
                'Sedang' => 'bg-amber-100 text-amber-600',
                'Rendah' => 'bg-gray-100 text-gray-500',
            ];
            $badge = 'inline-flex rounded-full px-2.5 py-1 text-[11px] font-semibold';
            $selectClass = 'h-11 w-full appearance-none rounded-full bg-gray-100 pl-4 pr-10 text-sm font-medium text-gray-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30';
            $chevron = 'material-symbols-outlined pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[18px]! text-gray-400';
            $input = 'h-11 w-full rounded-xl bg-gray-100 px-4 text-sm text-gray-800 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30';
            $label = 'mb-1.5 block text-xs font-medium text-gray-700';
        @endphp

        <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <x-stat-card label="Total Keluhan" value="12" icon="assignment" icon-class="bg-primary-50 text-primary" />
            <x-stat-card label="Menunggu" value="2" icon="hourglass_top" icon-class="bg-amber-100 text-amber-600" />
            <x-stat-card label="Diproses" value="3" icon="engineering" icon-class="bg-blue-50 text-blue-600" />
            <x-stat-card label="Selesai" value="7" icon="task_alt" icon-class="bg-emerald-50 text-emerald-600" />
        </section>

        <section class="card shadow-sm">
            <div class="flex flex-wrap items-center gap-3">
                <div class="w-full">
                    <h2 class="text-xl font-bold">Daftar Keluhan</h2>
                    <p class="text-sm text-gray-500">Pantau status semua keluhan yang Anda ajukan.</p>
                </div>

                <form method="GET" class="flex w-full flex-wrap items-center gap-3">
                    <label class="relative min-w-0 basis-full lg:basis-0 lg:flex-1">
                        <span class="material-symbols-outlined pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[20px]! text-gray-400">search</span>
                        <input type="search" name="q" value="{{ request('q') }}"
                               placeholder="Cari kode atau judul keluhan..."
                               class="h-11 w-full rounded-full bg-gray-100 pl-11 pr-4 text-sm placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30">
                    </label>

                    <div class="relative w-full sm:w-auto sm:flex-1 lg:flex-none lg:w-44">
                        <select name="status" class="{{ $selectClass }}">
                            <option value="">Semua Status</option>
                            <option value="menunggu" @selected(request('status') === 'menunggu')>Menunggu</option>
                            <option value="diproses" @selected(request('status') === 'diproses')>Diproses</option>
                            <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
                        </select>
                        <span class="{{ $chevron }}">expand_more</span>
                    </div>

                    <div class="relative w-full sm:w-auto sm:flex-1 lg:flex-none lg:w-44">
                        <select name="prioritas" class="{{ $selectClass }}">
                            <option value="">Semua Prioritas</option>
                            <option value="tinggi" @selected(request('prioritas') === 'tinggi')>Tinggi</option>
                            <option value="sedang" @selected(request('prioritas') === 'sedang')>Sedang</option>
                            <option value="rendah" @selected(request('prioritas') === 'rendah')>Rendah</option>
                        </select>
                        <span class="{{ $chevron }}">expand_more</span>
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

                @foreach ($keluhan as $k)
                    @php
                        $payload = [
                            'kode' => $k['kode'],
                            'judul' => $k['judul'],
                            'kategori' => $k['kategori'],
                            'prioritas' => $k['prioritas'],
                            'deskripsi' => $k['judul'],
                            'update_url' => '#',
                        ];
                    @endphp
                    <tr class="transition hover:bg-gray-50">
                        <td class="table-td font-mono text-xs text-gray-500">{{ $k['kode'] }}</td>
                        <td class="table-td max-w-[260px]">
                            <p class="truncate font-medium" title="{{ $k['judul'] }}">{{ $k['judul'] }}</p>
                        </td>
                        <td class="table-td">{{ $k['kategori'] }}</td>
                        <td class="table-td text-gray-500">{{ $k['tanggal'] }}</td>
                        <td class="table-td">
                            <span class="{{ $badge }} {{ $prioritasClass[$k['prioritas']] ?? 'bg-gray-100 text-gray-500' }}">{{ $k['prioritas'] }}</span>
                        </td>
                        <td class="table-td">
                            <span class="{{ $badge }} {{ $statusClass[$k['status']] ?? 'bg-gray-100 text-gray-500' }}">{{ $k['status'] }}</span>
                        </td>
                        <td class="table-td">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('tenant.keluhan.show', $k['kode']) }}" class="grid size-8 place-items-center rounded-full text-gray-500 transition hover:bg-gray-100" aria-label="Lihat detail">
                                    <span class="material-symbols-outlined text-[18px]!">visibility</span>
                                </a>
                                <button type="button" data-edit-keluhan='@json($payload)'
                                        class="grid size-8 place-items-center rounded-full text-primary transition hover:bg-primary-50" aria-label="Ubah">
                                    <span class="material-symbols-outlined text-[18px]!">edit</span>
                                </button>
                                <button type="button" data-delete-keluhan data-delete-name="{{ $k['judul'] }}" data-delete-url="#"
                                        class="grid size-8 place-items-center rounded-full text-red-500 transition hover:bg-red-50" aria-label="Hapus">
                                    <span class="material-symbols-outlined text-[18px]!">delete</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach

                <x-slot:footer>
                    <x-pagination from="1" to="5" total="12" label="keluhan">
                        <button type="button" disabled class="grid size-9 place-items-center rounded-full bg-gray-100 text-gray-400 disabled:cursor-not-allowed" aria-label="Sebelumnya">
                            <span class="material-symbols-outlined text-[20px]">chevron_left</span>
                        </button>
                        <a href="#" class="grid size-9 place-items-center rounded-full bg-gray-900 text-sm font-semibold text-white" aria-current="page">1</a>
                        <a href="#" class="grid size-9 place-items-center rounded-full text-sm font-medium text-gray-700 transition hover:bg-gray-100">2</a>
                        <a href="#" class="grid size-9 place-items-center rounded-full text-sm font-medium text-gray-700 transition hover:bg-gray-100">3</a>
                        <a href="#" class="grid size-9 place-items-center rounded-full bg-gray-100 text-gray-600 transition hover:bg-gray-200" aria-label="Berikutnya">
                            <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                        </a>
                    </x-pagination>
                </x-slot:footer>
            </x-data-table>
        </section>
    </div>

    <x-modal-buat-keluhan />

    {{-- ================= MODAL EDIT KELUHAN ================= --}}
    <dialog id="modal-edit-keluhan"
            class="m-auto w-[calc(100%-2rem)] max-w-xl overflow-hidden rounded-3xl bg-white p-0 shadow-2xl backdrop:bg-black/40 backdrop:backdrop-blur-sm">
        <form method="POST" action="#" id="form-edit-keluhan" enctype="multipart/form-data" class="flex max-h-[90vh] flex-col">
            @csrf
            @method('PUT')

            <div class="flex items-center gap-4 border-b border-gray-100 px-6 py-5">
                <div class="grid size-12 shrink-0 place-items-center rounded-full bg-primary-50 text-primary">
                    <span class="material-symbols-outlined">edit</span>
                </div>
                <div class="min-w-0 flex-1">
                    <h3 class="text-lg font-bold">Edit Keluhan</h3>
                    <p class="text-xs text-gray-500">Perbarui informasi keluhan Anda</p>
                </div>
                <button type="button" data-close-edit
                        class="grid size-9 shrink-0 place-items-center rounded-full bg-gray-100 text-gray-500 transition hover:bg-gray-200" aria-label="Tutup">
                    <span class="material-symbols-outlined text-[20px]!">close</span>
                </button>
            </div>

            <div class="flex-1 space-y-4 overflow-y-auto px-6 py-5">
                <div>
                    <label for="edit-keluhan-judul" class="{{ $label }}">Judul Keluhan <span class="text-red-500">*</span></label>
                    <input type="text" id="edit-keluhan-judul" name="judul" required class="{{ $input }}">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="edit-keluhan-kategori" class="{{ $label }}">Kategori <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select id="edit-keluhan-kategori" name="kategori" required class="{{ $input }} appearance-none pr-10">
                                <option value="AC & Sirkulasi">AC & Sirkulasi</option>
                                <option value="Plumbing">Plumbing</option>
                                <option value="Kelistrikan">Kelistrikan</option>
                                <option value="Fasilitas">Fasilitas</option>
                                <option value="Struktural">Struktural</option>
                            </select>
                            <span class="{{ $chevron }}">expand_more</span>
                        </div>
                    </div>
                    <div>
                        <label for="edit-keluhan-prioritas" class="{{ $label }}">Prioritas <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select id="edit-keluhan-prioritas" name="prioritas" required class="{{ $input }} appearance-none pr-10">
                                <option value="Rendah">Rendah</option>
                                <option value="Sedang">Sedang</option>
                                <option value="Tinggi">Tinggi</option>
                            </select>
                            <span class="{{ $chevron }}">expand_more</span>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="edit-keluhan-deskripsi" class="{{ $label }}">Deskripsi <span class="text-red-500">*</span></label>
                    <textarea id="edit-keluhan-deskripsi" name="deskripsi" rows="4" required
                              class="w-full rounded-xl bg-gray-100 px-4 py-3 text-sm text-gray-800 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30"></textarea>
                </div>

                <div>
                    <label for="edit-keluhan-foto" class="{{ $label }}">Tambah Foto Bukti <span class="font-normal text-gray-400">(Opsional)</span></label>
                    <input type="file" id="edit-keluhan-foto" name="foto[]" multiple accept="image/png,image/jpeg,image/webp"
                           class="block w-full rounded-xl bg-gray-100 px-4 py-2.5 text-sm text-gray-700 file:mr-3 file:rounded-full file:border-0 file:bg-white file:px-4 file:py-2 file:text-xs file:font-semibold file:text-gray-700 hover:file:bg-gray-50">
                    <p class="mt-1 text-[11px] text-gray-400">JPG, PNG, atau WebP. Bisa lebih dari satu foto.</p>
                    <p class="mt-2 text-[11px] text-gray-400">Catatan: penghapusan bukti yang sudah ada perlu dukungan backend (daftar bukti + penanda hapus).</p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-gray-100 px-6 py-4">
                <button type="button" data-close-edit
                        class="h-11 rounded-full bg-gray-100 px-6 text-sm font-semibold text-gray-700 transition hover:bg-gray-200">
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
