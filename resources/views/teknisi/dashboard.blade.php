<x-layout>
    <x-slot:title>{{ $title ?? 'Dashboard Teknisi' }}</x-slot:title>

    <div class="min-h-screen flex flex-col gap-6 px-4 pb-28 sm:pb-6 sm:pl-24">
        <x-teknisi-navbar></x-teknisi-navbar>
        <x-header></x-header>

        @php
            $teknisi = ['nama' => 'Hendra Kurniawan', 'keahlian' => 'AC & Pendingin'];
            $tugas = [
                ['kode' => 'KLH-2026-0012', 'judul' => 'AC kamar utama tidak dingin', 'tenant' => 'Siti Rahmawati', 'unit' => 'Tower B - 0502', 'prioritas' => 'Tinggi', 'status' => 'Diproses', 'tanggal' => '25 Nov 2026'],
                ['kode' => 'KLH-2026-0009', 'judul' => 'Keran wastafel bocor',        'tenant' => 'Dewi Lestari',   'unit' => 'Tower B - 0701', 'prioritas' => 'Sedang', 'status' => 'Menunggu', 'tanggal' => '24 Nov 2026'],
                ['kode' => 'KLH-2026-0007', 'judul' => 'Lampu koridor mati',          'tenant' => 'Budi Santoso',   'unit' => 'Ruko C-08',      'prioritas' => 'Rendah', 'status' => 'Selesai',  'tanggal' => '22 Nov 2026'],
                ['kode' => 'KLH-2026-0003', 'judul' => 'Pintu balkon sulit dikunci',  'tenant' => 'Ahmad Fauzi',    'unit' => 'Tower A - 0811', 'prioritas' => 'Sedang', 'status' => 'Selesai',  'tanggal' => '20 Nov 2026'],
            ];

            // Kinerja bulan ini
            $kinerja = [
                'total'     => 21,        // total tugas bulan ini
                'tepat'     => 18,        // selesai < 4 jam
                'ketepatan' => 92,        // %
                'durasi'    => '1.8 Jam',
                'rating'    => 4.9,
            ];
            // floor => 85% (sesuai desain). Ganti ke round() kalau ingin 86%.
            $sla = (int) floor($kinerja['tepat'] / $kinerja['total'] * 100);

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
        @endphp

        {{-- Statistik --}}
        <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <x-stat-card label="Total Tugas" value="18" icon="assignment" icon-class="bg-primary-50 text-primary" />
            <x-stat-card label="Menunggu" value="3" icon="hourglass_top" icon-class="bg-amber-100 text-amber-600" />
            <x-stat-card label="Diproses" value="4" icon="engineering" icon-class="bg-blue-50 text-blue-600" />
            <x-stat-card label="Selesai" value="11" icon="task_alt" icon-class="bg-emerald-50 text-emerald-600" />
        </section>

        {{-- Konten utama: tabel tugas + kartu kinerja --}}
        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_380px]">

            {{-- Tugas terbaru --}}
            <section class="card min-w-0 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-bold">Tugas Terbaru</h2>
                        <p class="text-sm text-gray-500">Daftar keluhan yang ditugaskan kepada Anda.</p>
                    </div>
                </div>

                <x-data-table min-width="min-w-[860px]" class="mt-6">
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
                                    <a href="{{ route('teknisi.tugas.show', $t['kode']) }}" class="grid size-8 place-items-center rounded-full text-gray-500 transition hover:bg-gray-100" aria-label="Lihat detail">
                                        <span class="material-symbols-outlined text-[18px]!">visibility</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                    <x-slot:footer>
                        <x-pagination from="1" to="4" total="18" label="tugas">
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

            {{-- Penyelesaian Bulan Ini --}}
            <section class="card shadow-sm">
                <h2 class="text-xl font-bold">Penyelesaian Bulan Ini</h2>

                {{-- Gauge SLA --}}
                <div class="relative mx-auto mt-6 w-64"
                     role="img"
                     aria-label="Efisiensi SLA {{ $sla }} persen">
                    <svg viewBox="0 0 200 110" class="w-full" aria-hidden="true">
                        <defs>
                            <linearGradient id="slaGradient" x1="0" y1="0" x2="1" y2="0">
                                <stop offset="0%" stop-color="#7a9a86"/>
                                <stop offset="100%" stop-color="#2d4d3b"/>
                            </linearGradient>
                        </defs>
                        {{-- Track --}}
                        <path d="M 20 100 A 80 80 0 0 1 180 100"
                              fill="none" stroke="#e3ece7" stroke-width="14" stroke-linecap="round"/>
                        {{-- Progress (pathLength=100 => dasharray langsung dalam persen) --}}
                        <path d="M 20 100 A 80 80 0 0 1 180 100"
                              fill="none" stroke="url(#slaGradient)" stroke-width="14" stroke-linecap="round"
                              pathLength="100" stroke-dasharray="{{ $sla }} 100"/>
                    </svg>
                    <div class="absolute inset-x-0 bottom-0 text-center">
                        <p class="text-5xl font-bold leading-none">{{ $sla }}%</p>
                        <p class="mt-1 text-sm text-gray-400">Efisiensi SLA</p>
                    </div>
                </div>

                <p class="mx-auto mt-4 max-w-[16rem] text-center text-sm leading-relaxed text-gray-600">
                    <span class="font-medium text-primary-700">{{ $kinerja['tepat'] }}</span> dari
                    <span class="font-medium text-primary-700">{{ $kinerja['total'] }}</span>
                    tugas diselesaikan tepat waktu (&lt; 4 jam).
                </p>

                <hr class="my-5 border-gray-100">

                {{-- Ketepatan waktu --}}
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-500">Ketepatan Waktu</span>
                    <span class="font-bold">{{ $kinerja['ketepatan'] }}%</span>
                </div>
                <div class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-gray-100"
                     role="progressbar" aria-valuenow="{{ $kinerja['ketepatan'] }}" aria-valuemin="0" aria-valuemax="100"
                     aria-label="Ketepatan waktu">
                    <div class="h-full rounded-full bg-primary-700" style="width: {{ $kinerja['ketepatan'] }}%"></div>
                </div>

                {{-- Rata-rata durasi kerja --}}
                <div class="mt-5 flex items-center justify-between gap-3 text-sm">
                    <span class="flex items-center gap-2 text-gray-500">
                        <span class="material-symbols-outlined text-[20px]!" aria-hidden="true">timer</span>
                        Rata-rata Durasi Kerja
                    </span>
                    <span class="font-bold">{{ $kinerja['durasi'] }}</span>
                </div>
            </section>

        </div>
    </div>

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
        })();
    </script>
</x-layout>