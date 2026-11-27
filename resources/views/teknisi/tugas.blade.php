<x-layout>
    <x-slot:title>{{ $title ?? 'Tugas Saya' }}</x-slot:title>

    <div class="min-h-screen flex flex-col gap-6 px-4 pb-28 sm:pb-6 sm:pl-24">
        <x-teknisi-navbar></x-teknisi-navbar>
        <x-header></x-header>
    
        @php
            $tugas = [
                ['kode' => 'KLH-2026-0012', 'judul' => 'AC kamar utama tidak dingin', 'tenant' => 'Siti Rahmawati', 'unit' => 'Tower B - 0502', 'prioritas' => 'Tinggi', 'status' => 'Diproses', 'tanggal' => '25 Nov 2026'],
                ['kode' => 'KLH-2026-0009', 'judul' => 'Keran wastafel bocor',        'tenant' => 'Dewi Lestari',   'unit' => 'Tower B - 0701', 'prioritas' => 'Sedang', 'status' => 'Menunggu', 'tanggal' => '24 Nov 2026'],
                ['kode' => 'KLH-2026-0008', 'judul' => 'MCB listrik turun berkala',   'tenant' => 'Ahmad Fauzi',    'unit' => 'Tower A - 0811', 'prioritas' => 'Tinggi', 'status' => 'Diproses', 'tanggal' => '23 Nov 2026'],
                ['kode' => 'KLH-2026-0007', 'judul' => 'Lampu koridor mati',          'tenant' => 'Budi Santoso',   'unit' => 'Ruko C-08',      'prioritas' => 'Rendah', 'status' => 'Selesai',  'tanggal' => '22 Nov 2026'],
                ['kode' => 'KLH-2026-0003', 'judul' => 'Pintu balkon sulit dikunci',  'tenant' => 'Kevin Wijaya',   'unit' => 'Tower A - 0310', 'prioritas' => 'Sedang', 'status' => 'Selesai',  'tanggal' => '20 Nov 2026'],
            ];

            $badge = 'inline-flex rounded-full px-2.5 py-1 text-[11px] font-semibold';
            $statusClass = [
                'Menunggu' => 'bg-amber-100 text-amber-700',
                'Diproses' => 'bg-primary-50 text-primary-700',
                'Selesai'  => 'bg-emerald-50 text-emerald-700',
            ];
            $prioritasClass = [
                'Tinggi' => 'bg-red-100 text-red-600',
                'Sedang' => 'bg-amber-100 text-amber-600',
                'Rendah' => 'bg-gray-100 text-gray-500',
            ];
            $selectClass = 'h-11 w-full appearance-none rounded-full bg-gray-100 pl-4 pr-10 text-sm font-medium text-gray-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30';
            $chevron = 'material-symbols-outlined pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[18px]! text-gray-400';
            $input = 'h-11 w-full rounded-xl bg-gray-100 px-4 text-sm text-gray-800 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30';
            $label = 'mb-1.5 block text-xs font-medium text-gray-700';
        @endphp

        <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <x-stat-card label="Total Tugas" value="18" icon="assignment" icon-class="bg-primary-50 text-primary" />
            <x-stat-card label="Menunggu" value="3" icon="hourglass_top" icon-class="bg-amber-100 text-amber-600" />
            <x-stat-card label="Diproses" value="4" icon="engineering" icon-class="bg-blue-50 text-blue-600" />
            <x-stat-card label="Selesai" value="11" icon="task_alt" icon-class="bg-emerald-50 text-emerald-600" />
        </section>

        <section class="card shadow-sm">
            <div class="flex flex-wrap items-center gap-3">
                <div class="w-full">
                    <h2 class="text-xl font-bold">Daftar Tugas</h2>
                    <p class="text-sm text-gray-500">Lihat dan perbarui status tugas perbaikan Anda.</p>
                </div>

                <form method="GET" class="flex w-full flex-wrap items-center gap-3">
                    <label class="relative min-w-0 basis-full lg:basis-0 lg:flex-1">
                        <span class="material-symbols-outlined pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[20px]! text-gray-400">search</span>
                        <input type="search" name="q" value="{{ request('q') }}"
                               placeholder="Cari kode, judul, tenant, atau unit..."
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

            <x-data-table min-width="min-w-[920px]" class="mt-6">
                <x-slot:head>
                    <th class="table-th">Kode</th>
                    <th class="table-th">Judul Keluhan</th>
                    <th class="table-th">Tenant / Unit</th>
                    <th class="table-th">Tanggal</th>
                    <th class="table-th">Prioritas</th>
                    <th class="table-th">Status</th>
                    <th class="table-th w-px text-right">Aksi</th>
                </x-slot:head>

                @foreach ($tugas as $t)
                    @php
                        $payload = [
                            'kode' => $t['kode'],
                            'judul' => $t['judul'],
                            'status' => $t['status'],
                            'catatan' => '',
                            'update_url' => '#',
                        ];
                    @endphp
                    <tr class="transition hover:bg-gray-50">
                        <td class="table-td font-mono text-xs text-gray-500">{{ $t['kode'] }}</td>
                        <td class="table-td max-w-[240px]">
                            <p class="truncate font-medium" title="{{ $t['judul'] }}">{{ $t['judul'] }}</p>
                        </td>
                        <td class="table-td">
                            <p class="font-medium text-gray-800">{{ $t['tenant'] }}</p>
                            <p class="text-[11px] text-gray-400">{{ $t['unit'] }}</p>
                        </td>
                        <td class="table-td text-gray-500">{{ $t['tanggal'] }}</td>
                        <td class="table-td">
                            <span class="{{ $badge }} {{ $prioritasClass[$t['prioritas']] ?? 'bg-gray-100 text-gray-500' }}">{{ $t['prioritas'] }}</span>
                        </td>
                        <td class="table-td">
                            <span class="{{ $badge }} {{ $statusClass[$t['status']] ?? 'bg-gray-100 text-gray-500' }}">{{ $t['status'] }}</span>
                        </td>
                        <td class="table-td">
                            <div class="flex items-center justify-end gap-1">
                                <button type="button" data-update-tugas='@json($payload)'
                                        class="grid size-8 place-items-center rounded-full text-primary transition hover:bg-primary-50" aria-label="Perbarui status">
                                    <span class="material-symbols-outlined text-[18px]!">edit_note</span>
                                </button>
                                <a href="#" class="grid size-8 place-items-center rounded-full text-gray-500 transition hover:bg-gray-100" aria-label="Lihat detail">
                                    <span class="material-symbols-outlined text-[18px]!">visibility</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach

                <x-slot:footer>
                    <x-pagination from="1" to="5" total="18" label="tugas">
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

    {{-- ================= MODAL UPDATE STATUS TUGAS ================= --}}
    <dialog id="modal-update-tugas"
            class="m-auto w-[calc(100%-2rem)] max-w-lg overflow-hidden rounded-3xl bg-white p-0 shadow-2xl backdrop:bg-black/40 backdrop:backdrop-blur-sm">
        <form method="POST" action="#" id="form-update-tugas" class="flex max-h-[90vh] flex-col">
            @csrf
            @method('PUT')

            <div class="flex items-center gap-4 border-b border-gray-100 px-6 py-5">
                <div class="grid size-12 shrink-0 place-items-center rounded-full bg-primary-50 text-primary">
                    <span class="material-symbols-outlined">edit_note</span>
                </div>
                <div class="min-w-0 flex-1">
                    <h3 class="text-lg font-bold">Perbarui Status Tugas</h3>
                    <p id="update-tugas-sub" class="text-xs text-gray-500">Perbarui progres penanganan keluhan</p>
                </div>
                <button type="button" data-close-update
                        class="grid size-9 shrink-0 place-items-center rounded-full bg-gray-100 text-gray-500 transition hover:bg-gray-200" aria-label="Tutup">
                    <span class="material-symbols-outlined text-[20px]!">close</span>
                </button>
            </div>

            <div class="flex-1 space-y-4 overflow-y-auto px-6 py-5">
                <div>
                    <label for="update-status" class="{{ $label }}">Status <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <select id="update-status" name="status" required class="{{ $input }} appearance-none pr-10">
                            <option value="Menunggu">Menunggu</option>
                            <option value="Diproses">Diproses</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                        <span class="{{ $chevron }}">expand_more</span>
                    </div>
                </div>

                <div>
                    <label for="update-catatan" class="{{ $label }}">Catatan Penanganan <span class="font-normal text-gray-400">(Opsional)</span></label>
                    <textarea id="update-catatan" name="catatan" rows="4"
                              class="w-full rounded-xl bg-gray-100 px-4 py-3 text-sm text-gray-800 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30"
                              placeholder="Contoh: Komponen diganti, menunggu pengecekan ulang..."></textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-gray-100 px-6 py-4">
                <button type="button" data-close-update
                        class="h-11 rounded-full bg-gray-100 px-6 text-sm font-semibold text-gray-700 transition hover:bg-gray-200">
                    Batal
                </button>
                <button type="submit"
                        class="inline-flex h-11 items-center gap-2 rounded-full bg-tertiary px-6 text-sm font-semibold text-white transition hover:opacity-90">
                    <span class="material-symbols-outlined text-[18px]!">save</span> Simpan Status
                </button>
            </div>
        </form>
    </dialog>

    <script>
        (() => {
            const modal = document.getElementById('modal-update-tugas');
            const form = document.getElementById('form-update-tugas');
            const sub = document.getElementById('update-tugas-sub');
            document.querySelectorAll('[data-update-tugas]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const t = JSON.parse(btn.dataset.updateTugas);
                    form.action = t.update_url || '#';
                    document.getElementById('update-status').value = t.status || 'Menunggu';
                    document.getElementById('update-catatan').value = t.catatan || '';
                    if (sub) sub.textContent = `${t.kode} — ${t.judul}`;
                    modal.showModal();
                });
            });
            modal?.querySelectorAll('[data-close-update]').forEach((b) => b.addEventListener('click', () => modal.close()));
            modal?.addEventListener('click', (e) => { if (e.target === modal) modal.close(); });
        })();
    </script>
</x-layout>
