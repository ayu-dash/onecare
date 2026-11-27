<x-layout>
    <x-slot:title>{{ $title ?? 'Onecare' }}</x-slot:title>

    {{-- main container --}}
    <x-page role="admin">

          {{-- bento grid --}}
        <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <x-stat-card label="Total Tenant" value="128" icon="people" icon-class="bg-primary-50 text-primary" />
            <x-stat-card label="Tenant Aktif" value="14" icon="person_check" icon-class="bg-success-50 text-success-700" />
            <x-stat-card label="Tenant Non-Aktif" value="23" icon="person_off" icon-class="bg-neutral-100 text-neutral-500" />
            <x-stat-card label="Masa Berakhir < 30 hari" value="91" icon="person_alert" icon-class="bg-warning-100 text-warning-600" />


            {{-- ================= KELOLA TENANT ================= --}}
            @php
                // 'unit_kode' harus sama dengan value di <option> modal, 'mulai_iso' & 'akhir_iso' format Y-m-d untuk input date
                $tenants = [
                    ['id' => 1, 'nama' => 'Siti Rahmawati',      'hp' => '+62 812-9842-1102', 'email' => 'siti.rahma@megaindo.co.id',       'usaha' => 'PT Mega Kreasi Indonesia',   'tipe' => null,          'unit' => 'Tower B – 0502', 'unit_kode' => 'B-0502', 'lantai' => 'Lt. 5',     'ikon' => 'apartment',  'mulai' => '01 Jan 2024', 'mulai_iso' => '2024-01-01', 'akhir' => '31 Des 2026', 'akhir_iso' => '2026-12-31', 'status' => 'Aktif',    'segera' => false, 'foto' => asset('images/tenant/siti.jpg')],
                    ['id' => 2, 'nama' => 'Hendro Kusumo',       'hp' => '+62 821-3310-9941', 'email' => 'hendro.k@cendanagroup.id',        'usaha' => 'Cendana Tech Hub',           'tipe' => null,          'unit' => 'Tower A – 1201', 'unit_kode' => 'A-1201', 'lantai' => 'Lt. 12',    'ikon' => 'apartment',  'mulai' => '15 Mar 2023', 'mulai_iso' => '2023-03-15', 'akhir' => '14 Mar 2025', 'akhir_iso' => '2025-03-14', 'status' => 'Aktif',    'segera' => true,  'foto' => asset('images/tenant/hendro.jpg')],
                    ['id' => 3, 'nama' => 'Dewi Lestari',        'hp' => '+62 878-5541-0231', 'email' => 'dewi.lestari@gmail.com',          'usaha' => null,                         'tipe' => 'Residensial', 'unit' => 'Tower B – 0701', 'unit_kode' => 'B-0701', 'lantai' => 'Lt. 8',     'ikon' => 'home',       'mulai' => '01 Jun 2024', 'mulai_iso' => '2024-06-01', 'akhir' => '31 Mei 2026', 'akhir_iso' => '2026-05-31', 'status' => 'Aktif',    'segera' => false, 'foto' => null],
                    ['id' => 4, 'nama' => 'Budi Santoso',        'hp' => '+62 811-2099-4411', 'email' => 'contact@arthamedia.co.id',        'usaha' => 'PT Artha Graha Mediatama',   'tipe' => null,          'unit' => 'Ruko Blok C-08', 'unit_kode' => 'RK-C08', 'lantai' => null,        'ikon' => 'storefront', 'mulai' => '01 Feb 2022', 'mulai_iso' => '2022-02-01', 'akhir' => '31 Jan 2027', 'akhir_iso' => '2027-01-31', 'status' => 'Aktif',    'segera' => false, 'foto' => asset('images/tenant/budi.jpg')],
                    ['id' => 5, 'nama' => 'Kevin Wijaya',        'hp' => '+62 813-7740-9283', 'email' => 'kevin.wijaya@outlook.com',        'usaha' => null,                         'tipe' => 'Residensial', 'unit' => 'Tower A – 0310', 'unit_kode' => 'A-0310', 'lantai' => 'Lt. 3',     'ikon' => 'home',       'mulai' => '10 Okt 2024', 'mulai_iso' => '2024-10-10', 'akhir' => '09 Okt 2025', 'akhir_iso' => '2025-10-09', 'status' => 'Nonaktif', 'segera' => false, 'foto' => null],
                    ['id' => 6, 'nama' => 'Nadia Pratama',       'hp' => '+62 856-1188-3012', 'email' => 'nadia@kopinusantara.id',          'usaha' => 'CV Kopi Nusantara Sejahtera', 'tipe' => null,         'unit' => 'Ruko Blok A-02', 'unit_kode' => 'RK-A02', 'lantai' => 'Ground',    'ikon' => 'local_cafe', 'mulai' => '01 Agu 2023', 'mulai_iso' => '2023-08-01', 'akhir' => '31 Jul 2026', 'akhir_iso' => '2026-07-31', 'status' => 'Aktif',    'segera' => false, 'foto' => null],
                    ['id' => 7, 'nama' => 'Ir. Bambang Suryono', 'hp' => '+62 815-4422-9010', 'email' => 'bambang.s@mitrakonstruksi.com', 'usaha' => 'Mitra Solusi Konstruksi',   'tipe' => null,          'unit' => 'Tower B – 1505', 'unit_kode' => 'B-1505', 'lantai' => 'Lt. 15',    'ikon' => 'apartment',  'mulai' => '01 Jan 2025', 'mulai_iso' => '2025-01-01', 'akhir' => '31 Des 2025', 'akhir_iso' => '2025-12-31', 'status' => 'Aktif',    'segera' => false, 'foto' => null],
                ];

                $th = 'px-3 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-neutral-500 whitespace-nowrap';
                $td = 'px-3 py-4 text-sm text-secondary align-middle';
                // style field untuk modal tambah / edit tenant
            @endphp

            <div class="card shadow-sm col-span-full">
                {{-- header + filter --}}
                <div class="flex flex-wrap items-center gap-3">
                    <div class="w-full">
                        <h2 class="text-xl font-bold">Kelola Tenant</h2>
                    </div>

                    <form method="GET" class="flex w-full flex-wrap items-center gap-3">
                        {{-- search --}}
                        <label class="relative min-w-0 basis-full lg:basis-0 lg:flex-1">
                            <span class="material-symbols-outlined pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[20px]! text-neutral-400">search</span>
                            <input type="search" name="q" value="{{ request('q') }}"
                                   placeholder="Cari nama, email, unit..."
                                   class="h-11 w-full rounded-full bg-neutral-100 pl-11 pr-4 text-sm placeholder:text-neutral-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30">
                        </label>

                        {{-- lokasi unit --}}
                        <div class="relative w-full sm:w-auto sm:flex-1 lg:flex-none lg:w-48">
                            <select name="lokasi" class="select-filter">
                                <option value="">Semua Lokasi Unit</option>
                                <option value="tower-a" @selected(request('lokasi') === 'tower-a')>Tower A</option>
                                <option value="tower-b" @selected(request('lokasi') === 'tower-b')>Tower B</option>
                                <option value="ruko"    @selected(request('lokasi') === 'ruko')>Ruko</option>
                            </select>
                            <span class="material-symbols-outlined select-chevron">expand_more</span>
                        </div>

                        {{-- status --}}
                        <div class="relative w-full sm:w-auto sm:flex-1 lg:flex-none lg:w-40">
                            <select name="status" class="select-filter">
                                <option value="">Semua Status</option>
                                <option value="aktif"    @selected(request('status') === 'aktif')>Aktif</option>
                                <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
                            </select>
                            <span class="material-symbols-outlined select-chevron">expand_more</span>
                        </div>

                        {{-- tambah tenant (buka modal) --}}
                        <button type="button" id="btn-tambah-tenant"
                                class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-full bg-tertiary px-5 text-sm font-semibold text-white transition hover:opacity-90 sm:w-auto">
                            <span class="material-symbols-outlined text-[18px]!">person_add</span> Tambah Tenant
                        </button>
                    </form>
                </div>

                {{-- tabel --}}
                <x-data-table min-width="min-w-[900px]" class="mt-6">
                    <x-slot:head>
                        <th class="table-th">Nama &amp; Kontak</th>
                        <th class="table-th">Nama Usaha / Tipe</th>
                        <th class="table-th">Unit Sewa</th>
                        <th class="table-th">Masa Sewa</th>
                        <th class="table-th w-px">Status</th>
                        <th class="table-th w-px text-right">Aksi</th>
                    </x-slot:head>

                    @foreach ($tenants as $t)
                        @php
                            $nonaktif = $t['status'] === 'Nonaktif';

                            // data yang dikirim ke modal edit
                            $payload = [
                                'nama'       => $t['nama'],
                                'email'      => $t['email'],
                                'hp'         => $t['hp'],
                                'usaha'      => $t['usaha'],
                                'unit'       => $t['unit_kode'],
                                'mulai'      => $t['mulai_iso'],
                                'akhir'      => $t['akhir_iso'],
                                'foto'       => $t['foto'],
                                'update_url' => '#', // ganti: route('tenant.update', $t['id'])
                            ];
                        @endphp
                        <tr class="transition hover:bg-neutral-50 {{ $t['segera'] ? 'bg-warning-50/40' : '' }} {{ $nonaktif ? 'opacity-60' : '' }}">
                            {{-- nama, email & kontak --}}
                            <td class="table-td">
                                <div class="flex items-center gap-3">
                                    {{-- foto, fallback DiceBear (inisial) --}}
                                    <img src="{{ $t['foto'] ?? 'https://api.dicebear.com/10.x/initials/svg?seed=' . urlencode($t['nama']) }}"
                                         alt="{{ $t['nama'] }}"
                                         class="size-10 shrink-0 rounded-full bg-neutral-200 object-cover">
                                    <div class="min-w-0">
                                        <p class="whitespace-nowrap text-sm font-bold">{{ $t['nama'] }}</p>
                                        <p class="text-[11px] text-neutral-500">{{ $t['email'] }}</p>
                                        <p class="text-[11px] text-neutral-400">{{ $t['hp'] }}</p>
                                    </div>
                                </div>
                            </td>

                            {{-- usaha / tipe --}}
                            <td class="table-td max-w-[180px]">
                                @if ($t['usaha'])
                                    <p class="text-sm font-bold leading-snug">{{ $t['usaha'] }}</p>
                                @else
                                    <p class="text-neutral-400">-</p>
                                    <p class="text-[11px] italic text-neutral-400">({{ $t['tipe'] }})</p>
                                @endif
                            </td>

                            {{-- unit sewa (tanpa background) --}}
                            <td class="table-td">
                                <div class="flex items-center gap-2 text-xs font-medium">
                                    <span class="material-symbols-outlined text-[18px]! text-primary">{{ $t['ikon'] }}</span>
                                    <span class="leading-tight">
                                        {{ $t['unit'] }}
                                        @if ($t['lantai'])
                                            <span class="block text-neutral-400">({{ $t['lantai'] }})</span>
                                        @endif
                                    </span>
                                </div>
                            </td>

                            {{-- masa sewa (satu baris) --}}
                            <td class="table-td whitespace-nowrap text-xs text-neutral-600">
                                <p>{{ $t['mulai'] }} – {{ $t['akhir'] }}</p>
                                @if ($t['segera'])
                                    <p class="mt-1 inline-flex items-center gap-1 rounded-full bg-warning-100 px-2 py-0.5 text-[10px] font-semibold text-warning-700">
                                        <span class="material-symbols-outlined text-[12px]!">hourglass_top</span>
                                        Segera Berakhir (&lt; 30 hr)
                                    </p>
                                @endif
                            </td>

                            {{-- status (tanpa dot) --}}
                            <td class="table-td whitespace-nowrap">
                                <x-badge type="status" :value="$t['status']" />
                            </td>

                            {{-- aksi (tanpa kunci) --}}
                            <td class="table-td">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('tenant.show', $loop->iteration) }}" class="btn-icon text-neutral-500 hover:bg-neutral-100" aria-label="Lihat">
                                        <span class="material-symbols-outlined text-[18px]!">visibility</span>
                                    </a>
                                    <button type="button" data-edit-tenant data-tenant="{{ json_encode($payload) }}"
                                            class="btn-icon text-primary hover:bg-primary-50" aria-label="Ubah">
                                        <span class="material-symbols-outlined text-[18px]!">edit</span>
                                    </button>
                                    <button type="button"
                                            data-delete-tenant
                                            data-delete-name="{{ $t['nama'] }}"
                                            data-delete-url="#"
                                            class="btn-icon text-danger-500 hover:bg-danger-50" aria-label="Hapus">
                                        <span class="material-symbols-outlined text-[18px]!">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                    <x-slot:footer>
                        <x-pagination from="1" to="7" total="148" label="tenant">
                            <button type="button" disabled class="grid size-9 place-items-center rounded-full bg-neutral-100 text-neutral-400 disabled:cursor-not-allowed" aria-label="Sebelumnya">
                                <span class="material-symbols-outlined text-[20px]">chevron_left</span>
                            </button>
                            <a href="#" class="grid size-9 place-items-center rounded-full bg-secondary text-sm font-semibold text-white" aria-current="page">1</a>
                            <a href="#" class="grid size-9 place-items-center rounded-full text-sm font-medium text-secondary transition hover:bg-neutral-100">2</a>
                            <a href="#" class="grid size-9 place-items-center rounded-full text-sm font-medium text-secondary transition hover:bg-neutral-100">3</a>
                            <span class="grid size-9 place-items-center text-sm text-neutral-400">…</span>
                            <a href="#" class="grid size-9 place-items-center rounded-full text-sm font-medium text-secondary transition hover:bg-neutral-100">22</a>
                            <a href="#" class="grid size-9 place-items-center rounded-full bg-neutral-100 text-neutral-600 transition hover:bg-neutral-200" aria-label="Berikutnya">
                                <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                            </a>
                        </x-pagination>
                    </x-slot:footer>
                </x-data-table>
            </div>
        </section>
    </div>

    {{-- ================= MODAL TAMBAH / EDIT TENANT ================= --}}
    <dialog id="modal-tenant"
            class="m-auto w-[calc(100%-2rem)] max-w-xl overflow-hidden rounded-3xl bg-white p-0 shadow-2xl backdrop:bg-black/40 backdrop:backdrop-blur-sm">
        <form method="POST" action="#" enctype="multipart/form-data" id="form-tenant"
              data-store-action="#"
              class="flex max-h-[90vh] flex-col">
            @csrf
            {{-- aktif hanya saat mode edit --}}
            <input type="hidden" name="_method" value="PUT" id="form-method" disabled>
            {{-- 1 = foto lama dihapus --}}
            <input type="hidden" name="hapus_foto" value="0" id="hapus-foto">

            {{-- header modal --}}
            <div class="flex items-center gap-4 border-b border-neutral-100 px-6 py-5">
                <div class="grid size-12 shrink-0 place-items-center rounded-full bg-primary-50 text-primary">
                    <span class="material-symbols-outlined" id="modal-ikon">person_add</span>
                </div>
                <div class="min-w-0 flex-1">
                    <h3 class="text-lg font-bold" id="modal-judul">Tambah Tenant Baru</h3>
                    <p class="text-xs text-neutral-500" id="modal-sub">Daftarkan tenant baru dan hubungkan langsung dengan unit gedung</p>
                </div>
                <button type="button" data-tutup-modal
                        class="grid size-9 shrink-0 place-items-center rounded-full bg-neutral-100 text-neutral-500 transition hover:bg-neutral-200"
                        aria-label="Tutup">
                    <span class="material-symbols-outlined text-[20px]!">close</span>
                </button>
            </div>

            {{-- isi form (scroll) --}}
            <div class="flex-1 space-y-4 overflow-y-auto px-6 py-5">

                {{-- foto profil --}}
                <div class="flex items-center gap-4">
                    <img id="foto-preview"
                         src="https://api.dicebear.com/10.x/adventurer-neutral/svg?seed=Tenant"
                         alt="Foto profil"
                         class="size-20 shrink-0 rounded-full bg-neutral-100 object-cover">

                    <div>
                        <p class="text-xs font-medium text-secondary">Foto Profil <span class="text-neutral-400">(Opsional)</span></p>

                        <div class="mt-2 flex items-center gap-2">
                            <label class="inline-flex h-9 cursor-pointer items-center gap-2 rounded-full bg-neutral-100 px-4 text-xs font-semibold text-secondary transition hover:bg-neutral-200">
                                <span class="material-symbols-outlined text-[18px]!">upload</span>
                                Unggah Foto
                                <input type="file" name="foto" id="foto-input" accept="image/png,image/jpeg,image/webp" class="sr-only">
                            </label>
                            <button type="button" id="foto-hapus"
                                    class="hidden h-9 rounded-full px-3 text-xs font-semibold text-danger-500 transition hover:bg-danger-50">
                                Hapus
                            </button>
                        </div>

                        <p class="mt-1 text-[11px] text-neutral-400">JPG, PNG, WebP. Maks 2 MB. Kosongkan untuk avatar otomatis.</p>
                    </div>
                </div>

                {{-- nama lengkap --}}
                <div>
                    <label for="tenant-nama" class="field-label">Nama Lengkap / PIC <span class="text-danger-500">*</span></label>
                    <input type="text" id="tenant-nama" name="nama" required class="input" placeholder="Nama lengkap penanggung jawab">
                </div>

                {{-- email + hp --}}
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="tenant-email" class="field-label">Email <span class="text-danger-500">*</span></label>
                        <div class="relative">
                            <span class="material-symbols-outlined input-icon">mail</span>
                            <input type="email" id="tenant-email" name="email" required class="input pl-10 pr-4" placeholder="nama@email.com">
                        </div>
                    </div>
                    <div>
                        <label for="tenant-hp" class="field-label">Nomor HP / WhatsApp <span class="text-danger-500">*</span></label>
                        <div class="relative">
                            <span class="material-symbols-outlined input-icon">call</span>
                            <input type="tel" id="tenant-hp" name="hp" required class="input pl-10 pr-4" placeholder="0812-0000-0000">
                        </div>
                    </div>
                </div>

                {{-- usaha + unit --}}
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="tenant-usaha" class="field-label">Nama Usaha <span class="font-normal text-neutral-400">(Opsional)</span></label>
                        <input type="text" id="tenant-usaha" name="usaha" class="input" placeholder="PT / CV / nama usaha">
                    </div>
                    <div>
                        <label for="tenant-unit" class="field-label">Unit Gedung <span class="text-danger-500">*</span></label>
                        <div class="relative">
                            <select id="tenant-unit" name="unit" required class="select">
                                <option value="" disabled selected>Pilih unit</option>
                                <optgroup label="Tower A">
                                    <option value="A-0310">Tower A - Unit 0310 (Lt. 3)</option>
                                    <option value="A-1201">Tower A - Unit 1201 (Lt. 12)</option>
                                </optgroup>
                                <optgroup label="Tower B">
                                    <option value="B-0502">Tower B - Unit 0502 (Lt. 5)</option>
                                    <option value="B-0701">Tower B - Unit 0701 (Lt. 8)</option>
                                    <option value="B-1505">Tower B - Unit 1505 (Lt. 15)</option>
                                </optgroup>
                                <optgroup label="Ruko">
                                    <option value="RK-A02">Ruko Blok A-02 (Ground)</option>
                                    <option value="RK-C08">Ruko Blok C-08</option>
                                </optgroup>
                            </select>
                            <span class="material-symbols-outlined select-chevron">expand_more</span>
                        </div>
                    </div>
                </div>

                {{-- tanggal sewa --}}
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="tenant-mulai" class="field-label">Tanggal Mulai Sewa <span class="text-danger-500">*</span></label>
                        <div class="relative">
                            <span class="material-symbols-outlined input-icon">calendar_month</span>
                            <input type="date" id="tenant-mulai" name="mulai" required class="input pl-10 pr-4">
                        </div>
                    </div>
                    <div>
                        <label for="tenant-akhir" class="field-label">Tanggal Akhir Sewa <span class="text-danger-500">*</span></label>
                        <div class="relative">
                            <span class="material-symbols-outlined input-icon">event</span>
                            <input type="date" id="tenant-akhir" name="akhir" required class="input pl-10 pr-4">
                        </div>
                    </div>
                </div>

                {{-- password --}}
                <div>
                    <div class="mb-1.5 flex items-center justify-between">
                        <label for="tenant-password" class="text-xs font-medium text-secondary">
                            <span id="password-label">Password Awal Akun</span>
                            <span id="password-wajib" class="text-danger-500">*</span>
                        </label>
                        <button type="button" id="btn-generate-password"
                                class="inline-flex items-center gap-1 text-xs font-semibold text-primary transition hover:opacity-80">
                            <span class="material-symbols-outlined text-[16px]!">auto_fix_high</span> Buat Otomatis
                        </button>
                    </div>
                    <div class="relative">
                        <span class="material-symbols-outlined input-icon">key</span>
                        <input type="password" id="tenant-password" name="password" required minlength="8"
                               class="input pl-10 pr-11 font-semibold" autocomplete="new-password">
                        <button type="button" id="btn-toggle-password"
                                class="absolute right-3 top-1/2 grid size-8 -translate-y-1/2 place-items-center rounded-full text-neutral-400 transition hover:bg-neutral-200"
                                aria-label="Tampilkan password">
                            <span class="material-symbols-outlined text-[18px]!">visibility</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- footer modal --}}
            <div class="flex items-center justify-end gap-3 border-t border-neutral-100 px-6 py-4">
                <button type="button" data-tutup-modal
                        class="h-11 rounded-full bg-neutral-100 px-6 text-sm font-semibold text-secondary transition hover:bg-neutral-200">
                    Batal
                </button>
                <button type="submit"
                        class="inline-flex h-11 items-center gap-2 rounded-full bg-tertiary px-6 text-sm font-semibold text-white transition hover:opacity-90">
                    <span class="material-symbols-outlined text-[18px]!" id="submit-ikon">check_circle</span>
                    <span id="submit-label">Simpan Tenant</span>
                </button>
            </x-page>
        </form>
    </dialog>

    <x-modal-delete
        id="modal-hapus-tenant"
        title="Hapus Tenant"
        message="Apakah Anda yakin ingin menghapus tenant ini? Tindakan ini tidak dapat dibatalkan."
        action="#"
    />

    <script>
        (() => {
            const modal       = document.getElementById('modal-tenant');
            const form        = document.getElementById('form-tenant');
            const methodInput = document.getElementById('form-method');
            const hapusInput  = document.getElementById('hapus-foto');
            const namaInput   = document.getElementById('tenant-nama');
            const fotoInput   = document.getElementById('foto-input');
            const fotoPreview = document.getElementById('foto-preview');
            const fotoHapus   = document.getElementById('foto-hapus');
            const pwInput     = document.getElementById('tenant-password');
            const pwLabel     = document.getElementById('password-label');
            const pwWajib     = document.getElementById('password-wajib');
            const btnGenerate = document.getElementById('btn-generate-password');
            const btnToggle   = document.getElementById('btn-toggle-password');
            const el = (id) => document.getElementById(id);

            let objectUrl = null;
            let fotoAsli  = null; // url foto yang sudah tersimpan (mode edit)

            // ---------- avatar (DiceBear sebagai fallback) ----------
            const dicebear = (seed) =>
                'https://api.dicebear.com/10.x/adventurer-neutral/svg?seed=' + encodeURIComponent(seed || 'Tenant');

            const resetAvatar = () => { fotoPreview.src = dicebear(namaInput.value.trim()); };

            namaInput.addEventListener('input', () => {
                if (!fotoInput.files.length && !fotoAsli) resetAvatar();
            });

            fotoInput.addEventListener('change', () => {
                const file = fotoInput.files[0];
                if (!file) return;

                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran foto maksimal 2 MB');
                    fotoInput.value = '';
                    return;
                }

                if (objectUrl) URL.revokeObjectURL(objectUrl);
                objectUrl = URL.createObjectURL(file);
                fotoPreview.src = objectUrl;
                hapusInput.value = '0';
                fotoHapus.classList.remove('hidden');
            });

            fotoHapus.addEventListener('click', () => {
                fotoInput.value = '';
                if (fotoAsli) hapusInput.value = '1';
                fotoAsli = null;
                fotoHapus.classList.add('hidden');
                resetAvatar();
            });

            // ---------- password ----------
            const generatePassword = () => {
                const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
                const rand = Array.from(crypto.getRandomValues(new Uint8Array(6)))
                    .map((n) => chars[n % chars.length]).join('');
                pwInput.value = 'Tenant-' + rand + '#' + new Date().getFullYear();
            };

            btnGenerate.addEventListener('click', generatePassword);

            btnToggle.addEventListener('click', () => {
                const tampil = pwInput.type === 'password';
                pwInput.type = tampil ? 'text' : 'password';
                btnToggle.querySelector('span').textContent = tampil ? 'visibility_off' : 'visibility';
            });

            // ---------- mode tambah / edit ----------
            const setMode = (mode) => {
                const edit = mode === 'edit';

                el('modal-ikon').textContent  = edit ? 'edit' : 'person_add';
                el('modal-judul').textContent = edit ? 'Ubah Data Tenant' : 'Tambah Tenant Baru';
                el('modal-sub').textContent   = edit
                    ? 'Perbarui data tenant dan unit gedung yang disewa'
                    : 'Daftarkan tenant baru dan hubungkan langsung dengan unit gedung';
                el('submit-ikon').textContent  = edit ? 'save' : 'check_circle';
                el('submit-label').textContent = edit ? 'Simpan Perubahan' : 'Simpan Tenant';

                methodInput.disabled = !edit;

                // password: wajib saat tambah, opsional saat edit
                pwInput.required = !edit;
                pwInput.minLength = 8;
                pwLabel.textContent = edit ? 'Password Baru (Opsional)' : 'Password Awal Akun';
                pwWajib.classList.toggle('hidden', edit);
                pwInput.placeholder = edit ? 'Kosongkan jika tidak diubah' : '';
            };

            const resetForm = () => {
                form.reset();
                form.action = form.dataset.storeAction;
                if (objectUrl) { URL.revokeObjectURL(objectUrl); objectUrl = null; }
                fotoAsli = null;
                hapusInput.value = '0';
                fotoHapus.classList.add('hidden');
                pwInput.type = 'password';
                btnToggle.querySelector('span').textContent = 'visibility';
                setMode('tambah');
                resetAvatar();
            };

            // ---------- buka modal: tambah ----------
            el('btn-tambah-tenant').addEventListener('click', () => {
                resetForm();
                generatePassword();
                modal.showModal();
            });

            // ---------- buka modal: edit ----------
            document.querySelectorAll('[data-edit-tenant]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const t = JSON.parse(btn.dataset.tenant);

                    resetForm();
                    setMode('edit');
                    form.action = t.update_url;

                    namaInput.value             = t.nama ?? '';
                    el('tenant-email').value    = t.email ?? '';
                    el('tenant-hp').value       = t.hp ?? '';
                    el('tenant-usaha').value    = t.usaha ?? '';
                    el('tenant-unit').value     = t.unit ?? '';
                    el('tenant-mulai').value    = t.mulai ?? '';
                    el('tenant-akhir').value    = t.akhir ?? '';

                    if (t.foto) {
                        fotoAsli = t.foto;
                        fotoPreview.src = t.foto;
                        fotoHapus.classList.remove('hidden');
                    } else {
                        resetAvatar();
                    }

                    modal.showModal();
                });
            });

            // ---------- hapus tenant ----------
            const deleteModal = document.getElementById('modal-hapus-tenant');
            const deleteForm  = document.getElementById('modal-hapus-tenant-form');
            const deleteMsg   = document.getElementById('modal-hapus-tenant-message');
            document.querySelectorAll('[data-delete-tenant]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const nama = btn.dataset.deleteName || 'tenant ini';
                    const url  = btn.dataset.deleteUrl || '#';
                    if (deleteForm) deleteForm.action = url;
                    if (deleteMsg) deleteMsg.textContent = `Apakah Anda yakin ingin menghapus ${nama}? Tindakan ini tidak dapat dibatalkan.`;
                    deleteModal?.showModal();
                });
            });

            // ---------- tutup modal ----------
            modal.querySelectorAll('[data-tutup-modal]').forEach((b) =>
                b.addEventListener('click', () => modal.close())
            );

            // klik area gelap (backdrop) menutup modal
            modal.addEventListener('click', (e) => {
                if (e.target === modal) modal.close();
            });

            modal.addEventListener('close', resetForm);
        })();
    </script>
</x-layout>