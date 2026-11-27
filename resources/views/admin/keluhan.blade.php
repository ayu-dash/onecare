<x-layout>
    <x-slot:title>{{ $title ?? 'Keluhan' }}</x-slot:title>

    <x-page :role="auth()->user()->role">
        <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <x-stat-card label="Total Keluhan" :value="$stats['total']" icon="assignment" icon-class="bg-primary-50 text-primary" />
            <x-stat-card label="Menunggu" :value="$stats['menunggu']" icon="hourglass_top" icon-class="bg-warning-100 text-warning-600" />
            <x-stat-card label="Diproses" :value="$stats['diproses']" icon="engineering" icon-class="bg-info-50 text-info-600" />
            <x-stat-card-featured label="Selesai" :value="$stats['selesai']" icon="task_alt" />

            <div class="card shadow-sm col-span-full">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-xl font-bold">Kelola Keluhan</h2>
                    @can('complaints.create')
                        <button type="button" onclick="document.getElementById('modal-buat-keluhan').showModal()"
                                class="inline-flex h-11 items-center justify-center gap-2 rounded-full bg-tertiary px-5 text-sm font-semibold text-white transition hover:opacity-90">
                            <span class="material-symbols-outlined text-[18px]!">add_circle</span> Buat Keluhan
                        </button>
                    @endcan
                </div>

                @php
                    $active = request('status', '');
                    $filterWrap = 'relative w-full sm:w-auto sm:flex-1';
                @endphp

                <form method="GET" class="mt-4 flex flex-wrap items-center gap-3">
                    <div class="flex w-full items-center gap-3">
                        <label class="relative min-w-0 flex-1">
                            <span class="material-symbols-outlined pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[20px] text-neutral-400">search</span>
                            <input
                                type="search"
                                name="q"
                                value="{{ request('q') }}"
                                placeholder="Cari judul, nomor tiket, atau tenant..."
                                class="h-11 w-full rounded-full bg-neutral-100 pl-11 pr-4 text-sm placeholder:text-neutral-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30"
                            >
                        </label>

                        <a href="{{ url()->current() }}"
                           class="grid size-11 shrink-0 place-items-center rounded-full bg-neutral-100 text-neutral-600 transition hover:bg-neutral-200"
                           aria-label="Muat ulang">
                            <span class="material-symbols-outlined text-[20px]">refresh</span>
                        </a>
                    </div>

                    <div class="{{ $filterWrap }}">
                        <select name="status" class="select-filter">
                            <option value="">Semua Status</option>
                            <option value="menunggu" @selected($active === 'menunggu')>Menunggu</option>
                            <option value="diproses" @selected($active === 'diproses')>Diproses</option>
                            <option value="selesai" @selected($active === 'selesai')>Selesai</option>
                            <option value="ditolak" @selected($active === 'ditolak')>Ditolak</option>
                            <option value="dibatalkan" @selected($active === 'dibatalkan')>Dibatalkan</option>
                        </select>
                        <span class="material-symbols-outlined select-chevron">expand_more</span>
                    </div>

                    <div class="{{ $filterWrap }}">
                        <select name="kategori" class="select-filter">
                            <option value="">Semua Kategori</option>
                            <option value="AC & Sirkulasi" @selected(request('kategori') === 'AC & Sirkulasi')>AC & Sirkulasi</option>
                            <option value="Plumbing" @selected(request('kategori') === 'Plumbing')>Plumbing</option>
                            <option value="Kelistrikan" @selected(request('kategori') === 'Kelistrikan')>Kelistrikan</option>
                            <option value="Fasilitas" @selected(request('kategori') === 'Fasilitas')>Fasilitas</option>
                            <option value="Struktural" @selected(request('kategori') === 'Struktural')>Struktural</option>
                        </select>
                        <span class="material-symbols-outlined select-chevron">expand_more</span>
                    </div>

                    <div class="{{ $filterWrap }}">
                        <select name="prioritas" class="select-filter">
                            <option value="">Semua Prioritas</option>
                            <option value="tinggi" @selected(request('prioritas') === 'tinggi')>Tinggi</option>
                            <option value="sedang" @selected(request('prioritas') === 'sedang')>Sedang</option>
                            <option value="rendah" @selected(request('prioritas') === 'rendah')>Rendah</option>
                        </select>
                        <span class="material-symbols-outlined select-chevron">expand_more</span>
                    </div>

                    <button type="submit" class="sr-only">Filter</button>
                </form>

                <x-data-table min-width="min-w-[960px]" class="mt-6">
                    <x-slot:head>
                        <th class="table-th">Kode</th>
                        <th class="table-th">Judul Keluhan</th>
                        <th class="table-th">Tenant</th>
                        <th class="table-th">Unit</th>
                        <th class="table-th">Kategori</th>
                        <th class="table-th">Prioritas</th>
                        <th class="table-th">Status</th>
                        <th class="table-th">Teknisi</th>
                        <th class="table-th">Tanggal</th>
                        <th class="table-th text-right">Aksi</th>
                    </x-slot:head>

                    @forelse ($complaints as $k)
                        <tr class="transition hover:bg-neutral-50">
                            <td class="table-td font-mono text-xs text-neutral-500">{{ $k->kode }}</td>
                            <td class="table-td max-w-60">
                                <p class="truncate font-medium" title="{{ $k->judul }}">{{ $k->judul }}</p>
                            </td>
                            <td class="table-td">{{ $k->tenant?->user?->name ?? '-' }}</td>
                            <td class="table-td">{{ $k->unit?->nama ?? '-' }}</td>
                            <td class="table-td">{{ $k->kategori }}</td>
                            <td class="table-td"><x-badge type="prioritas" :value="$k->prioritas->value" /></td>
                            <td class="table-td"><x-badge type="status" :value="$k->status->value" /></td>
                            <td class="table-td">
                                @if ($k->technician?->user?->name)
                                    {{ $k->technician->user->name }}
                                @else
                                    <span class="italic text-neutral-400">Belum Ada</span>
                                @endif
                            </td>
                            <td class="table-td text-neutral-500">{{ $k->tanggal_lapor?->translatedFormat('d M Y, H:i') }}</td>
                            <td class="table-td">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('keluhan.show', $k) }}" class="grid size-8 place-items-center rounded-full text-neutral-500 transition hover:bg-neutral-100" aria-label="Lihat">
                                        <span class="material-symbols-outlined text-[18px]!">visibility</span>
                                    </a>
                                    @can('complaints.manage')
                                        <button type="button"
                                                data-delete-keluhan
                                                data-delete-name="{{ $k->kode }}"
                                                data-delete-url="{{ route('keluhan.destroy', $k) }}"
                                                class="grid size-8 place-items-center rounded-full text-danger-500 transition hover:bg-danger-50" aria-label="Hapus">
                                            <span class="material-symbols-outlined text-[18px]!">delete</span>
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="table-td text-center text-neutral-400">Belum ada data keluhan.</td>
                        </tr>
                    @endforelse

                    <x-slot:footer>
                        <x-pagination :paginator="$complaints" label="keluhan" />
                    </x-slot:footer>
                </x-data-table>
            </div>
        </section>

        <x-modal-delete id="modal-hapus-keluhan" title="Hapus Keluhan" message="Apakah Anda yakin ingin menghapus keluhan ini? Tindakan ini tidak dapat dibatalkan." action="#" />
        @can('complaints.create')
            <x-modal-buat-keluhan :action="route('keluhan.store')" :tenants="$tenants" subtitle="Buat keluhan baru atas nama tenant" />
        @endcan
    </x-page>

    <script>
        (() => {
            const deleteModal = document.getElementById('modal-hapus-keluhan');
            const deleteForm = document.getElementById('modal-hapus-keluhan-form');
            const deleteMsg = document.getElementById('modal-hapus-keluhan-message');
            document.querySelectorAll('[data-delete-keluhan]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const nama = btn.dataset.deleteName || 'keluhan ini';
                    if (deleteForm) deleteForm.action = btn.dataset.deleteUrl || '#';
                    if (deleteMsg) deleteMsg.textContent = `Apakah Anda yakin ingin menghapus ${nama}? Tindakan ini tidak dapat dibatalkan.`;
                    deleteModal?.showModal();
                });
            });
        })();
    </script>
</x-layout>
