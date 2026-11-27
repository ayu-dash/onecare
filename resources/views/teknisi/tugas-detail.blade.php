<x-layout>
    <x-slot:title>{{ $title ?? 'Detail Tugas' }}</x-slot:title>

    <div class="min-h-screen flex flex-col gap-6 px-4 pb-28 sm:pb-6 sm:pl-24">
        <x-teknisi-navbar></x-teknisi-navbar>
        <x-header></x-header>

        @php
            $badge = 'inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-[11px] font-semibold';
            $tugas = [
                'kode' => $id ?? 'KLH-2026-0012',
                'judul' => 'AC kamar utama tidak dingin',
                'deskripsi' => 'AC di kamar tidur utama meneteskan air cukup deras dan tidak dingin meskipun sudah disetel di 18°C. Perlu pengecekan saluran pembuangan dan freon.',
                'status' => 'Diproses',
                'prioritas' => 'Tinggi',
                'kategori' => 'AC & Sirkulasi',
                'tanggal' => '25 Nov 2026, 09:15 WIB',
                'tenant' => 'Siti Rahmawati',
                'email' => 'siti.rahma@megaindo.co.id',
                'hp' => '+62 812-9842-1102',
                'unit' => 'Tower B - Unit 0502',
            ];

            // Nomor HP dinormalisasi ke format internasional (tanpa +) untuk link wa.me & tel:
            $hpDigits = preg_replace('/\D/', '', $tugas['hp']);
            if (str_starts_with($hpDigits, '0')) {
                $hpDigits = '62' . substr($hpDigits, 1);
            }
            $waPesan = "Halo {$tugas['tenant']}, saya teknisi yang menangani keluhan {$tugas['kode']} ({$tugas['judul']}) di unit {$tugas['unit']}.";
            $waUrl = 'https://wa.me/' . $hpDigits . '?text=' . rawurlencode($waPesan);
            $mailUrl = 'mailto:' . $tugas['email'] . '?subject=' . rawurlencode('Penanganan keluhan ' . $tugas['kode']);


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

            $fotos = [
                ['src' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=900&q=80', 'nama' => 'foto-ac-01.jpg'],
                ['src' => 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=900&q=80', 'nama' => 'foto-ac-02.jpg'],
            ];

            $riwayat = [
                ['label' => 'Diproses', 'class' => 'bg-primary-50 text-primary-700', 'waktu' => '25 Nov 2026, 10:30 WIB', 'judul' => 'Sedang Dikerjakan', 'isi' => 'Teknisi sedang melakukan pengecekan unit AC dan saluran pembuangan.'],
                ['label' => 'Menunggu', 'class' => 'bg-amber-100 text-amber-700', 'waktu' => '25 Nov 2026, 09:20 WIB', 'judul' => 'Tugas Diterima', 'isi' => 'Tugas ditugaskan oleh admin dan menunggu penanganan teknisi.'],
            ];

            $selectClass = 'h-11 w-full appearance-none rounded-xl bg-gray-100 pl-4 pr-10 text-sm font-medium text-gray-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30';
            $chevron = 'material-symbols-outlined pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[18px]! text-gray-400';
            $label = 'mb-1.5 block text-xs font-medium text-gray-700';
        @endphp

        <section class="grid items-start gap-4 lg:grid-cols-2">
            <div class="card shadow-sm">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="{{ $badge }} bg-gray-100 font-mono text-gray-500">{{ $tugas['kode'] }}</span>
                    <span class="{{ $badge }} {{ $statusClass[$tugas['status']] ?? 'bg-gray-100 text-gray-500' }}">{{ $tugas['status'] }}</span>
                    <span class="{{ $badge }} {{ $prioritasClass[$tugas['prioritas']] ?? 'bg-gray-100 text-gray-500' }}">Prioritas {{ $tugas['prioritas'] }}</span>
                    <span class="{{ $badge }} bg-blue-50 text-blue-700">{{ $tugas['kategori'] }}</span>
                </div>

                <p class="mt-2 flex items-center gap-1 text-xs text-gray-400">
                    <span class="material-symbols-outlined text-[14px]!">schedule</span> {{ $tugas['tanggal'] }}
                </p>

                <h2 class="mt-4 text-xl font-bold leading-snug text-gray-900">{{ $tugas['judul'] }}</h2>
                <p class="mt-2 text-sm leading-relaxed text-gray-500">{{ $tugas['deskripsi'] }}</p>

                <div class="mt-5 border-t-amber-200pt-5">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-400">Informasi Tenant & Lokasi</p>
                    <dl class="mt-3 grid gap-3 sm:grid-cols-2 text-sm">
                        <div>
                            <dt class="text-xs text-gray-400">Tenant</dt>
                            <dd class="font-medium text-gray-800">{{ $tugas['tenant'] }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-400">Unit</dt>
                            <dd class="font-medium text-gray-800">{{ $tugas['unit'] }}</dd>
                        </div>
                    </dl>

                    {{-- Kontak Tenant --}}
                    <div class="mt-5 border-t border-gray-100 pt-5">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-400">Kontak Tenant</p>

                        <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
                            <div>
                                <dt class="text-xs text-gray-400">Nomor HP</dt>
                                <dd class="font-medium text-gray-800">{{ $tugas['hp'] }}</dd>
                            </div>
                            <div class="min-w-0">
                                <dt class="text-xs text-gray-400">Email</dt>
                                <dd class="truncate font-medium text-gray-800" title="{{ $tugas['email'] }}">{{ $tugas['email'] }}</dd>
                            </div>
                        </dl>

                        <div class="mt-3 flex flex-wrap gap-2">
                            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex h-9 items-center gap-1.5 rounded-full bg-emerald-50 px-3 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100">
                                <span class="material-symbols-outlined text-[16px]!">chat</span> WhatsApp
                            </a>
                            <a href="tel:+{{ $hpDigits }}"
                               class="inline-flex h-9 items-center gap-1.5 rounded-full bg-blue-50 px-3 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">
                                <span class="material-symbols-outlined text-[16px]!">call</span> Telepon
                            </a>
                            <a href="{{ $mailUrl }}"
                               class="inline-flex h-9 items-center gap-1.5 rounded-full bg-primary-50 px-3 text-xs font-semibold text-primary-700 transition hover:bg-primary-100">
                                <span class="material-symbols-outlined text-[16px]!">mail</span> Email
                            </a>
                        </div>
                    </div>
                </div>

                <div class="mt-5">
                    <p class="flex items-center gap-2 text-sm font-semibold text-gray-800">
                        <span class="material-symbols-outlined text-[18px]! text-gray-500">image</span>
                        Foto Bukti
                        <span class="text-xs font-normal text-gray-400">({{ count($fotos) }} foto)</span>
                    </p>
                    <div class="mt-3 grid grid-cols-2 gap-3">
                        @foreach ($fotos as $foto)
                            <a href="{{ $foto['src'] }}" target="_blank" rel="noopener noreferrer"
                               class="group relative block aspect-4/3 overflow-hidden rounded-2xl bg-gray-200">
                                <img src="{{ $foto['src'] }}" alt="{{ $foto['nama'] }}"
                                     class="size-full object-cover transition duration-300 group-hover:scale-105">
                                <div class="absolute inset-x-0 bottom-0 flex items-center justify-between bg-linear-to-t from-black/60 to-transparent p-2 text-white">
                                    <span class="truncate text-[10px]">{{ $foto['nama'] }}</span>
                                    <span class="material-symbols-outlined text-[16px]!">zoom_in</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="mt-5">
                    <button type="button" onclick="document.getElementById('modal-update-status').showModal()"
                            class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-full bg-tertiary px-5 text-sm font-semibold text-white transition hover:opacity-90">
                        <span class="material-symbols-outlined text-[18px]!">edit_note</span> Perbarui Status
                    </button>
                </div>
            </div>

            <div class="card shadow-sm lg:sticky lg:top-4">
                <h2 class="text-lg font-bold text-gray-900">Riwayat Penanganan</h2>
           
                <ol class="relative mt-5 ml-2 border-l border-gray-200">
                    @foreach ($riwayat as $r)
                        <li class="relative pb-6 pl-6 last:pb-0">
                            <span class="absolute -left-[7px] top-1 grid size-3.5 place-items-center rounded-full bg-white ring-2 ring-primary">
                                <span class="size-1.5 rounded-full bg-primary"></span>
                            </span>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="{{ $badge }} {{ $r['class'] }}">{{ $r['label'] }}</span>
                                <span class="text-[11px] text-gray-400">{{ $r['waktu'] }}</span>
                            </div>
                            <p class="mt-2 text-sm font-bold text-gray-800">{{ $r['judul'] }}</p>
                            <p class="mt-0.5 text-xs leading-relaxed text-gray-500">{{ $r['isi'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    </div>

    <x-modal-update-status
        :subtitle="$tugas['kode'] . ' — ' . $tugas['judul']"
        :current-status="$tugas['status']"
    />
</x-layout>