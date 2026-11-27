<x-layout>
    <x-slot:title>{{ $title ?? 'Teknisi' }}</x-slot:title>

    <x-page :role="auth()->user()->role">
        @if($canView ?? true)
        <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <x-stat-card label="Total Teknisi" :value="$stats['total']" icon="engineering" icon-class="bg-primary-50 text-primary" />
            <x-stat-card label="Tersedia" :value="$stats['tersedia']" icon="person_check" icon-class="bg-success-50 text-success-700" />
            <x-stat-card label="Bertugas" :value="$stats['bertugas']" icon="handyman" icon-class="bg-warning-100 text-warning-600" />
            <x-stat-card label="Nonaktif" :value="$stats['nonaktif']" icon="person_off" icon-class="bg-neutral-100 text-neutral-500" />

            <div class="card shadow-sm col-span-full">
                <div class="flex flex-wrap items-center gap-3">
                    <div class="w-full">
                        <h2 class="text-xl font-bold">Kelola Teknisi</h2>
                    </div>

                    <form method="GET" class="flex w-full flex-wrap items-center gap-3">
                        <label class="relative min-w-0 basis-full lg:basis-0 lg:flex-1">
                            <span class="material-symbols-outlined pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[20px]! text-neutral-400">search</span>
                            <input type="search" name="q" value="{{ request('q') }}"
                                   placeholder="Cari nama, email, atau keahlian..."
                                   class="h-11 w-full rounded-full bg-neutral-100 pl-11 pr-4 text-sm placeholder:text-neutral-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30">
                        </label>

                        <div class="relative w-full sm:w-auto sm:flex-1 lg:flex-none lg:w-48">
                            <select name="keahlian" class="select-filter">
                                <option value="">Semua Keahlian</option>
                                <option value="ac" @selected(request('keahlian') === 'ac')>AC & Pendingin</option>
                                <option value="listrik" @selected(request('keahlian') === 'listrik')>Kelistrikan</option>
                                <option value="plumbing" @selected(request('keahlian') === 'plumbing')>Plumbing & Sanitasi</option>
                                <option value="struktural" @selected(request('keahlian') === 'struktural')>Struktural & Fasilitas</option>
                            </select>
                            <span class="material-symbols-outlined select-chevron">expand_more</span>
                        </div>

                        <div class="relative w-full sm:w-auto sm:flex-1 lg:flex-none lg:w-40">
                            <select name="status" class="select-filter">
                                <option value="">Semua Status</option>
                                <option value="tersedia" @selected(request('status') === 'tersedia')>Tersedia</option>
                                <option value="bertugas" @selected(request('status') === 'bertugas')>Bertugas</option>
                                <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
                            </select>
                            <span class="material-symbols-outlined select-chevron">expand_more</span>
                        </div>

                        <button type="submit" class="sr-only">Filter</button>

                        @can('technicians.create')
                        <button type="button" id="btn-tambah-teknisi"
                                class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-full bg-tertiary px-5 text-sm font-semibold text-white transition hover:opacity-90 sm:w-auto">
                            <span class="material-symbols-outlined text-[18px]!">person_add</span> Tambah Teknisi
                        </button>
                        @endcan
                    </form>
                </div>

                <x-data-table min-width="min-w-[920px]" class="mt-6">
                    <x-slot:head>
                        <th class="table-th">Teknisi</th>
                        <th class="table-th">Keahlian</th>
                        <th class="table-th">Tugas Aktif</th>
                        <th class="table-th">Selesai</th>
                        <th class="table-th">Status</th>
                        <th class="table-th w-px text-right">Aksi</th>
                    </x-slot:head>

                    @forelse ($technicians as $t)
                        @php
                            $payload = [
                                'nama' => $t->user?->name,
                                'email' => $t->user?->email,
                                'hp' => $t->no_hp,
                                'keahlian' => $t->keahlian,
                                'status' => $t->status->value,
                                'update_url' => route('teknisi.update', $t),
                            ];
                        @endphp
                        <tr class="transition hover:bg-neutral-50 {{ $t->status->value === 'Nonaktif' ? 'opacity-60' : '' }}">
                            <td class="table-td">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $t->foto ? asset('storage/' . $t->foto) : 'https://api.dicebear.com/10.x/adventurer-neutral/svg?seed=' . urlencode($t->user?->name ?? 'Teknisi') }}"
                                         alt="{{ $t->user?->name }}"
                                         class="size-10 shrink-0 rounded-full bg-neutral-200 object-cover">
                                    <div class="min-w-0">
                                        <p class="whitespace-nowrap text-sm font-bold">{{ $t->user?->name }}</p>
                                        <p class="text-[11px] text-neutral-500">{{ $t->user?->email }}</p>
                                        <p class="text-[11px] text-neutral-400">{{ $t->no_hp }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="table-td">{{ $t->keahlian }}</td>
                            <td class="table-td">{{ $t->aktif_count }} tugas</td>
                            <td class="table-td">{{ $t->selesai_count }} keluhan</td>
                            <td class="table-td whitespace-nowrap">
                                <x-badge type="status" :value="$t->status->value" />
                            </td>
                            <td class="table-td">
                                <div class="flex items-center justify-end gap-1">
                                    @can('technicians.update')
                                    <button type="button" data-edit-teknisi data-teknisi="{{ json_encode($payload) }}"
                                            class="btn-icon text-primary hover:bg-primary-50" aria-label="Ubah">
                                        <span class="material-symbols-outlined text-[18px]!">edit</span>
                                    </button>
                                    @endcan
                                    @can('technicians.delete')
                                    <button type="button"
                                            data-delete-teknisi
                                            data-delete-name="{{ $t->user?->name }}"
                                            data-delete-url="{{ route('teknisi.destroy', $t) }}"
                                            class="btn-icon text-danger-500 hover:bg-danger-50" aria-label="Hapus">
                                        <span class="material-symbols-outlined text-[18px]!">delete</span>
                                    </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="table-td text-center text-neutral-400">Belum ada data teknisi.</td>
                        </tr>
                    @endforelse

                    <x-slot:footer>
                        <x-pagination :paginator="$technicians" label="teknisi" />
                    </x-slot:footer>
                </x-data-table>
            </div>
        </section>

        @else
        <section class="card shadow-sm">
            <div class="flex flex-col items-start gap-4 py-4">
                <div>
                    <h2 class="text-xl font-bold">Kelola Teknisi</h2>
                    <p class="text-sm text-neutral-500">Anda memiliki akses untuk menambah teknisi baru.</p>
                </div>
                @can('technicians.create')
                <button type="button" id="btn-tambah-teknisi"
                        class="inline-flex h-11 items-center justify-center gap-2 rounded-full bg-tertiary px-5 text-sm font-semibold text-white transition hover:opacity-90">
                    <span class="material-symbols-outlined text-[18px]!">person_add</span> Tambah Teknisi
                </button>
                @endcan
            </div>
        </section>
        @endif

        <dialog id="modal-teknisi"
                class="m-auto w-[calc(100%-2rem)] max-w-xl overflow-hidden rounded-3xl bg-white p-0 shadow-2xl backdrop:bg-black/40 backdrop:backdrop-blur-sm">
            <form method="POST" action="{{ route('teknisi.store') }}" id="form-teknisi" data-store-action="{{ route('teknisi.store') }}" class="flex max-h-[90vh] flex-col">
                @csrf
                <input type="hidden" name="_method" value="PUT" id="form-teknisi-method" disabled>

                <div class="flex items-center gap-4 border-b border-neutral-100 px-6 py-5">
                    <div class="grid size-12 shrink-0 place-items-center rounded-full bg-primary-50 text-primary">
                        <span class="material-symbols-outlined" id="modal-teknisi-ikon">person_add</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-lg font-bold" id="modal-teknisi-judul">Tambah Teknisi Baru</h3>
                        <p class="text-xs text-neutral-500" id="modal-teknisi-sub">Daftarkan teknisi baru ke dalam sistem</p>
                    </div>
                    <button type="button" data-tutup-teknisi
                            class="grid size-9 shrink-0 place-items-center rounded-full bg-neutral-100 text-neutral-500 transition hover:bg-neutral-200"
                            aria-label="Tutup">
                        <span class="material-symbols-outlined text-[20px]!">close</span>
                    </button>
                </div>

                <div class="flex-1 space-y-4 overflow-y-auto px-6 py-5">
                    <div>
                        <label for="teknisi-nama" class="field-label">Nama Lengkap <span class="text-danger-500">*</span></label>
                        <input type="text" id="teknisi-nama" name="nama" required class="input" placeholder="Nama lengkap teknisi">
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="teknisi-email" class="field-label">Email <span class="text-danger-500">*</span></label>
                            <div class="relative">
                                <span class="material-symbols-outlined input-icon">mail</span>
                                <input type="email" id="teknisi-email" name="email" required class="input pl-10 pr-4" placeholder="nama@onecare.id">
                            </div>
                        </div>
                        <div>
                            <label for="teknisi-hp" class="field-label">Nomor HP <span class="text-danger-500">*</span></label>
                            <div class="relative">
                                <span class="material-symbols-outlined input-icon">call</span>
                                <input type="tel" id="teknisi-hp" name="hp" required class="input pl-10 pr-4" placeholder="0812-0000-0000">
                            </div>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="teknisi-keahlian" class="field-label">Keahlian <span class="text-danger-500">*</span></label>
                            <div class="relative">
                                <select id="teknisi-keahlian" name="keahlian" required class="select">
                                    <option value="" disabled selected>Pilih keahlian</option>
                                    <option value="AC & Pendingin">AC & Pendingin</option>
                                    <option value="Kelistrikan">Kelistrikan</option>
                                    <option value="Plumbing & Sanitasi">Plumbing & Sanitasi</option>
                                    <option value="Struktural & Fasilitas">Struktural & Fasilitas</option>
                                </select>
                                <span class="material-symbols-outlined select-chevron">expand_more</span>
                            </div>
                        </div>
                        <div>
                            <label for="teknisi-status" class="field-label">Status <span class="text-danger-500">*</span></label>
                            <div class="relative">
                                <select id="teknisi-status" name="status" required class="select">
                                    <option value="Tersedia">Tersedia</option>
                                    <option value="Bertugas">Bertugas</option>
                                    <option value="Nonaktif">Nonaktif</option>
                                </select>
                                <span class="material-symbols-outlined select-chevron">expand_more</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="mb-1.5 flex items-center justify-between">
                            <label for="teknisi-password" class="text-xs font-medium text-secondary">
                                <span id="teknisi-password-label">Password Awal Akun</span>
                                <span id="teknisi-password-wajib" class="text-danger-500">*</span>
                            </label>
                            <button type="button" id="btn-generate-teknisi-password"
                                    class="inline-flex items-center gap-1 text-xs font-semibold text-primary transition hover:opacity-80">
                                <span class="material-symbols-outlined text-[16px]!">auto_fix_high</span> Buat Otomatis
                            </button>
                        </div>
                        <div class="relative">
                            <span class="material-symbols-outlined input-icon">key</span>
                            <input type="password" id="teknisi-password" name="password" required minlength="8"
                                   class="input pl-10 pr-11 font-semibold" autocomplete="new-password">
                            <button type="button" id="btn-toggle-teknisi-password"
                                    class="absolute right-3 top-1/2 grid size-8 -translate-y-1/2 place-items-center rounded-full text-neutral-400 transition hover:bg-neutral-200"
                                    aria-label="Tampilkan password">
                                <span class="material-symbols-outlined text-[18px]!">visibility</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-neutral-100 px-6 py-4">
                    <button type="button" data-tutup-teknisi
                            class="h-11 rounded-full bg-neutral-100 px-6 text-sm font-semibold text-secondary transition hover:bg-neutral-200">
                        Batal
                    </button>
                    <button type="submit"
                            class="inline-flex h-11 items-center gap-2 rounded-full bg-tertiary px-6 text-sm font-semibold text-white transition hover:opacity-90">
                        <span class="material-symbols-outlined text-[18px]!" id="submit-teknisi-ikon">check_circle</span>
                        <span id="submit-teknisi-label">Simpan Teknisi</span>
                    </button>
                </div>
            </form>
        </dialog>

        <x-modal-delete id="modal-hapus-teknisi" title="Hapus Teknisi" message="Apakah Anda yakin ingin menghapus teknisi ini? Tindakan ini tidak dapat dibatalkan." action="#" />
    </x-page>

    <script>
        (() => {
            const modal = document.getElementById('modal-teknisi');
            const form = document.getElementById('form-teknisi');
            const methodInput = document.getElementById('form-teknisi-method');
            const pwInput = document.getElementById('teknisi-password');
            const pwLabel = document.getElementById('teknisi-password-label');
            const pwWajib = document.getElementById('teknisi-password-wajib');
            const btnGenerate = document.getElementById('btn-generate-teknisi-password');
            const btnToggle = document.getElementById('btn-toggle-teknisi-password');
            const el = (id) => document.getElementById(id);

            const generatePassword = () => {
                const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
                const rand = Array.from(crypto.getRandomValues(new Uint8Array(6)))
                    .map((n) => chars[n % chars.length]).join('');
                pwInput.value = 'Teknisi-' + rand + '#' + new Date().getFullYear();
            };

            btnGenerate.addEventListener('click', generatePassword);

            btnToggle.addEventListener('click', () => {
                const tampil = pwInput.type === 'password';
                pwInput.type = tampil ? 'text' : 'password';
                btnToggle.querySelector('span').textContent = tampil ? 'visibility_off' : 'visibility';
            });

            const setMode = (mode) => {
                const edit = mode === 'edit';
                el('modal-teknisi-ikon').textContent = edit ? 'edit' : 'person_add';
                el('modal-teknisi-judul').textContent = edit ? 'Ubah Data Teknisi' : 'Tambah Teknisi Baru';
                el('modal-teknisi-sub').textContent = edit ? 'Perbarui informasi teknisi yang dipilih' : 'Daftarkan teknisi baru ke dalam sistem';
                el('submit-teknisi-ikon').textContent = edit ? 'save' : 'check_circle';
                el('submit-teknisi-label').textContent = edit ? 'Simpan Perubahan' : 'Simpan Teknisi';
                methodInput.disabled = !edit;
                pwInput.required = !edit;
                pwLabel.textContent = edit ? 'Password Baru (Opsional)' : 'Password Awal Akun';
                pwWajib.classList.toggle('hidden', edit);
                pwInput.placeholder = edit ? 'Kosongkan jika tidak diubah' : '';
            };

            const resetForm = () => {
                form.reset();
                form.action = form.dataset.storeAction;
                pwInput.type = 'password';
                btnToggle.querySelector('span').textContent = 'visibility';
                setMode('tambah');
            };

            el('btn-tambah-teknisi')?.addEventListener('click', () => {
                resetForm();
                generatePassword();
                modal.showModal();
            });

            document.querySelectorAll('[data-edit-teknisi]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const t = JSON.parse(btn.dataset.teknisi);
                    resetForm();
                    setMode('edit');
                    form.action = t.update_url || '#';
                    el('teknisi-nama').value = t.nama || '';
                    el('teknisi-email').value = t.email || '';
                    el('teknisi-hp').value = t.hp || '';
                    el('teknisi-keahlian').value = t.keahlian || '';
                    el('teknisi-status').value = t.status || 'Tersedia';
                    modal.showModal();
                });
            });

            modal.querySelectorAll('[data-tutup-teknisi]').forEach((b) => b.addEventListener('click', () => modal.close()));
            modal.addEventListener('click', (e) => { if (e.target === modal) modal.close(); });
            modal.addEventListener('close', resetForm);

            const deleteModal = document.getElementById('modal-hapus-teknisi');
            const deleteForm = document.getElementById('modal-hapus-teknisi-form');
            const deleteMsg = document.getElementById('modal-hapus-teknisi-message');
            document.querySelectorAll('[data-delete-teknisi]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const nama = btn.dataset.deleteName || 'teknisi ini';
                    if (deleteForm) deleteForm.action = btn.dataset.deleteUrl || '#';
                    if (deleteMsg) deleteMsg.textContent = `Apakah Anda yakin ingin menghapus ${nama}? Tindakan ini tidak dapat dibatalkan.`;
                    deleteModal?.showModal();
                });
            });
        })();
    </script>
</x-layout>
