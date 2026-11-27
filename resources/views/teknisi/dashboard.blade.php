<x-layout>
    <x-slot:title>{{ $title ?? 'Dashboard' }}</x-slot:title>

    <x-page role="teknisi">
        @php
            $nama = $technician?->user?->name ?? auth()->user()->name ?? '-';
            $keahlian = $technician?->keahlian ?? '-';
            $total = max(1, (int) ($kinerja['total'] ?? 0));
            $tepat = (int) ($kinerja['tepat'] ?? 0);
            $sla = $total > 0 ? (int) floor(($tepat / $total) * 100) : 0;
        @endphp

        <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <x-stat-card label="Total Tugas" :value="$stats['total']" icon="assignment" icon-class="bg-primary-50 text-primary" />
            <x-stat-card label="Menunggu" :value="$stats['menunggu']" icon="hourglass_top" icon-class="bg-warning-100 text-warning-600" />
            <x-stat-card label="Diproses" :value="$stats['diproses']" icon="engineering" icon-class="bg-info-50 text-info-600" />
            <x-stat-card label="Selesai" :value="$stats['selesai']" icon="task_alt" icon-class="bg-success-50 text-success-700" />
        </section>

        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_380px]">
            <section class="card min-w-0 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-bold">Tugas Terbaru</h2>
                        <p class="text-sm text-neutral-500">Daftar keluhan yang ditugaskan kepada Anda.</p>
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

                    @forelse ($tugas as $t)
                        @php
                            $payload = [
                                'kode' => $t->kode,
                                'judul' => $t->judul,
                                'status' => $t->status->value,
                                'catatan' => '',
                                'update_url' => route('teknisi.tugas.status', $t),
                            ];
                        @endphp
                        <tr class="transition hover:bg-neutral-50">
                            <td class="table-td font-mono text-xs text-neutral-500">{{ $t->kode }}</td>
                            <td class="table-td max-w-60">
                                <p class="truncate font-medium" title="{{ $t->judul }}">{{ $t->judul }}</p>
                            </td>
                            <td class="table-td">
                                <p class="font-medium text-secondary">{{ $t->tenant?->user?->name ?? '-' }}</p>
                                <p class="text-[11px] text-neutral-400">{{ $t->unit?->nama ?? '-' }}</p>
                            </td>
                            <td class="table-td text-neutral-500">{{ $t->tanggal_lapor?->translatedFormat('d M Y') ?? '-' }}</td>
                            <td class="table-td">
                                <x-badge type="prioritas" :value="$t->prioritas->value" />
                            </td>
                            <td class="table-td">
                                <x-badge type="status" :value="$t->status->value" />
                            </td>
                            <td class="table-td">
                                <div class="flex items-center justify-end gap-1">
                                    @if (! in_array($t->status->value, ['Selesai', 'Ditolak', 'Dibatalkan']))
                                        <button type="button" data-update-tugas='@json($payload)'
                                                class="grid size-8 place-items-center rounded-full text-primary transition hover:bg-primary-50" aria-label="Perbarui status">
                                            <span class="material-symbols-outlined text-[18px]!">edit_note</span>
                                        </button>
                                    @endif
                                    <a href="{{ route('teknisi.tugas.show', $t) }}" class="grid size-8 place-items-center rounded-full text-neutral-500 transition hover:bg-neutral-100" aria-label="Lihat detail">
                                        <span class="material-symbols-outlined text-[18px]!">visibility</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="table-td text-center text-neutral-400">Belum ada tugas.</td>
                        </tr>
                    @endforelse
                </x-data-table>
            </section>

            <section class="card shadow-sm">
                <h2 class="text-xl font-bold">Penyelesaian Bulan Ini</h2>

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
                        <path d="M 20 100 A 80 80 0 0 1 180 100"
                              fill="none" stroke="#e3ece7" stroke-width="14" stroke-linecap="round"/>
                        <path d="M 20 100 A 80 80 0 0 1 180 100"
                              fill="none" stroke="url(#slaGradient)" stroke-width="14" stroke-linecap="round"
                              pathLength="100" stroke-dasharray="{{ $sla }} 100"/>
                    </svg>
                    <div class="absolute inset-x-0 bottom-0 text-center">
                        <p class="text-5xl font-bold leading-none">{{ $sla }}%</p>
                        <p class="mt-1 text-sm text-neutral-400">Efisiensi SLA</p>
                    </div>
                </div>

                <p class="mx-auto mt-4 max-w-[16rem] text-center text-sm leading-relaxed text-neutral-600">
                    <span class="font-medium text-primary-700">{{ $kinerja['tepat'] }}</span> dari
                    <span class="font-medium text-primary-700">{{ $kinerja['total'] }}</span>
                    tugas diselesaikan tepat waktu (&lt; 4 jam).
                </p>

                <hr class="my-5 border-neutral-100">

                <div class="flex items-center justify-between text-sm">
                    <span class="text-neutral-500">Ketepatan Waktu</span>
                    <span class="font-bold">{{ $kinerja['ketepatan'] }}%</span>
                </div>
                <div class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-neutral-100"
                     role="progressbar" aria-valuenow="{{ $kinerja['ketepatan'] }}" aria-valuemin="0" aria-valuemax="100"
                     aria-label="Ketepatan waktu">
                    <div class="h-full rounded-full bg-primary-700" style="width: {{ $kinerja['ketepatan'] }}%"></div>
                </div>

                <div class="mt-5 flex items-center justify-between gap-3 text-sm">
                    <span class="flex items-center gap-2 text-neutral-500">
                        <span class="material-symbols-outlined text-[20px]!" aria-hidden="true">timer</span>
                        Rata-rata Durasi Kerja
                    </span>
                    <span class="font-bold">{{ $kinerja['durasi'] }}</span>
                </div>
            </section>
        </div>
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
            const statusInput = document.getElementById('update-status');
            const statusDisplay = document.getElementById('update-status-display');
            const statusWrap = document.getElementById('update-status-select-wrap');
            const statusSelect = document.getElementById('update-status-select');

            statusSelect?.addEventListener('change', () => { statusInput.value = statusSelect.value; });

            document.querySelectorAll('[data-update-tugas]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const t = JSON.parse(btn.dataset.updateTugas);
                    form.action = t.update_url || '#';
                    const current = t.status || 'Ditugaskan';
                    const allowed = current === 'Diproses'
                        ? ['Selesai']
                        : (['Selesai', 'Ditolak', 'Dibatalkan'].includes(current) ? [current] : ['Diproses']);
                    const value = allowed[0];

                    statusInput.value = value;
                    if (allowed.length === 1) {
                        statusDisplay.classList.remove('hidden');
                        statusDisplay.querySelector('div').textContent = value;
                        statusWrap.classList.add('hidden');
                    } else {
                        statusSelect.innerHTML = allowed.map(s => `<option value="${s}">${s}</option>`).join('');
                        statusSelect.value = value;
                        statusWrap.classList.remove('hidden');
                        statusDisplay.classList.add('hidden');
                    }

                    document.getElementById('update-catatan').value = t.catatan || '';
                    if (sub) sub.textContent = `${t.kode} — ${t.judul}`;
                    modal.showModal();
                });
            });
        })();
    </script>
</x-layout>
