<x-layout>
    <x-slot:title>{{ $title ?? 'Onecare' }}</x-slot:title>

    {{-- main container --}}
    <div class="min-h-screen flex flex-col gap-6 px-4 pb-28 sm:pb-6 sm:pl-24">
        {{-- navbar --}}
        <x-navbar></x-navbar>

        {{-- header --}}
        <x-header></x-header>

        @php
            $tugas = [
                'kode' => 'KLH-20261120-001',
                'judul' => 'Pipa Saluran AC Bocor & Menggenangi Lantai Kamar Utama',
                'status' => 'Menunggu',
                'prioritas' => 'Tinggi',
                'kategori' => 'AC & Sirkulasi',
                'tanggal' => '20 Nov 2026, 09:15 WIB (16 mnt lalu)',
                'tenant' => 'Siti Rahmawati',
                'email' => 'siti.rm@gmail.com',
                'hp' => '+62 812-8899-2341',
                'masa_sewa' => 's/d 31 Des 2027',
                'unit' => 'Tower B - Unit 0502 (Lantai 5)',
                'lokasi' => 'Kamar Tidur Utama — Plafon dekat jendela balkon',
                'tipe_hunian' => '2-Bedroom Suite',
            ];

            $hpDigits = preg_replace('/\D/', '', $tugas['hp']);
            if (str_starts_with($hpDigits, '0')) {
                $hpDigits = '62' . substr($hpDigits, 1);
            }
            $waUrl = 'https://wa.me/' . $hpDigits . '?text=' . rawurlencode(
                "Halo {$tugas['tenant']}, kami dari tim pengelola menindaklanjuti keluhan {$tugas['kode']} ({$tugas['judul']}) di unit {$tugas['unit']}."
            );
            $mailUrl = 'mailto:' . $tugas['email'] . '?subject=' . rawurlencode('Penanganan keluhan ' . $tugas['kode']);

            $fotos = [
                ['src' => asset('images/foto_ac_bocor_01.jpg'),   'nama' => 'foto_ac_bocor_01.jpg'],
                ['src' => asset('images/genangan_parket_02.jpg'), 'nama' => 'genangan_parket_02.jpg'],
            ];

            $riwayat = [
                [
                    'label' => 'Menunggu Penugasan',
                    'class' => 'bg-warning-100 text-warning-700',
                    'waktu' => 'Hari Ini, 09:30 WIB',
                    'judul' => 'Sistem Otomatis (Tiket Masuk)',
                    'isi'   => 'Laporan tiket berhasil divalidasi oleh sistem dan masuk ke dalam antrean disposisi teknisi Tower B.',
                ],
                [
                    'label' => 'Laporan Dibuat',
                    'class' => 'bg-neutral-100 text-neutral-600',
                    'waktu' => 'Hari Ini, 09:15 WIB',
                    'judul' => 'Siti Rahmawati (Tenant)',
                    'isi'   => 'Tiket pengaduan diterbitkan melalui portal tenant dengan prioritas Tinggi.',
                    'file'  => ['nama' => 'foto_ac_bocor_01.jpg', 'info' => '1.8 MB • Unggahan Awal'],
                ],
            ];
        @endphp

        {{-- bento grid --}}
        <section class="grid items-start gap-4 lg:grid-cols-2">

            {{-- ================= KOLOM KIRI: detail keluhan ================= --}}
            <div class="card shadow-sm">
                {{-- badges --}}
                <div class="flex flex-wrap items-center gap-2">
                    <span class="badge bg-neutral-100 font-mono text-neutral-500">KLH-20261120-001</span>
                    <span class="badge bg-warning-100 text-warning-700">Menunggu </span>
                    <span class="badge bg-danger-100 text-danger-600">prioritas Tinggi</span>
                    <span class="badge bg-primary-50 text-primary-700">AC &amp; Sirkulasi</span>
                </div>

                <p class="mt-2 flex items-center gap-1 text-xs text-neutral-400">
                    <span class="material-symbols-outlined text-[14px]!">schedule</span>
                    20 Nov 2026, 09:15 WIB (16 mnt lalu)
                </p>

                {{-- judul + deskripsi --}}
                <h1 class="mt-4 text-xl font-bold leading-snug">
                    Pipa Saluran AC Bocor &amp; Menggenangi Lantai Kamar Utama
                </h1>
                <p class="mt-2 text-sm leading-relaxed text-neutral-500">
                    Sejak tadi malam sekitar pukul 22.00, AC di kamar tidur utama mulai meneteskan air cukup deras
                    sampai membasahi lantai parket dan dinding mulai lembap. Suhu AC juga tidak dingin meskipun sudah
                    disetel di 18°C. Mohon penanganan teknisi segera sebelum merusak lantai kayu parket.
                </p>

                <x-detail.unit-lokasi :unit="$tugas['unit']" :lokasi="$tugas['lokasi']" :tipe-hunian="$tugas['tipe_hunian']" class="mt-5" />

                <x-detail.foto-bukti :fotos="$fotos" title="Foto Bukti Kerusakan dari Tenant" :count-label="count($fotos) . ' Foto Terlampir'" class="mt-5" />

                <x-detail.pelapor
                    :tenant="$tugas['tenant']"
                    :hp="$tugas['hp']"
                    :email="$tugas['email']"
                    :masa-sewa="$tugas['masa_sewa']"
                    :wa-url="$waUrl"
                    :mail-url="$mailUrl"
                    :hp-digits="$hpDigits"
                />

                {{-- aksi --}}
                <div class="mt-5 grid grid-cols-2 gap-2 sm:flex sm:items-center">
                    <button type="button" class="inline-flex h-11 items-center justify-center gap-1.5 rounded-full bg-danger-100 px-4 text-sm font-semibold text-danger-600 transition hover:bg-danger-100 sm:flex-1">
                        <span class="material-symbols-outlined text-[18px]!">close</span> Tolak Laporan
                    </button>
                    <button type="button" class="inline-flex h-11 items-center justify-center gap-1.5 rounded-full bg-tertiary px-5 text-sm font-semibold text-white transition hover:opacity-90 sm:flex-1" onclick="document.getElementById('modal-tugaskan').showModal()">
                        <span class="material-symbols-outlined text-[18px]!">engineering</span> Tugaskan Teknisi
                    </button>
                </div>
            </div>

            {{-- ================= KOLOM KANAN ================= --}}
            <div class="flex flex-col gap-4 lg:sticky lg:top-4">

                <x-detail.riwayat :items="$riwayat" title="Riwayat Tindak Lanjut" subtitle="Linimasa pembaruan status" :count-label="count($riwayat) . ' Aktivitas Tercatat'" />
            </div>
        </section>

        @php
            $teknisiList = [
                ['id' => 1, 'nama' => 'Hendra Kurniawan', 'status' => 'Tersedia', 'keahlian' => 'Spesialis AC & Pendingin',   'rating' => '4.9', 'selesai' => 52, 'aktif' => 1, 'foto' => asset('images/teknisi/hendra.jpg')],
                ['id' => 2, 'nama' => 'Rizky Pratama',    'status' => 'Tersedia', 'keahlian' => 'Kelistrikan & Mekanikal',    'rating' => '4.8', 'selesai' => 28, 'aktif' => 2, 'foto' => asset('images/teknisi/rizky.jpg')],
                ['id' => 3, 'nama' => 'Bambang Sudiro',   'status' => 'Bertugas', 'keahlian' => 'Plumbing & Sanitasi Air',    'rating' => '4.8', 'selesai' => 45, 'aktif' => 4, 'foto' => asset('images/teknisi/bambang.jpg')],
                ['id' => 4, 'nama' => 'Dimas Wahyudi',    'status' => 'Bertugas', 'keahlian' => 'Struktural & Fasilitas',     'rating' => '4.7', 'selesai' => 19, 'aktif' => 3, 'foto' => asset('images/teknisi/dimas.jpg')],
            ];

            $statusBadge = [
                'Tersedia' => 'bg-success-50 text-success-700',
                'Bertugas' => 'bg-warning-100 text-warning-700',
            ];
            $statusDot = [
                'Tersedia' => 'bg-success-700',
                'Bertugas' => 'bg-warning-600',
            ];
        @endphp

        {{-- ================= MODAL TUGASKAN TEKNISI ================= --}}
        <dialog id="modal-tugaskan"
                onclick="if (event.target === this) this.close()"
                class="m-auto w-[calc(100%-2rem)] max-w-md overflow-visible rounded-3xl bg-white p-0 shadow-xl backdrop:bg-black/40 backdrop:backdrop-blur-sm">

            <form method="POST" action="#" class="flex max-h-[90dvh] flex-col">
                @csrf
                <input type="hidden" name="keluhan_id" value="KLH-2023-0841">

                {{-- header --}}
                <div class="flex items-start gap-3 p-5 pb-4">
                    <div class="grid size-11 shrink-0 place-items-center rounded-full bg-primary-50 text-primary">
                        <span class="material-symbols-outlined">engineering</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h2 class="text-lg font-bold leading-tight">Tugaskan Teknisi</h2>
                        <p class="text-xs text-neutral-400">Pilih teknisi yang tersedia untuk menangani keluhan ini</p>
                    </div>
                    <button type="button" onclick="this.closest('dialog').close()"
                            class="grid size-8 shrink-0 place-items-center rounded-full bg-neutral-100 text-neutral-500 transition hover:bg-neutral-200"
                            aria-label="Tutup">
                        <span class="material-symbols-outlined text-[18px]!">close</span>
                    </button>
                </div>

                {{-- konten scroll --}}
                <div class="flex-1 overflow-y-auto px-5">

                    {{-- ringkasan tiket --}}
                    <div class="rounded-2xl bg-neutral-50 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-xs">
                                <span class="font-mono font-bold">KLH-2023-0841</span>
                                <span class="mx-1 text-neutral-300">•</span>
                                <span class="text-neutral-400">Hari ini, 14:15</span>
                            </p>
                            <span class="inline-flex items-center rounded-full bg-primary-50 px-2.5 py-1 text-[10px] font-semibold text-primary-700">
                                AC &amp; Sirkulasi
                            </span>
                        </div>
                        <p class="mt-2 text-sm font-medium">AC Mati &amp; Bocor di Ruang Tamu</p>
                        <p class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-xs text-neutral-500">
                            <span class="inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]!">apartment</span> Tower A – 1204
                            </span>
                            <span class="inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]!">person</span> Budi Santoso
                            </span>
                        </p>
                    </div>

                    {{-- tingkat prioritas --}}
                    <label for="prioritas-tugas" class="mt-5 block text-sm font-semibold">Tingkat Prioritas Penanganan</label>
                    <div class="relative mt-2">
                        <select id="prioritas-tugas" name="prioritas"
                                class="h-11 w-full appearance-none rounded-xl bg-neutral-50 pl-4 pr-10 text-sm font-medium ring-1 ring-neutral-100 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30">
                            <option value="tinggi" selected>Tinggi (Segera / &lt; 4 Jam)</option>
                            <option value="sedang">Sedang (&lt; 24 Jam)</option>
                            <option value="rendah">Rendah (&lt; 3 Hari)</option>
                        </select>
                        <span class="material-symbols-outlined pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[18px]! text-neutral-400">expand_more</span>
                    </div>

                    {{-- pilih teknisi --}}
                    <div class="mt-5 flex items-center justify-between gap-2">
                        <p class="text-sm font-semibold">
                            Pilih Teknisi <span class="font-normal text-neutral-400">({{ count($teknisiList) }} Terdaftar)</span>
                        </p>
                        <p class="hidden text-[11px] text-neutral-400 sm:block">Pilih salah satu teknisi yang kompeten &amp; tersedia</p>
                    </div>

                    <div class="mt-3 flex flex-col gap-2.5">
                        @foreach ($teknisiList as $t)
                            <label class="group flex cursor-pointer items-center gap-3 rounded-2xl border-2 border-transparent bg-neutral-50 p-3 transition hover:bg-neutral-100 has-checked:border-tertiary has-checked:bg-white has-checked:shadow-sm">
                                <input type="radio" name="teknisi_id" value="{{ $t['id'] }}" class="sr-only" required @checked($loop->first)>

                                {{-- avatar + dot status --}}
                                <div class="relative shrink-0">
                                    <img src="{{ $t['foto'] }}" alt="{{ $t['nama'] }}" class="size-11 rounded-full bg-neutral-200 object-cover">
                                    <span class="absolute -bottom-0.5 -right-0.5 size-3 rounded-full ring-2 ring-white {{ $statusDot[$t['status']] }}"></span>
                                </div>

                                {{-- info --}}
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                        <p class="text-sm font-bold">{{ $t['nama'] }}</p>
                                        <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $statusBadge[$t['status']] }}">{{ $t['status'] }}</span>
                                    </div>
                                    <p class="text-xs text-neutral-500">{{ $t['keahlian'] }}</p>
                                    <p class="mt-1 flex flex-wrap items-center gap-x-1.5 text-[11px] text-neutral-500">
                                        <span class="text-neutral-300">•</span>
                                        <span>{{ $t['selesai'] }} selesai</span>
                                        <span class="text-neutral-300">•</span>
                                        <span>{{ $t['aktif'] }} Tugas Aktif</span>
                                    </p>
                                </div>

                                {{-- indikator pilihan --}}
                                <span class="grid size-6 shrink-0 place-items-center rounded-full bg-neutral-100 text-transparent transition group-has-checked:bg-tertiary group-has-checked:text-white">
                                    <span class="material-symbols-outlined text-[16px]!">check</span>
                                </span>
                            </label>
                        @endforeach
                    </div>

                </div>

                {{-- footer --}}
                <div class="flex items-center justify-end gap-2 p-5 pt-4">
                    <button type="button" onclick="this.closest('dialog').close()"
                            class="h-11 rounded-full bg-neutral-100 px-5 text-sm font-semibold text-secondary transition hover:bg-neutral-200">
                        Batal
                    </button>
                    <button type="submit"
                            class="inline-flex h-11 flex-1 items-center justify-center gap-1.5 rounded-full bg-tertiary px-5 text-sm font-semibold text-white transition hover:opacity-90 sm:flex-none">
                        Tugaskan Teknisi
                        <span class="material-symbols-outlined text-[18px]!">arrow_forward</span>
                    </button>
                </div>
            </form>
        </dialog>
    </div>

    
</x-layout>