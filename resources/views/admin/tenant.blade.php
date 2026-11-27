<x-layout>
    <x-slot:title>{{ $title ?? 'Tenant' }}</x-slot:title>

    <x-page :role="auth()->user()->role">
        @if($canView ?? true)
        <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <x-stat-card label="Total Tenant" :value="$stats['total']" icon="people" icon-class="bg-primary-50 text-primary" />
            <x-stat-card label="Tenant Aktif" :value="$stats['aktif']" icon="person_check" icon-class="bg-success-50 text-success-700" />
            <x-stat-card label="Tenant Non-Aktif" :value="$stats['nonaktif']" icon="person_off" icon-class="bg-neutral-100 text-neutral-500" />
            <x-stat-card label="Kedaluwarsa" :value="$stats['kedaluwarsa']" icon="event_busy" icon-class="bg-danger-50 text-danger-600" />

            <div class="card shadow-sm col-span-full">
                <div class="flex flex-wrap items-center gap-3">
                    <div class="w-full">
                        <h2 class="text-xl font-bold">Kelola Tenant</h2>
                    </div>

                    <form method="GET" class="flex w-full flex-wrap items-center gap-3">
                        <label class="relative min-w-0 basis-full lg:basis-0 lg:flex-1">
                            <span class="material-symbols-outlined pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[20px]! text-neutral-400">search</span>
                            <input type="search" name="q" value="{{ request('q') }}"
                                   placeholder="Cari nama, email, unit..."
                                   class="h-11 w-full rounded-full bg-neutral-100 pl-11 pr-4 text-sm placeholder:text-neutral-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30">
                        </label>

                        <div class="relative w-full sm:w-auto sm:flex-1 lg:flex-none lg:w-48">
                            <select name="lokasi" class="select-filter">
                                <option value="">Semua Lokasi Unit</option>
                                <option value="tower-a" @selected(request('lokasi') === 'tower-a')>Tower A</option>
                                <option value="tower-b" @selected(request('lokasi') === 'tower-b')>Tower B</option>
                                <option value="tower-c" @selected(request('lokasi') === 'tower-c')>Tower C</option>
                                <option value="ruko" @selected(request('lokasi') === 'ruko')>Ruko</option>
                            </select>
                            <span class="material-symbols-outlined select-chevron">expand_more</span>
                        </div>

                        <div class="relative w-full sm:w-auto sm:flex-1 lg:flex-none lg:w-40">
                            <select name="status" class="select-filter">
                                <option value="">Semua Status</option>
                                <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                                <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
                                <option value="kedaluwarsa" @selected(request('status') === 'kedaluwarsa')>Kedaluwarsa</option>
                            </select>
                            <span class="material-symbols-outlined select-chevron">expand_more</span>
                        </div>

                        <button type="submit" class="sr-only">Filter</button>

                        @can('tenants.create')
                        <button type="button" id="btn-tambah-tenant"
                                class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-full bg-tertiary px-5 text-sm font-semibold text-white transition hover:opacity-90 sm:w-auto">
                            <span class="material-symbols-outlined text-[18px]!">person_add</span> Tambah Tenant
                        </button>
                        @endcan
                    </form>
                </div>

                <x-data-table min-width="min-w-[900px]" class="mt-6">
                    <x-slot:head>
                        <th class="table-th">Nama &amp; Kontak</th>
                        <th class="table-th">Nama Usaha / Tipe</th>
                        <th class="table-th">Unit Sewa</th>
                        <th class="table-th">Masa Sewa</th>
                        <th class="table-th w-px">Status</th>
                        <th class="table-th w-px text-right">Aksi</th>
                    </x-slot:head>

                    @forelse ($tenants as $t)
                        @php
                            $nama = $t->user?->name ?? '-';
                            $email = $t->user?->email ?? '-';
                            $isActive = (bool) $t->user?->is_active;
                            $isExpired = $t->tanggal_akhir_sewa?->isBefore(now()->startOfDay()) ?? false;
                            $segera = $isActive && ! $isExpired && $t->tanggal_akhir_sewa && now()->startOfDay()->diffInDays($t->tanggal_akhir_sewa->startOfDay(), false) <= 30 && now()->startOfDay()->diffInDays($t->tanggal_akhir_sewa->startOfDay(), false) >= 0;
                            $statusLabel = $isExpired ? 'Kedaluwarsa' : ($isActive ? 'Aktif' : 'Nonaktif');
                            $payload = [
                                'nama' => $nama,
                                'email' => $email,
                                'hp' => $t->no_hp,
                                'usaha' => $t->nama_usaha,
                                'unit' => $t->unit_id,
                                'mulai' => $t->tanggal_mulai_sewa?->format('Y-m-d'),
                                'akhir' => $t->tanggal_akhir_sewa?->format('Y-m-d'),
                                'foto' => $t->foto ? asset('storage/' . $t->foto) : null,
                                'update_url' => route('tenant.update', $t),
                            ];
                        @endphp
                        <tr class="transition hover:bg-neutral-50 {{ $segera ? 'bg-warning-50/40' : '' }} {{ (! $isActive || $isExpired) ? 'opacity-60' : '' }}">
                            <td class="table-td">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $t->foto ? asset('storage/' . $t->foto) : 'https://api.dicebear.com/10.x/adventurer-neutral/svg?seed=' . urlencode($nama) }}"
                                         alt="{{ $nama }}"
                                         class="size-10 shrink-0 rounded-full bg-neutral-200 object-cover">
                                    <div class="min-w-0">
                                        <p class="whitespace-nowrap text-sm font-bold">{{ $nama }}</p>
                                        <p class="text-[11px] text-neutral-500">{{ $email }}</p>
                                        <p class="text-[11px] text-neutral-400">{{ $t->no_hp }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="table-td max-w-[180px]">
                                @if ($t->nama_usaha)
                                    <p class="text-sm font-bold leading-snug">{{ $t->nama_usaha }}</p>
                                @else
                                    <p class="text-neutral-400">-</p>
                                    <p class="text-[11px] italic text-neutral-400">({{ $t->tipe_tenant ?? 'Residensial' }})</p>
                                @endif
                            </td>

                            <td class="table-td">
                                <div class="flex items-center gap-2 text-xs font-medium">
                                    <span class="material-symbols-outlined text-[18px]! text-primary">apartment</span>
                                    <span class="leading-tight">
                                        {{ $t->unit?->nama ?? '-' }}
                                        @if ($t->unit)
                                            <span class="block text-neutral-400">({{ $t->unit->lantai_label }})</span>
                                        @endif
                                    </span>
                                </div>
                            </td>

                            <td class="table-td whitespace-nowrap text-xs text-neutral-600">
                                <p>{{ $t->tanggal_mulai_sewa?->translatedFormat('d M Y') }} – {{ $t->tanggal_akhir_sewa?->translatedFormat('d M Y') }}</p>
                                @if ($segera)
                                    <p class="mt-1 inline-flex items-center gap-1 rounded-full bg-warning-100 px-2 py-0.5 text-[10px] font-semibold text-warning-700">
                                        <span class="material-symbols-outlined text-[12px]!">hourglass_top</span>
                                        Segera Berakhir (&lt; 30 hr)
                                    </p>
                                @endif
                            </td>

                            <td class="table-td whitespace-nowrap">
                                <x-badge type="status" :value="$statusLabel" />
                            </td>

                            <td class="table-td">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('tenant.show', $t) }}" class="btn-icon text-neutral-500 hover:bg-neutral-100" aria-label="Lihat">
                                        <span class="material-symbols-outlined text-[18px]!">visibility</span>
                                    </a>
                                    @can('tenants.update')
                                    <button type="button" data-edit-tenant data-tenant="{{ json_encode($payload) }}"
                                            class="btn-icon text-primary hover:bg-primary-50" aria-label="Ubah">
                                        <span class="material-symbols-outlined text-[18px]!">edit</span>
                                    </button>
                                    @endcan
                                    @can('tenants.delete')
                                    <button type="button"
                                            data-delete-tenant
                                            data-delete-name="{{ $nama }}"
                                            data-delete-url="{{ route('tenant.destroy', $t) }}"
                                            class="btn-icon text-danger-500 hover:bg-danger-50" aria-label="Hapus">
                                        <span class="material-symbols-outlined text-[18px]!">delete</span>
                                    </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="table-td text-center text-neutral-400">Belum ada data tenant.</td>
                        </tr>
                    @endforelse

                    <x-slot:footer>
                        <x-pagination :paginator="$tenants" label="tenant" />
                    </x-slot:footer>
                </x-data-table>
            </div>
        </section>

        @else
        <section class="card shadow-sm">
            <div class="flex flex-col items-start gap-4 py-4">
                <div>
                    <h2 class="text-xl font-bold">Kelola Tenant</h2>
                    <p class="text-sm text-neutral-500">Anda memiliki akses untuk membuat tenant baru.</p>
                </div>
                @can('tenants.create')
                <button type="button" id="btn-tambah-tenant"
                        class="inline-flex h-11 items-center justify-center gap-2 rounded-full bg-tertiary px-5 text-sm font-semibold text-white transition hover:opacity-90">
                    <span class="material-symbols-outlined text-[18px]!">person_add</span> Tambah Tenant
                </button>
                @endcan
            </div>
        </section>
        @endif

        <dialog id="modal-tenant"
                class="m-auto w-[calc(100%-2rem)] max-w-xl overflow-hidden rounded-3xl bg-white p-0 shadow-2xl backdrop:bg-black/40 backdrop:backdrop-blur-sm">
            <form method="POST" action="{{ route('tenant.store') }}" enctype="multipart/form-data" id="form-tenant"
                  data-store-action="{{ route('tenant.store') }}"
                  class="flex max-h-[90vh] flex-col">
                @csrf
                <input type="hidden" name="_method" value="PUT" id="form-method" disabled>
                <input type="hidden" name="hapus_foto" value="0" id="hapus-foto">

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

                <div class="flex-1 space-y-4 overflow-y-auto px-6 py-5">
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

                    <div>
                        <label for="tenant-nama" class="field-label">Nama Lengkap / PIC <span class="text-danger-500">*</span></label>
                        <input type="text" id="tenant-nama" name="nama" required class="input" placeholder="Nama lengkap penanggung jawab">
                    </div>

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
                                    @foreach ($units as $unit)
                                        <option value="{{ $unit->id }}">{{ $unit->nama }} ({{ $unit->lantai_label }})</option>
                                    @endforeach
                                </select>
                                <span class="material-symbols-outlined select-chevron">expand_more</span>
                            </div>
                        </div>
                    </div>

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
                </div>
            </form>
        </dialog>

        <x-modal-delete
            id="modal-hapus-tenant"
            title="Hapus Tenant"
            message="Apakah Anda yakin ingin menghapus tenant ini? Tindakan ini tidak dapat dibatalkan."
            action="#"
        />
    </x-page>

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
            let fotoAsli  = null;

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

            el('btn-tambah-tenant')?.addEventListener('click', () => {
                resetForm();
                generatePassword();
                modal.showModal();
            });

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

            modal.querySelectorAll('[data-tutup-modal]').forEach((b) =>
                b.addEventListener('click', () => modal.close())
            );

            modal.addEventListener('click', (e) => {
                if (e.target === modal) modal.close();
            });

            modal.addEventListener('close', resetForm);
        })();
    </script>
</x-layout>
