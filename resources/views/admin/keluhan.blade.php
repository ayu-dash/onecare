<x-layout>
    <x-slot:title>{{ $title ?? 'Halaman' }}</x-slot:title>

    {{-- main container --}}
    <div class="min-h-screen flex flex-col gap-6 px-4 pb-28 sm:pb-6 sm:pl-24">
        {{-- navbar --}}
        <x-navbar></x-navbar>

        {{-- header --}}
        <x-header></x-header>

        {{-- bento grid --}}
        <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            {{-- total keluhan --}}
            <div class="card shadow-sm">
                <div class="flex items-start justify-between">
                    <div class="grid size-12 place-items-center rounded-full bg-primary-50 text-primary">
                        <span class="material-symbols-outlined">assignment</span>
                    </div>
                </div>

                <p class="mt-4 text-sm font-medium text-gray-500">Total Keluhan</p>
                <div class="flex items-end justify-between">
                    <p class="text-3xl font-bold">128</p>
                </div>
            </div>

            {{-- menunggu --}}
            <div class="card shadow-sm">
                <div class="flex items-start justify-between">
                    <div class="grid size-12 place-items-center rounded-full bg-amber-100 text-amber-600">
                        <span class="material-symbols-outlined">hourglass_top</span>
                    </div>
                </div>

                <p class="mt-4 text-sm font-medium text-gray-500">Menunggu</p>
                <div class="flex items-end justify-between">
                    <p class="text-3xl font-bold">14</p>
                </div>
            </div>

            {{-- diproses --}}
            <div class="card shadow-sm">
                <div class="flex items-start justify-between">
                    <div class="grid size-12 place-items-center rounded-full bg-primary-50 text-primary">
                        <span class="material-symbols-outlined">engineering</span>
                    </div>
                </div>

                <p class="mt-4 text-sm font-medium text-gray-500">Diproses</p>
                <div class="flex items-end justify-between">
                    <p class="text-3xl font-bold">23</p>
                </div>
            </div>

            {{-- selesai --}}
            <div class="rounded-3xl bg-linear-to-br from-tertiary to-primary-700 p-5 text-white shadow-sm">
                <div class="flex items-start justify-between">
                    <div class="grid size-12 place-items-center rounded-full bg-white/20">
                        <span class="material-symbols-outlined">task_alt</span>
                    </div>
                </div>

                <p class="mt-4 text-sm font-medium text-white/80">Selesai</p>
                <div class="flex items-end justify-between">
                    <p class="text-3xl font-bold">91</p>
                </div>
            </div>

            {{-- Data Keluhan --}}
            <div class="card shadow-sm col-span-full">
                <h2 class="text-xl font-bold">Kelola Keluhan</h2>

                @php
                    $active = request('status', '');
                    $selectClass = 'h-11 w-full appearance-none rounded-full bg-gray-100 pl-4 pr-10 text-sm font-medium text-gray-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30';
                    $filterWrap  = 'relative w-full sm:w-auto sm:flex-1';
                    $chevron     = 'material-symbols-outlined pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[18px] text-gray-400';
                @endphp

                <form method="GET" class="mt-4 flex flex-wrap items-center gap-3">
                    {{-- search + refresh (1 blok) --}}
                    <div class="flex w-full items-center gap-3">
                        {{-- search --}}
                        <label class="relative min-w-0 flex-1">
                            <span class="material-symbols-outlined pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[20px] text-gray-400">search</span>
                            <input
                                type="search"
                                name="q"
                                value="{{ request('q') }}"
                                placeholder="Cari judul, nomor tiket, atau tenant..."
                                class="h-11 w-full rounded-full bg-gray-100 pl-11 pr-4 text-sm placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30"
                            >
                        </label>

                        {{-- refresh / reset --}}
                        <a href="{{ url()->current() }}"
                           class="grid size-11 shrink-0 place-items-center rounded-full bg-gray-100 text-gray-600 transition hover:bg-gray-200"
                           aria-label="Muat ulang">
                            <span class="material-symbols-outlined text-[20px]">refresh</span>
                        </a>
                    </div>

                    {{-- status --}}
                    <div class="{{ $filterWrap }}">
                        <select name="status" class="{{ $selectClass }}">
                            <option value="">Semua Status</option>
                            <option value="menunggu" @selected($active === 'menunggu')>Menunggu</option>
                            <option value="diproses" @selected($active === 'diproses')>Diproses</option>
                            <option value="selesai"  @selected($active === 'selesai')>Selesai</option>
                        </select>
                        <span class="{{ $chevron }}">expand_more</span>
                    </div>

                    {{-- kategori --}}
                    <div class="{{ $filterWrap }}">
                        <select name="kategori" class="{{ $selectClass }}">
                            <option value="">Semua Kategori</option>
                            <option value="listrik" @selected(request('kategori') === 'listrik')>Listrik</option>
                            <option value="air" @selected(request('kategori') === 'air')>Air</option>
                            <option value="kebersihan" @selected(request('kategori') === 'kebersihan')>Kebersihan</option>
                            <option value="keamanan" @selected(request('kategori') === 'keamanan')>Keamanan</option>
                        </select>
                        <span class="{{ $chevron }}">expand_more</span>
                    </div>

                    {{-- prioritas --}}
                    <div class="{{ $filterWrap }}">
                        <select name="prioritas" class="{{ $selectClass }}">
                            <option value="">Semua Prioritas</option>
                            <option value="tinggi" @selected(request('prioritas') === 'tinggi')>Tinggi</option>
                            <option value="sedang" @selected(request('prioritas') === 'sedang')>Sedang</option>
                            <option value="rendah" @selected(request('prioritas') === 'rendah')>Rendah</option>
                        </select>
                        <span class="{{ $chevron }}">expand_more</span>
                    </div>
                </form>

                {{-- tabel --}}
                @php
                    $keluhan = [
                        ['kode' => 'KLH-2023-0841', 'judul' => 'AC Mati & Bocor di Ruang Tamu',     'tenant' => 'Budi Santoso',   'unit' => 'Tower A - 1204', 'kategori' => 'AC & Sirkulasi', 'prioritas' => 'Tinggi', 'status' => 'Menunggu',   'teknisi' => null,                'tanggal' => '24 Okt 2023, 14:15'],
                        ['kode' => 'KLH-2023-0840', 'judul' => 'Pipa Wastafel Dapur Tersumbat',     'tenant' => 'Siti Rahma',     'unit' => 'Tower B - 0502', 'kategori' => 'Plumbing',       'prioritas' => 'Sedang', 'status' => 'Diproses',   'teknisi' => 'Hendra Kurniawan',  'tanggal' => '24 Okt 2023, 13:40'],
                        ['kode' => 'KLH-2023-0839', 'judul' => 'MCB Listrik Turun Berkala',         'tenant' => 'Ahmad Fauzi',    'unit' => 'Tower A - 0811', 'kategori' => 'Kelistrikan',    'prioritas' => 'Tinggi', 'status' => 'Ditugaskan', 'teknisi' => 'Rizky Pratama',     'tanggal' => '24 Okt 2023, 12:50'],
                        ['kode' => 'KLH-2023-0838', 'judul' => 'Pintu Balkon Tidak Bisa Dikunci',   'tenant' => 'Dewi Lestari',   'unit' => 'Tower C - 1501', 'kategori' => 'Fasilitas',      'prioritas' => 'Sedang', 'status' => 'Diproses',   'teknisi' => 'Bambang S.',        'tanggal' => '24 Okt 2023, 11:20'],
                        ['kode' => 'KLH-2023-0837', 'judul' => 'Rembesan Air Plafon Kamar Tidur',   'tenant' => 'Irwan Hidayat',  'unit' => 'Tower B - 0908', 'kategori' => 'Struktural',     'prioritas' => 'Tinggi', 'status' => 'Selesai',    'teknisi' => 'Hendra Kurniawan',  'tanggal' => '23 Okt 2023, 16:30'],
                        ['kode' => 'KLH-2023-0836', 'judul' => 'Interkom Unit Tidak Bersuara',      'tenant' => 'Maya Anggraini', 'unit' => 'Tower A - 0305', 'kategori' => 'Kelistrikan',    'prioritas' => 'Rendah', 'status' => 'Selesai',    'teknisi' => 'Rizky Pratama',     'tanggal' => '23 Okt 2023, 10:15'],
                        ['kode' => 'KLH-2023-0835', 'judul' => 'Keran Air Kamar Mandi Patah',       'tenant' => 'Kevin Sanjaya',  'unit' => 'Tower C - 0712', 'kategori' => 'Plumbing',       'prioritas' => 'Tinggi', 'status' => 'Selesai',    'teknisi' => 'Bambang S.',        'tanggal' => '22 Okt 2023, 15:45'],
                        ['kode' => 'KLH-2023-0834', 'judul' => 'Permintaan Modifikasi Stop Kontak', 'tenant' => 'Hendro Wijaya',  'unit' => 'Tower A - 1102', 'kategori' => 'Kelistrikan',    'prioritas' => 'Rendah', 'status' => 'Ditolak',    'teknisi' => null,                'tanggal' => '22 Okt 2023, 09:10'],
                    ];

                    $kategoriDot = [
                        'AC & Sirkulasi' => 'bg-gray-400',
                        'Plumbing'       => 'bg-blue-500',
                        'Kelistrikan'    => 'bg-amber-700',
                        'Fasilitas'      => 'bg-gray-700',
                        'Struktural'     => 'bg-gray-500',
                    ];

                    $prioritasClass = [
                        'Tinggi' => 'bg-red-100 text-red-600',
                        'Sedang' => 'bg-amber-100 text-amber-600',
                        'Rendah' => 'bg-gray-100 text-gray-500',
                    ];

                    $statusClass = [
                        'Menunggu'   => 'bg-amber-100 text-amber-700',
                        'Diproses'   => 'bg-primary-50 text-primary-700',
                        'Ditugaskan' => 'bg-blue-100 text-blue-700',
                        'Selesai'    => 'bg-primary-50 text-primary-700',
                        'Ditolak'    => 'bg-red-100 text-red-600',
                    ];

                    $th = 'px-3 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500 whitespace-nowrap';
                    $td = 'px-3 py-4 text-sm text-gray-800 whitespace-nowrap';
                    $badge = 'inline-flex rounded-full px-2.5 py-1 text-[11px] font-semibold';
                @endphp

                {{-- tabel keluhan --}}
                <div class="mt-6 overflow-x-auto">
                    <table class="w-full min-w-[960px] border-collapse">
                        <thead>
                            <tr class="border-b border-gray-100">
                                <th class="{{ $th }}">Kode</th>
                                <th class="{{ $th }}">Judul Keluhan</th>
                                <th class="{{ $th }}">Tenant</th>
                                <th class="{{ $th }}">Unit</th>
                                <th class="{{ $th }}">Kategori</th>
                                <th class="{{ $th }}">Prioritas</th>
                                <th class="{{ $th }}">Status</th>
                                <th class="{{ $th }}">Teknisi</th>
                                <th class="{{ $th }}">Tanggal</th>
                                <th class="{{ $th }} text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @foreach ($keluhan as $k)
                                <tr class="transition hover:bg-gray-50">
                                    <td class="{{ $td }} font-mono text-xs text-gray-500">{{ $k['kode'] }}</td>

                                    <td class="{{ $td }} max-w-[240px]">
                                        <p class="truncate font-medium" title="{{ $k['judul'] }}">{{ $k['judul'] }}</p>
                                    </td>

                                    <td class="{{ $td }}">{{ $k['tenant'] }}</td>
                                    <td class="{{ $td }}">{{ $k['unit'] }}</td>

                                    <td class="{{ $td }}">
                                        <span class="inline-flex items-center gap-2">
                                            <span class="size-2 rounded-full {{ $kategoriDot[$k['kategori']] ?? 'bg-gray-400' }}"></span>
                                            {{ $k['kategori'] }}
                                        </span>
                                    </td>

                                    <td class="{{ $td }}">
                                        <span class="{{ $badge }} {{ $prioritasClass[$k['prioritas']] ?? 'bg-gray-100 text-gray-500' }}">
                                            {{ $k['prioritas'] }}
                                        </span>
                                    </td>

                                    <td class="{{ $td }}">
                                        <span class="{{ $badge }} {{ $statusClass[$k['status']] ?? 'bg-gray-100 text-gray-500' }}">
                                            {{ $k['status'] }}
                                        </span>
                                    </td>

                                    <td class="{{ $td }}">
                                        @if ($k['teknisi'])
                                            {{ $k['teknisi'] }}
                                        @else
                                            <span class="italic text-gray-400">Belum Ada</span>
                                        @endif
                                    </td>

                                    <td class="{{ $td }} text-gray-500">{{ $k['tanggal'] }}</td>

                                    <td class="{{ $td }}">
                                        <div class="flex items-center justify-end gap-1">
                                            <a href="#" class="grid size-8 place-items-center rounded-full text-gray-500 transition hover:bg-gray-100" aria-label="Lihat">
                                                <span class="material-symbols-outlined text-[18px]">visibility</span>
                                            </a>
                                            <button type="button" class="grid size-8 place-items-center rounded-full text-red-500 transition hover:bg-red-50" aria-label="Hapus">
                                                <span class="material-symbols-outlined text-[18px]">delete</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- footer + pagination --}}
                <div class="mt-4 flex flex-col items-center justify-between gap-3 sm:flex-row">
                    <p class="text-xs text-gray-500">
                        Menampilkan <span class="font-semibold text-gray-700">1–8</span> dari
                        <span class="font-semibold text-gray-700">128</span> keluhan
                    </p>

                    <nav class="flex items-center gap-1" aria-label="Pagination">
                        <button type="button" disabled
                                class="grid size-9 place-items-center rounded-full bg-gray-100 text-gray-400 disabled:cursor-not-allowed"
                                aria-label="Sebelumnya">
                            <span class="material-symbols-outlined text-[20px]">chevron_left</span>
                        </button>

                        <a href="#" class="grid size-9 place-items-center rounded-full bg-gray-900 text-sm font-semibold text-white" aria-current="page">1</a>
                        <a href="#" class="grid size-9 place-items-center rounded-full text-sm font-medium text-gray-700 transition hover:bg-gray-100">2</a>
                        <a href="#" class="grid size-9 place-items-center rounded-full text-sm font-medium text-gray-700 transition hover:bg-gray-100">3</a>
                        <span class="grid size-9 place-items-center text-sm text-gray-400">…</span>
                        <a href="#" class="grid size-9 place-items-center rounded-full text-sm font-medium text-gray-700 transition hover:bg-gray-100">16</a>

                        <a href="#" class="grid size-9 place-items-center rounded-full bg-gray-100 text-gray-600 transition hover:bg-gray-200" aria-label="Berikutnya">
                            <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                        </a>
                    </nav>
                </div>

            </div>
        </section>
    </div>
</x-layout>