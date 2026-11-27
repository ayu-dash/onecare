<x-layout>
    <x-slot:title>{{ $title ?? 'Tugas Saya' }}</x-slot:title>

    <x-page role="teknisi">
        @if(!($hasTechnicianProfile ?? true))
            <div class="rounded-2xl bg-warning-50 px-4 py-3 text-sm text-warning-700 ring-1 ring-warning-200">
                Akun Anda belum memiliki profil teknisi. Fitur tugas memerlukan profil teknisi.
            </div>
        @endif

        <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <x-stat-card label="Total Tugas" :value="$stats['total']" icon="assignment" icon-class="bg-primary-50 text-primary" />
            <x-stat-card label="Menunggu" :value="$stats['menunggu']" icon="hourglass_top" icon-class="bg-warning-100 text-warning-600" />
            <x-stat-card label="Diproses" :value="$stats['diproses']" icon="engineering" icon-class="bg-info-50 text-info-600" />
            <x-stat-card label="Selesai" :value="$stats['selesai']" icon="task_alt" icon-class="bg-success-50 text-success-700" />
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

                @forelse ($tasks as $t)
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
                        <td class="table-td">{{ $t->kategori }}</td>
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
                        <td colspan="8" class="table-td text-center text-neutral-400">Belum ada tugas.</td>
                    </tr>
                @endforelse

                <x-slot:footer>
                    <x-pagination :paginator="$tasks" label="tugas" />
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
