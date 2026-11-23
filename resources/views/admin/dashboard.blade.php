<x-layout>
    <x-slot:title>
        Dashboard
    </x-slot:title>

    {{-- main container --}}
      <div class="min-h-screen flex flex-col gap-6 px-4 pb-28 sm:pb-6 sm:pl-24">
        <x-navbar></x-navbar>
        
        {{-- header --}}
        <header class="flex items-center gap-4 pt-6">
            {{-- avatar --}}
            <img src="https://api.dicebear.com/10.x/adventurer-neutral/svg?seed=Admin"
                alt="avatar"
                class="size-12 shrink-0 rounded-full bg-white">

            {{-- sapaan --}}
            <div class="min-w-0 flex-1">
                <h1 class="text-xl font-medium leading-tight">Halo, Admin!</h1>
            </div>

            {{-- aksi --}}
            <div class="flex shrink-0 gap-3">
                <button type="button" aria-label="Notifikasi"
                    class="grid size-12 place-items-center rounded-full bg-white shadow-sm transition-colors hover:bg-neutral-50">
                    <span class="material-symbols-outlined">notifications</span>
                </button>
            </div>
        </header>

        {{-- bento grid --}}
        <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

            {{-- total keluhan --}}
            <div class="rounded-3xl bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between">
                    <div class="grid size-12 place-items-center rounded-full bg-primary-50 text-primary">
                        <span class="material-symbols-outlined">assignment</span>
                    </div>
                    <span class="inline-flex items-center gap-1 rounded-full bg-primary-50 px-3 py-1 text-xs font-semibold text-primary">
                        <span class="material-symbols-outlined text-base!">trending_up</span>
                        +12%
                    </span>
                </div>

                <p class="mt-4 text-sm font-medium text-gray-500">Total Keluhan</p>
                <div class="flex items-end justify-between">
                    <div>
                        <p class="text-3xl font-bold">128</p>
                        <p class="text-sm text-gray-400">Dibandingkan bulan lalu</p>
                    </div>
                </div>
            </div>

            {{-- menunggu --}}
            <div class="rounded-3xl bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between">
                    <div class="grid size-12 place-items-center rounded-full bg-amber-100 text-amber-600">
                        <span class="material-symbols-outlined">hourglass_top</span>
                    </div>
                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                        Perlu ditinjau
                    </span>
                </div>

                <p class="mt-4 text-sm font-medium text-gray-500">Menunggu</p>
                <div class="flex items-end justify-between">
                    <div>
                        <p class="text-3xl font-bold">14</p>
                        <p class="text-sm text-gray-400">Belum ditugaskan ke teknisi</p>
                    </div>
                    <span class="text-sm font-medium text-amber-600">Antrean aktif</span>
                </div>
            </div>

            {{-- diproses --}}
            <div class="rounded-3xl bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between">
                    <div class="grid size-12 place-items-center rounded-full bg-primary-50 text-primary">
                        <span class="material-symbols-outlined">engineering</span>
                    </div>
                    <span class="rounded-full bg-primary-50 px-3 py-1 text-xs font-semibold text-primary">
                        Dalam penanganan
                    </span>
                </div>

                <p class="mt-4 text-sm font-medium text-gray-500">Diproses</p>
                <div class="flex items-end justify-between">
                    <p class="text-3xl font-bold">23</p>
                    <span class="text-sm text-gray-400">Teknisi aktif: 9</span>
                </div>

                {{-- progress bar: ganti width dengan persentase asli --}}
                <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-neutral-100">
                    <div class="h-full rounded-full bg-primary" style="width: 58%"></div>
                </div>
            </div>

            {{-- selesai --}}
            <div class="rounded-3xl bg-linear-to-br from-tertiary to-primary-700 p-5 text-white shadow-sm">
                <div class="flex items-start justify-between">
                    <div class="grid size-12 place-items-center rounded-full bg-white/20">
                        <span class="material-symbols-outlined">task_alt</span>
                    </div>
                    <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-semibold">
                        Tingkat 71% selesai
                    </span>
                </div>

                <p class="mt-4 text-sm font-medium text-white/80">Selesai</p>
                <div class="flex items-end justify-between">
                    <div>
                        <p class="text-3xl font-bold">91</p>
                        <p class="text-sm text-white/70">Laporan terselesaikan bulan ini</p>
                    </div>
                </div>
            </div>

            {{-- keluhan per bulan --}}
            <div class="rounded-3xl bg-white p-5 shadow-sm lg:col-span-3">
                <h2 class="text-xl font-bold">Keluhan per Bulan</h2>
                <p class="text-sm text-gray-400">Tren laporan 6 bulan terakhir</p>

                <select class="mt-3 rounded-full bg-neutral-50 px-4 py-1.5 text-sm font-medium focus:outline-none">
                    <option>Bulanan</option>
                    <option>Mingguan</option>
                </select>

                <svg viewBox="0 0 300 120" class="mt-4 w-full text-primary-700">
                    <defs>
                        <linearGradient id="area" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0" stop-color="currentColor" stop-opacity=".2" />
                            <stop offset="1" stop-color="currentColor" stop-opacity="0" />
                        </linearGradient>
                    </defs>

                    <g stroke="currentColor" stroke-opacity=".15" stroke-dasharray="3 3">
                        <line x1="0" y1="28" x2="300" y2="28" />
                        <line x1="0" y1="60" x2="300" y2="60" />
                        <line x1="0" y1="92" x2="300" y2="92" />
                    </g>

                    <path fill="url(#area)"
                        d="M25,92 C50,92 50,68 75,68 C100,68 100,60 125,60 C150,60 150,52 175,52 C200,52 200,28 225,28 C250,28 250,36 275,36 L275,120 L25,120 Z" />
                    <path fill="none" stroke="currentColor" stroke-width="2"
                        d="M25,92 C50,92 50,68 75,68 C100,68 100,60 125,60 C150,60 150,52 175,52 C200,52 200,28 225,28 C250,28 250,36 275,36" />

                    <g fill="white" stroke="currentColor" stroke-width="1.5">
                        <circle cx="25" cy="92" r="3.5" />
                        <circle cx="75" cy="68" r="3.5" />
                        <circle cx="125" cy="60" r="3.5" />
                        <circle cx="175" cy="52" r="3.5" />
                        <circle cx="225" cy="28" r="3.5" />
                        <circle cx="275" cy="36" r="3.5" />
                    </g>
                </svg>

                <div class="grid grid-cols-6 text-center text-xs text-gray-400">
                    <span>Mei</span>
                    <span>Jun</span>
                    <span>Jul</span>
                    <span>Agu</span>
                    <span class="font-medium text-secondary">Sep (Puncak)</span>
                    <span>Okt</span>
                </div>

                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="inline-flex items-center gap-2 rounded-full bg-neutral-50 px-4 py-2 text-sm font-medium">
                        <span class="size-2 rounded-full bg-primary"></span>
                        Rata-rata 21 keluhan/bulan
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-full bg-primary-50 px-4 py-2 text-sm font-medium text-primary">
                        <span class="material-symbols-outlined text-base!">show_chart</span>
                        Puncak: Sep (28 keluhan)
                    </span>
                </div>
            </div>

            {{-- keluhan selesai --}}
            <div class="rounded-3xl bg-white p-5 shadow-sm">
                <h2 class="text-xl font-bold">Keluhan Selesai</h2>
                <p class="text-sm text-gray-400">Kinerja resolusi periode aktif</p>

                <div class="relative mx-auto mt-6 max-w-52">
                    <svg viewBox="0 0 200 110" class="w-full" fill="none" stroke-width="14" stroke-linecap="round">
                        <path d="M20,100 A80,80 0 0 1 180,100" pathLength="100" class="stroke-primary-100" />
                        <path d="M20,100 A80,80 0 0 1 180,100" pathLength="100" stroke-dasharray="80 100"
                            class="stroke-primary-400" />
                    </svg>
                    <p class="absolute inset-x-0 bottom-0 text-center text-4xl font-bold">80%</p>
                </div>

                <p class="mx-auto mt-2 w-fit rounded-full bg-neutral-50 px-3 py-1 text-xs text-gray-500">
                    Target gedung: 85%
                </p>

                <p class="mt-4 rounded-2xl bg-neutral-50 p-3 text-sm">
                    73 dari 91 terselesaikan tepat waktu (&lt; 24 jam)
                </p>
            </div>

            {{-- keluhan baru --}}
            <div class="rounded-3xl bg-white p-5 shadow-sm sm:col-span-2">
                <div class="flex items-start justify-between">
                    <div>
                        <h2 class="text-xl font-bold">Keluhan Baru</h2>
                        <p class="text-sm text-gray-400">3 keluhan belum ditugaskan</p>
                    </div>
                    <a href="#" class="flex items-center gap-1 text-sm font-medium text-primary">
                        Lihat Semua (14)
                        <span class="material-symbols-outlined text-base!">arrow_forward</span>
                    </a>
                </div>

                <div class="mt-4 flex flex-col gap-3">
                    <div class="rounded-2xl bg-neutral-50 p-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="font-bold">AC Mati &amp; Bocor di Ruang Tamu</p>
                            <span class="rounded-full bg-red-100 px-2 py-0.5 text-xs font-semibold text-red-600">Tinggi</span>
                        </div>
                        <p class="mt-1 text-sm text-gray-500">
                            <span class="font-semibold text-secondary">Tower A - Unit 1204</span> • Tenant: Budi Santoso •
                            <span class="material-symbols-outlined align-middle text-base!">schedule</span> 15 menit lalu
                        </p>
                        <button type="button" class="mt-3 w-full rounded-xl bg-primary-500 py-2 text-sm font-semibold text-white">
                            Tugaskan
                        </button>
                    </div>

                    <div class="rounded-2xl bg-neutral-50 p-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="font-bold">Pipa Wastafel Dapur Tersumbat</p>
                            <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-700">Sedang</span>
                        </div>
                        <p class="mt-1 text-sm text-gray-500">
                            <span class="font-semibold text-secondary">Tower B - Unit 0502</span> • Tenant: Siti Rahma •
                            <span class="material-symbols-outlined align-middle text-base!">schedule</span> 42 menit lalu
                        </p>
                        <button type="button" class="mt-3 w-full rounded-xl bg-primary-500 py-2 text-sm font-semibold text-white">
                            Tugaskan
                        </button>
                    </div>

                    <div class="rounded-2xl bg-neutral-50 p-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="font-bold">MCB Listrik Turun Berkala</p>
                            <span class="rounded-full bg-red-100 px-2 py-0.5 text-xs font-semibold text-red-600">Tinggi</span>
                        </div>
                        <p class="mt-1 text-sm text-gray-500">
                            <span class="font-semibold text-secondary">Tower A - Unit 0811</span> • Tenant: Ahmad Fauzi •
                            <span class="material-symbols-outlined align-middle text-base!">schedule</span> 1 jam lalu
                        </p>
                        <button type="button" class="mt-3 w-full rounded-xl bg-primary-500 py-2 text-sm font-semibold text-white">
                            Tugaskan
                        </button>
                    </div>
                </div>
            </div>

            {{-- aktivitas terbaru --}}
            <div class="rounded-3xl bg-white p-5 shadow-sm sm:col-span-2">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-bold">Aktivitas Terbaru</h2>
                    <span class="material-symbols-outlined text-gray-400">history</span>
                </div>

                <ul class="mt-4 flex flex-col gap-4">
                    <li class="flex gap-3">
                        <div class="grid size-10 shrink-0 place-items-center rounded-full bg-primary-50 text-primary">
                            <span class="material-symbols-outlined text-xl!">build</span>
                        </div>
                        <div>
                            <p>Teknisi Hendra memulai perbaikan AC di B-0301</p>
                            <p class="mt-1 flex items-center gap-2 text-sm text-gray-400">
                                10 mnt lalu
                                <span class="rounded-full bg-primary-50 px-2 py-0.5 text-xs font-semibold text-primary">Diproses</span>
                            </p>
                        </div>
                    </li>

                    <li class="flex gap-3">
                        <div class="grid size-10 shrink-0 place-items-center rounded-full bg-primary-50 text-primary">
                            <span class="material-symbols-outlined text-xl!">task_alt</span>
                        </div>
                        <div>
                            <p>Keluhan kebocoran di A-0708 dinyatakan selesai</p>
                            <p class="mt-1 flex items-center gap-2 text-sm text-gray-400">
                                1 jam lalu
                                <span class="rounded-full bg-primary-50 px-2 py-0.5 text-xs font-semibold text-primary">Selesai</span>
                            </p>
                        </div>
                    </li>

                    <li class="flex gap-3">
                        <div class="grid size-10 shrink-0 place-items-center rounded-full bg-amber-100 text-amber-600">
                            <span class="material-symbols-outlined text-xl!">mark_email_unread</span>
                        </div>
                        <div>
                            <p>Keluhan baru diajukan oleh Unit B-0902</p>
                            <p class="mt-1 flex items-center gap-2 text-sm text-gray-400">
                                2 jam lalu
                                <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-700">Menunggu</span>
                            </p>
                        </div>
                    </li>
                </ul>

                <a href="#" class="mt-5 flex items-center justify-center gap-1 text-sm text-gray-400">
                    Lihat riwayat log sistem
                    <span class="material-symbols-outlined text-base!">chevron_right</span>
                </a>
            </div>
        </section>
    </div>
</x-layout>