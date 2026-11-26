<x-layout>
    <x-slot:title>{{ $title ?? 'Detail Tenant' }}</x-slot:title>

    {{-- main container --}}
    <div class="min-h-screen flex flex-col gap-6 px-4 pb-28 sm:pb-6 sm:pl-24">
        {{-- navbar --}}
        <x-navbar></x-navbar>

        {{-- header --}}
        <x-header></x-header>

        @php
            $badge = 'inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-[11px] font-semibold';

            $tenant = [
                'id' => $id ?? '1',
                'kode' => 'TNT-2024-0502',
                'nama' => 'Siti Rahmawati',
                'email' => 'siti.rahma@megaindo.co.id',
                'hp' => '+62 812-9842-1102',
                'usaha' => 'PT Mega Kreasi Indonesia',
                'tipe' => 'Kantor',
                'unit' => 'Tower B - Unit 0502',
                'lantai' => 'Lantai 5',
                'gedung' => 'Tower B',
                'tipe_unit' => '2-Bedroom Suite',
                'mulai' => '01 Jan 2024',
                'akhir' => '31 Des 2026',
                'status' => 'Aktif',
                'foto' => asset('images/tenant/siti.jpg'),
            ];

            $statusClass = [
                'Aktif' => 'bg-primary-50 text-primary-700',
                'Nonaktif' => 'bg-gray-100 text-gray-500',
            ];
       

            $keluhan = [
                ['kode' => 'KLH-2023-0841', 'judul' => 'AC Mati & Bocor di Ruang Tamu', 'tanggal' => '24 Okt 2023', 'status' => 'Menunggu', 'prioritas' => 'Tinggi'],
                ['kode' => 'KLH-2023-0790', 'judul' => 'Lampu Koridor Redup',           'tanggal' => '10 Sep 2023', 'status' => 'Selesai',  'prioritas' => 'Rendah'],
                ['kode' => 'KLH-2023-0712', 'judul' => 'Pintu Balkon Sulit Dikunci',    'tanggal' => '02 Agu 2023', 'status' => 'Selesai',  'prioritas' => 'Sedang'],
            ];

            $keluhanStatus = [
                'Menunggu' => 'bg-amber-100 text-amber-700',
                'Diproses' => 'bg-primary-50 text-primary-700',
                'Selesai'  => 'bg-primary-50 text-primary-700',
            ];
            $prioritasClass = [
                'Tinggi' => 'bg-red-100 text-red-600',
                'Sedang' => 'bg-amber-100 text-amber-600',
                'Rendah' => 'bg-gray-100 text-gray-500',
            ];
        @endphp

        {{-- bento grid --}}
        <section class="grid items-start gap-4 lg:grid-cols-2">

            {{-- ================= KOLOM KIRI: detail tenant ================= --}}
            <div class="card shadow-sm">
                {{-- badges --}}
                <div class="flex flex-wrap items-center gap-2">
                    <span class="{{ $badge }} bg-gray-100 font-mono text-gray-500">{{ $tenant['kode'] }}</span>
                    <span class="{{ $badge }} {{ $statusClass[$tenant['status']] }}">
                        {{ $tenant['status'] }}
                    </span>
                    <span class="{{ $badge }} bg-blue-50 text-blue-700">
                        <span class="material-symbols-outlined text-[14px]!">apartment</span> {{ $tenant['tipe'] }}
                    </span>
                </div>

                {{-- profil --}}
                <div class="mt-5 flex flex-wrap items-center gap-4">
                    <img src="{{ $tenant['foto'] ?? 'https://api.dicebear.com/9.x/initials/svg?seed=' . urlencode($tenant['nama']) }}"
                         alt="{{ $tenant['nama'] }}"
                         class="size-20 rounded-full bg-gray-200 object-cover">
                    <div class="min-w-0 flex-1">
                        <h1 class="text-xl font-bold leading-snug">{{ $tenant['nama'] }}</h1>
                        <p class="text-sm text-gray-500">{{ $tenant['usaha'] ?? $tenant['tipe'] }}</p>
                        <p class="mt-1 flex flex-wrap gap-x-3 gap-y-1 text-xs text-gray-500">
                            <span class="inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]!">mail</span> {{ $tenant['email'] }}
                            </span>
                            <span class="inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]!">call</span> {{ $tenant['hp'] }}
                            </span>
                        </p>
                    </div>
                </div>

                {{-- informasi kontak & usaha --}}
                <div class="mt-5 rounded-2xl bg-neutral-50 p-4">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-400">Informasi Tenant</p>
                    <dl class="mt-3 grid gap-3 sm:grid-cols-2 text-sm">
                        <div>
                            <dt class="text-xs text-gray-400">Nama Lengkap / PIC</dt>
                            <dd class="font-medium text-gray-800">{{ $tenant['nama'] }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-400">Nama Usaha</dt>
                            <dd class="font-medium text-gray-800">{{ $tenant['usaha'] ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-400">Email</dt>
                            <dd class="font-medium text-gray-800 break-all">{{ $tenant['email'] }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-400">Nomor HP / WhatsApp</dt>
                            <dd class="font-medium text-gray-800">{{ $tenant['hp'] }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- unit & masa sewa --}}
                <div class="mt-4 rounded-2xl bg-neutral-50 p-4">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-400">Unit &amp; Masa Sewa</p>
                    <div class="mt-3 flex flex-wrap items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-gray-500">apartment</span>
                            <div>
                                <p class="font-bold">{{ $tenant['unit'] }}</p>
                                <p class="text-xs text-gray-500">{{ $tenant['gedung'] }} · {{ $tenant['lantai'] }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] text-gray-400">Tipe Unit</p>
                            <p class="text-sm font-bold">{{ $tenant['tipe_unit'] }}</p>
                        </div>
                    </div>

                    <div class="mt-4 grid gap-3 sm:grid-cols-2 text-sm">
                        <div>
                            <dt class="text-xs text-gray-400">Mulai Sewa</dt>
                            <dd class="font-medium text-gray-800">{{ $tenant['mulai'] }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-400">Akhir Sewa</dt>
                            <dd class="font-medium text-gray-800">{{ $tenant['akhir'] }}</dd>
                        </div>
                    </div>
                </div>
                
                {{-- tindakan cepat --}}
                <div class="mt-4 grid gap-2 sm:grid-cols-2">
                    <a href="https://wa.me/{{ preg_replace('/\D/', '', $tenant['hp']) }}" target="_blank"
                        class="inline-flex h-11 items-center justify-center gap-2 rounded-full bg-primary-50 px-4 text-sm font-semibold text-primary-700 transition hover:bg-primary-100">
                        <span class="material-symbols-outlined text-[18px]!">chat</span> WhatsApp
                    </a>
                    <a href="mailto:{{ $tenant['email'] }}"
                        class="inline-flex h-11 items-center justify-center gap-2 rounded-full bg-red-50 px-4 text-sm font-semibold text-red-700 transition hover:bg-gray-200">
                        <span class="material-symbols-outlined text-[18px]!">mail</span> Kirim Email
                    </a>
                </div>
            </div>

            {{-- ================= KOLOM KANAN ================= --}}
            <div class="flex flex-col gap-4 lg:sticky lg:top-4">

                {{-- ringkasan --}}
                <div class="card shadow-sm">
                    <h2 class="text-lg font-bold">Ringkasan</h2>

                    <div class="mt-4 grid grid-cols-3 gap-3">
                        <div class="rounded-2xl bg-neutral-50 p-3 text-center">
                            <p class="text-2xl font-bold text-gray-800">3</p>
                            <p class="text-[11px] text-gray-500">Total Keluhan</p>
                        </div>
                        <div class="rounded-2xl bg-amber-50 p-3 text-center">
                            <p class="text-2xl font-bold text-amber-700">1</p>
                            <p class="text-[11px] text-amber-700/80">Aktif</p>
                        </div>
                        <div class="rounded-2xl bg-primary-50 p-3 text-center">
                            <p class="text-2xl font-bold text-primary-700">2</p>
                            <p class="text-[11px] text-primary-700/80">Selesai</p>
                        </div>
                    </div>
                </div>

                {{-- riwayat keluhan --}}
                <div class="card shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-bold">Riwayat Keluhan</h2>
                        </div>
                    </div>

                    <div class="mt-4 divide-y divide-gray-100">
                            @foreach ($keluhan as $k)
                                <div class="flex items-start justify-between gap-3 rounded-xl bg-neutral-50/50 px-3.5 py-3 transition hover:bg-neutral-100 mb-1">
                                    <div class="min-w-0">
                                        <p class="font-mono text-[11px] text-gray-400">{{ $k['kode'] }}</p>
                                        <p class="mt-0.5 text-sm font-medium text-gray-800">{{ $k['judul'] }}</p>
                                        <p class="mt-1 text-[11px] text-gray-400">{{ $k['tanggal'] }}</p>
                                    </div>
                                    <div class="flex shrink-0 flex-col items-end gap-1.5">
                                        <span class="{{ $badge }} {{ $keluhanStatus[$k['status']] ?? 'bg-gray-100 text-gray-500' }}">{{ $k['status'] }}</span>
                                        <span class="{{ $badge }} {{ $prioritasClass[$k['prioritas']] ?? 'bg-gray-100 text-gray-500' }}">{{ $k['prioritas'] }}</span>
                                    </div>
                                </div>
                            @endforeach
                    </div>
                </div>

              
            </div>
        </section>
    </div>
</x-layout>
