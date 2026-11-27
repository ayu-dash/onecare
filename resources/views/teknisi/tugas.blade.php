<x-layout>
    <x-slot:title>{{ $title ?? 'Onecare' }}</x-slot:title>

    <x-page role="teknisi">
    
        @php
            $tugas = [
                ['kode' => 'KLH-2026-0012', 'judul' => 'AC kamar utama tidak dingin', 'kategori' => 'AC & Sirkulasi', 'tenant' => 'Siti Rahmawati', 'unit' => 'Tower B - 0502', 'prioritas' => 'Tinggi', 'status' => 'Diproses', 'tanggal' => '25 Nov 2026'],
                ['kode' => 'KLH-2026-0009', 'judul' => 'Keran wastafel bocor',        'kategori' => 'Plumbing',       'tenant' => 'Dewi Lestari',   'unit' => 'Tower B - 0701', 'prioritas' => 'Sedang', 'status' => 'Menunggu', 'tanggal' => '24 Nov 2026'],
                ['kode' => 'KLH-2026-0008', 'judul' => 'MCB listrik turun berkala',   'kategori' => 'Kelistrikan',    'tenant' => 'Ahmad Fauzi',    'unit' => 'Tower A - 0811', 'prioritas' => 'Tinggi', 'status' => 'Diproses', 'tanggal' => '23 Nov 2026'],
                ['kode' => 'KLH-2026-0007', 'judul' => 'Lampu koridor mati',          'kategori' => 'Kelistrikan',    'tenant' => 'Budi Santoso',   'unit' => 'Ruko C-08',      'prioritas' => 'Rendah', 'status' => 'Selesai',  'tanggal' => '22 Nov 2026'],
                ['kode' => 'KLH-2026-0003', 'judul' => 'Pintu balkon sulit dikunci',  'kategori' => 'Fasilitas',      'tenant' => 'Kevin Wijaya',   'unit' => 'Tower A - 0310', 'prioritas' => 'Sedang', 'status' => 'Selesai',  'tanggal' => '20 Nov 2026'],
            ];

        @endphp

        <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <x-stat-card label="Total Tugas" value="18" icon="assignment" icon-class="bg-primary-50 text-primary" />
            <x-stat-card label="Menunggu" value="3" icon="hourglass_top" icon-class="bg-warning-100 text-warning-600" />
            <x-stat-card label="Diproses" value="4" icon="engineering" icon-class="bg-info-50 text-info-600" />
            <x-stat-card label="Selesai" value="11" icon="task_alt" icon-class="bg-success-50 text-success-700" />
        </section>

        <section class="card shadow-sm">
            <div class="flex flex-wrap items-center gap-3">
                <div class="w-full">
                    <h2 class="text-xl font-bold">Daftar Tugas</h2>
                    <p class="text-sm text-neutral-500">Lihat dan perbarui status tugas perbaikan Anda.</p>
                </div>

                <form method="GET" class="flex w-full flex-wrap items-center gap-3">
                    <label class="relative min-w-0 basis-full lg:basis-0 lg:flex-1">
                        <span class="material-symbols-outlined pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[20px]! text-neutral-400">search</span>
                        <input type="search" name="q" value="{{ request('q') }}"
                               placeholder="Cari kode, judul, tenant, atau unit..."
                               class="h-11 w-full rounded-full bg-neutral-100 pl-11 pr-4 text-sm placeholder:text-neutral-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30">
                    </label>

                    <div class="relative w-full sm:w-auto sm:flex-1 lg:flex-none lg:w-44">
                        <select name="status" class="select-filter">
                            <option value="">Semua Status</option>
                            <option value="menunggu" @selected(request('status') === 'menunggu')>Menunggu</option>
                            <option value="diproses" @selected(request('status') === 'diproses')>Diproses</option>
                            <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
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

            <x-data-table min-width="min-w-[1020px]" class="mt-6">
                <x-slot:head>
                    <th class="table-th">Kode</th>
                    <th class="table-th">Judul Keluhan</th>
                    <th class="table-th">Kategori</th>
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
                    <tr class="transition hover:bg-neutral-50">
                        <td class="table-td font-mono text-xs text-neutral-500">{{ $t['kode'] }}</td>
                        <td class="table-td max-w-60">
                            <p class="truncate font-medium" title="{{ $t['judul'] }}">{{ $t['judul'] }}</p>
                        </td>
                        <td class="table-td">{{ $t['kategori'] }}</td>
                        <td class="table-td">
                            <p class="font-medium text-secondary">{{ $t['tenant'] }}</p>
                            <p class="text-[11px] text-neutral-400">{{ $t['unit'] }}</p>
                        </td>
                        <td class="table-td text-neutral-500">{{ $t['tanggal'] }}</td>
                        <td class="table-td">
                            <x-badge type="prioritas" :value="$t['prioritas']" />
                        </td>
                        <td class="table-td">
                            <x-badge type="status" :value="$t['status']" />
                        </td>
                        <td class="table-td">
                            <div class="flex items-center justify-end gap-1">
                                <button type="button" data-update-tugas='@json($payload)'
                                        class="grid size-8 place-items-center rounded-full text-primary transition hover:bg-primary-50" aria-label="Perbarui status">
                                    <span class="material-symbols-outlined text-[18px]!">edit_note</span>
                                </button>
                                <a href="{{ route('teknisi.tugas.show', $t['kode']) }}" class="grid size-8 place-items-center rounded-full text-neutral-500 transition hover:bg-neutral-100" aria-label="Lihat detail">
                                    <span class="material-symbols-outlined text-[18px]!">visibility</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach

                <x-slot:footer>
                    <x-pagination from="1" to="5" total="18" label="tugas">
                        <button type="button" disabled class="grid size-9 place-items-center rounded-full bg-neutral-100 text-neutral-400 disabled:cursor-not-allowed" aria-label="Sebelumnya">
                            <span class="material-symbols-outlined text-[20px]">chevron_left</span>
                        </button>
                        <a href="#" class="grid size-9 place-items-center rounded-full bg-secondary text-sm font-semibold text-white" aria-current="page">1</a>
                        <a href="#" class="grid size-9 place-items-center rounded-full text-sm font-medium text-secondary transition hover:bg-neutral-100">2</a>
                        <a href="#" class="grid size-9 place-items-center rounded-full text-sm font-medium text-secondary transition hover:bg-neutral-100">3</a>
                        <a href="#" class="grid size-9 place-items-center rounded-full bg-neutral-100 text-neutral-600 transition hover:bg-neutral-200" aria-label="Berikutnya">
                            <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                        </a>
                    </x-pagination>
                </x-slot:footer>
            </x-data-table>
        </section>
    </x-page>

    <x-modal-update-status
        id="modal-update-tugas"
        form-id="form-update-tugas"
        subtitle-id="update-tugas-sub"
        status-id="update-status"
        note-id="update-catatan"
    />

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
