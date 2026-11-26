<x-layout>
    <x-slot:title>
        Dashboard
    </x-slot:title>

    @php
        $tenant = [
            'nama'  => 'Sari Indah',
            'peran' => 'Tenant Residensial',
        ];

        $unit = [
            ['icon' => 'apartment',      'label' => 'Nomor & Menara Unit', 'value' => 'Tower B - Unit 0502',      'sub' => 'Lantai 5'],
            ['icon' => 'bed',            'label' => 'Tipe Unit',           'value' => '2 Bedroom Deluxe',         'sub' => 'Luas bersih 64 m²'],
            ['icon' => 'calendar_month', 'label' => 'Masa Sewa Kontrak',   'value' => '01 Jan 2024 - 31 Des 2026', 'sub' => 'Aktif, sisa 10 bulan'],
        ];

        $kontak = [
            ['icon' => 'chat', 'bg' => 'bg-emerald-600', 'label' => 'WhatsApp', 'value' => '+62 812-5550-0199',  'aksi' => 'Chat',    'href' => 'https://wa.me/6281255500199', 'external' => true],
            ['icon' => 'mail', 'bg' => 'bg-primary',     'label' => 'Email',    'value' => 'pengelola@onecare.id', 'aksi' => 'Kirim',   'href' => 'mailto:pengelola@onecare.id', 'external' => false],
            ['icon' => 'call', 'bg' => 'bg-blue-600',    'label' => 'Telepon',  'value' => '+62 21-555-0199',      'aksi' => 'Panggil', 'href' => 'tel:+62215550199',            'external' => false],
        ];

        $keluhan = [
            ['kode' => 'KLH-2023-0041', 'judul' => 'AC Mati & Bocor di Ruang Tamu',     'kategori' => 'AC & Sirkulasi',          'waktu' => 'Hari ini, 09:30 WIB',    'status' => 'Diproses'],
            ['kode' => 'KLH-2023-0039', 'judul' => 'Kran Air Wastafel Dapur Patah',     'kategori' => 'Sanitasi & Plumbing',     'waktu' => 'Kemarin, 14:15 WIB',     'status' => 'Menunggu'],
            ['kode' => 'KLH-2023-0032', 'judul' => 'Saklar Lampu Kamar Mandi Berkedip', 'kategori' => 'Kelistrikan',             'waktu' => '26 Feb 2026, 11:20 WIB', 'status' => 'Diproses'],
            ['kode' => 'KLH-2023-0029', 'judul' => 'Pembersihan Saluran Talang Balkon', 'kategori' => 'Fasilitas Umum & Balkon', 'waktu' => '24 Feb 2026, 16:00 WIB', 'status' => 'Selesai'],
        ];

        $badge = [
            'Menunggu' => 'bg-amber-100 text-amber-700',
            'Diproses' => 'bg-primary-50 text-primary',
            'Selesai'  => 'bg-emerald-50 text-emerald-700',
        ];

        $aktif = collect($keluhan)->where('status', '!=', 'Selesai')->count();
    @endphp

    {{-- main container --}}
    <div class="min-h-screen flex flex-col gap-6 px-4 pb-28 sm:pb-6 sm:pl-24">
        <x-tenant-navbar></x-tenant-navbar>

        <x-header></x-header>

        {{-- bento grid --}}
        <section class="grid gap-4 grid-cols-2 lg:grid-cols-4">

            {{-- hero --}}
            <div class="relative col-span-2 lg:col-span-4 flex min-h-[200px] flex-col justify-end overflow-hidden rounded-3xl p-5 text-white shadow-sm sm:min-h-[220px] sm:p-6">
                <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1600&q=80"
                     alt="Gedung hunian"
                     class="absolute inset-0 size-full object-cover">
                <div class="absolute inset-0" style="background: linear-gradient(to right, rgba(0,33,18,.92), rgba(45,77,59,.78), rgba(74,107,87,.45));"></div>

                <div class="relative">
                    <h1 class="text-2xl font-bold leading-tight sm:text-3xl">Ada kendala di unit Anda?</h1>
                    <p class="mt-2 max-w-sm text-sm leading-relaxed text-white/85">
                        Sampaikan keluhan fasilitas atau teknis unit Anda. Tim teknisi dan pengelola gedung siap membantu secepatnya.
                    </p>
                    <button type="button" onclick="document.getElementById('modal-buat-keluhan').showModal()"
                            class="mt-5 inline-flex h-11 items-center gap-2 rounded-full bg-tertiary px-5 text-sm font-semibold text-white transition hover:opacity-90">
                        <span class="material-symbols-outlined text-[18px]!">add</span> Buat Keluhan
                    </button>
                </div>
            </div>

            <x-stat-card label="Total Keluhan" value="12" icon="assignment" icon-class="bg-primary-50 text-primary " />
            <x-stat-card label="Menunggu" value="1" icon="hourglass_top" icon-class="bg-amber-100 text-amber-600 " />
            <x-stat-card label="Diproses" value="2" icon="engineering" icon-class="bg-primary-50 text-primary " />

             {{-- selesai --}}
            <div class="rounded-3xl bg-linear-to-br from-tertiary to-primary-700 p-5 text-white shadow-sm">
                <div class="flex items-start justify-between">
                    <div class="grid size-12 place-items-center rounded-full bg-white/20">
                        <span class="material-symbols-outlined">task_alt</span>
                    </div>
                </div>

                <p class="mt-4 text-sm font-medium text-white/80">Selesai</p>
                <div class="flex items-end justify-between">
                    <div>
                        <p class="text-3xl font-bold">91</p>
                    </div>
                </div>
            </div>


            {{-- keluhan terbaru --}}
            <div class="card shadow-sm col-span-2 lg:col-span-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-bold">Keluhan Terbaru</h2>
                    </div>
                    <a href="{{ route('tenant.keluhan.index') }}" class="flex shrink-0 items-center gap-1 text-sm font-medium text-primary">
                        Lihat Semua
                        <span class="material-symbols-outlined text-base!">arrow_forward</span>
                    </a>
                </div>

                <div class="mt-4 flex flex-col gap-3">
                    @foreach ($keluhan as $k)
                        <div class="rounded-2xl bg-neutral-50 p-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="font-bold">{{ $k['judul'] }}</p>
                                <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $badge[$k['status']] }}">{{ $k['status'] }}</span>
                            </div>
                            <p class="mt-1 text-sm text-gray-500">
                                <span class="font-semibold text-secondary">{{ $k['kode'] }}</span> • {{ $k['kategori'] }} •
                                <span class="material-symbols-outlined align-middle text-base!">schedule</span> {{ $k['waktu'] }}
                            </p>
                            <a href="#" class="mt-3 block w-full rounded-xl bg-primary-500 py-2 text-center text-sm font-semibold text-white">
                                Lihat Detail
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

           
            {{-- hubungi pengelola --}}
            <div class="card shadow-sm col-span-2">
                <h2 class="text-xl font-bold">Hubungi Pengelola</h2>
                <p class="text-sm text-gray-400">Pilih kanal yang paling nyaman untuk Anda</p>

                <div class="mt-4 flex flex-col gap-3">
                    @foreach ($kontak as $c)
                        <div class="flex items-center justify-between gap-3 rounded-2xl bg-neutral-50 p-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <div class="grid size-10 shrink-0 place-items-center rounded-full text-white {{ $c['bg'] }}">
                                    <span class="material-symbols-outlined text-xl!">{{ $c['icon'] }}</span>
                                </div>
                                <div class="min-w-0">
                                    <p class="font-bold">{{ $c['label'] }}</p>
                                    <p class="truncate text-sm text-gray-500">{{ $c['value'] }}</p>
                                </div>
                            </div>
                            <a href="{{ $c['href'] }}" @if ($c['external']) target="_blank" rel="noopener noreferrer" @endif
                               class="shrink-0 rounded-xl bg-primary-500 px-4 py-2 text-sm font-semibold text-white">
                                {{ $c['aksi'] }}
                            </a>
                        </div>
                    @endforeach
                </div>

                

                <p class="mt-4 flex items-center gap-2 text-sm text-gray-400">
                    <span class="material-symbols-outlined text-base!">schedule</span>
                    Senin – Minggu, 08:00 – 20:00 WIB
                </p>
            </div>

             {{-- informasi unit --}}
            <div class="card shadow-sm col-span-2">
                <div class="flex items-center gap-3">
                    <img src="https://api.dicebear.com/9.x/adventurer-neutral/svg?seed={{ urlencode($tenant['nama']) }}"
                         alt="" class="size-12 rounded-full bg-neutral-100">
                    <div>
                        <h2 class="text-xl font-bold">{{ $tenant['nama'] }}</h2>
                        <p class="text-sm text-gray-400">{{ $tenant['peran'] }}</p>
                    </div>
                </div>

                <div class="mt-4 flex flex-col gap-3">
                    @foreach ($unit as $row)
                        <div class="flex items-start gap-3 rounded-2xl bg-neutral-50 p-3">
                            <div class="grid size-10 shrink-0 place-items-center rounded-full bg-primary-50 text-primary">
                                <span class="material-symbols-outlined text-xl!">{{ $row['icon'] }}</span>
                            </div>
                            <div>
                                <p class="text-sm text-gray-400">{{ $row['label'] }}</p>
                                <p class="font-bold">{{ $row['value'] }}</p>
                                <p class="text-sm text-gray-500">{{ $row['sub'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>


        </section>
    </div>

    <x-modal-buat-keluhan />
</x-layout>