<x-layout>
    <x-slot:title>{{ $title ?? 'Pengaturan' }}</x-slot:title>

    <div class="min-h-screen flex flex-col gap-6 px-4 pb-28 sm:pb-6 sm:pl-24">
        <x-navbar></x-navbar>
        <x-header></x-header>

        @php
            $roles = [
                [
                    'id' => 'admin',
                    'nama' => 'Admin',
                    'deskripsi' => 'Akses penuh ke seluruh modul dan pengaturan sistem.',
                    'users' => 2,
                    'warna' => 'bg-primary-50 text-primary-700',
                    'ikon' => 'shield_person',
                ],
                [
                    'id' => 'manajer',
                    'nama' => 'Manajer',
                    'deskripsi' => 'Mengelola keluhan, tenant, unit, dan teknisi tanpa akses pengaturan sistem.',
                    'users' => 3,
                    'warna' => 'bg-blue-50 text-blue-700',
                    'ikon' => 'manage_accounts',
                ],
                [
                    'id' => 'teknisi',
                    'nama' => 'Teknisi',
                    'deskripsi' => 'Melihat dan memperbarui tugas keluhan yang ditugaskan.',
                    'users' => 8,
                    'warna' => 'bg-amber-100 text-amber-700',
                    'ikon' => 'engineering',
                ],
                [
                    'id' => 'tenant',
                    'nama' => 'Tenant',
                    'deskripsi' => 'Membuat dan memantau keluhan milik sendiri.',
                    'users' => 124,
                    'warna' => 'bg-neutral-100 text-neutral-700',
                    'ikon' => 'person',
                ],
            ];

            $permissionGroups = [
                'Keluhan' => [
                    'complaint.view' => 'Lihat keluhan',
                    'complaint.create' => 'Buat keluhan',
                    'complaint.update' => 'Ubah keluhan',
                    'complaint.assign' => 'Tugaskan teknisi',
                    'complaint.delete' => 'Hapus keluhan',
                ],
                'Tenant' => [
                    'tenant.view' => 'Lihat tenant',
                    'tenant.create' => 'Tambah tenant',
                    'tenant.update' => 'Ubah tenant',
                    'tenant.delete' => 'Hapus tenant',
                ],
                'Unit' => [
                    'unit.view' => 'Lihat unit',
                    'unit.create' => 'Tambah unit',
                    'unit.update' => 'Ubah unit',
                    'unit.delete' => 'Hapus unit',
                ],
                'Teknisi' => [
                    'technician.view' => 'Lihat teknisi',
                    'technician.create' => 'Tambah teknisi',
                    'technician.update' => 'Ubah teknisi',
                    'technician.delete' => 'Hapus teknisi',
                ],
                'Pengaturan' => [
                    'settings.view' => 'Lihat pengaturan',
                    'settings.role' => 'Kelola peran & hak akses',
                ],
            ];

            $rolePermissions = [
                'admin' => array_merge(...array_values(array_map(fn($g) => array_keys($g), $permissionGroups))),
                'manajer' => [
                    'complaint.view','complaint.create','complaint.update','complaint.assign',
                    'tenant.view','tenant.create','tenant.update',
                    'unit.view','unit.create','unit.update',
                    'technician.view','technician.create','technician.update',
                    'settings.view',
                ],
                'teknisi' => ['complaint.view','complaint.update'],
                'tenant' => ['complaint.view','complaint.create'],
            ];

            $selectedRole = request('role', 'admin');
            $selected = collect($roles)->firstWhere('id', $selectedRole) ?? $roles[0];
            $selectedPermissions = $rolePermissions[$selected['id']] ?? [];
        @endphp

        <section class="grid gap-4 lg:grid-cols-3">
            {{-- ================= DAFTAR PERAN ================= --}}
            <div class="card shadow-sm lg:col-span-1">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-bold">Peran Pengguna</h2>
                        <p class="text-sm text-gray-500">Kelola peran dan hak akses RBAC.</p>
                    </div>
                    <button type="button" onclick="document.getElementById('modal-role').showModal()"
                            class="inline-flex h-10 shrink-0 items-center gap-2 rounded-full bg-tertiary px-4 text-sm font-semibold text-white transition hover:opacity-90">
                        <span class="material-symbols-outlined text-[18px]!">add</span> Peran
                    </button>
                </div>

                <div class="mt-4 space-y-2">
                    @foreach ($roles as $role)
                        @php $active = $selected['id'] === $role['id']; @endphp
                        <a href="{{ route('pengaturan.index', ['role' => $role['id']]) }}"
                           class="flex items-center gap-3 rounded-2xl border p-3 transition {{ $active ? 'border-primary bg-primary-50/40' : 'border-gray-100 hover:bg-gray-50' }}">
                            <div class="grid size-11 shrink-0 place-items-center rounded-full {{ $role['warna'] }}">
                                <span class="material-symbols-outlined">{{ $role['ikon'] }}</span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="font-semibold text-gray-800">{{ $role['nama'] }}</p>
                                    <span class="rounded-full bg-gray-100 px-2 py-0.5 text-[11px] font-medium text-gray-500">{{ $role['users'] }} user</span>
                                </div>
                                <p class="mt-0.5 text-xs text-gray-500 line-clamp-2">{{ $role['deskripsi'] }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- ================= HAK AKSES ================= --}}
            <div class="card shadow-sm lg:col-span-2">
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-gray-100 pb-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-xl font-bold">Hak Akses: {{ $selected['nama'] }}</h2>
                            <span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $selected['warna'] }}">{{ $selected['nama'] }}</span>
                        </div>
                        <p class="mt-1 text-sm text-gray-500">{{ $selected['deskripsi'] }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="document.getElementById('modal-role').showModal()"
                                class="inline-flex h-10 items-center gap-2 rounded-full bg-gray-100 px-4 text-sm font-semibold text-gray-700 transition hover:bg-gray-200">
                            <span class="material-symbols-outlined text-[18px]!">edit</span> Edit Peran
                        </button>
                    </div>
                </div>

                <form method="POST" action="#" class="mt-5 space-y-5">
                    @csrf
                    <input type="hidden" name="role" value="{{ $selected['id'] }}">

                    @foreach ($permissionGroups as $group => $permissions)
                        <div class="rounded-2xl border border-gray-100 p-4">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <h3 class="font-semibold text-gray-800">{{ $group }}</h3>
                                    <p class="text-xs text-gray-500">Atur izin untuk modul {{ strtolower($group) }}.</p>
                                </div>
                                <span class="text-xs text-gray-400">{{ count(array_intersect(array_keys($permissions), $selectedPermissions)) }}/{{ count($permissions) }} aktif</span>
                            </div>

                            <div class="mt-4 grid gap-2 sm:grid-cols-2">
                                @foreach ($permissions as $key => $label)
                                    @php $checked = in_array($key, $selectedPermissions, true); @endphp
                                    <label class="flex cursor-pointer items-center gap-3 rounded-xl bg-neutral-50 px-3 py-2.5 transition hover:bg-neutral-100">
                                        <input type="checkbox" name="permissions[]" value="{{ $key }}" @checked($checked)
                                               class="size-4 rounded border-gray-300 text-primary focus:ring-primary/30">
                                        <span class="min-w-0 flex-1">
                                            <span class="block text-sm font-medium text-gray-800">{{ $label }}</span>
                                            <span class="block text-[11px] text-gray-400 font-mono">{{ $key }}</span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    <div class="flex items-center justify-end gap-3 border-t border-gray-100 pt-4">
                        <button type="reset"
                                class="h-11 rounded-full bg-gray-100 px-6 text-sm font-semibold text-gray-700 transition hover:bg-gray-200">
                            Reset
                        </button>
                        <button type="submit"
                                class="inline-flex h-11 items-center gap-2 rounded-full bg-tertiary px-6 text-sm font-semibold text-white transition hover:opacity-90">
                            <span class="material-symbols-outlined text-[18px]!">save</span> Simpan Hak Akses
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    {{-- ================= MODAL TAMBAH/EDIT PERAN ================= --}}
    <dialog id="modal-role"
            class="m-auto w-[calc(100%-2rem)] max-w-lg overflow-hidden rounded-3xl bg-white p-0 shadow-2xl backdrop:bg-black/40 backdrop:backdrop-blur-sm">
        <form method="POST" action="#" class="flex max-h-[90vh] flex-col">
            @csrf
            <div class="flex items-center gap-4 border-b border-gray-100 px-6 py-5">
                <div class="grid size-12 shrink-0 place-items-center rounded-full bg-primary-50 text-primary">
                    <span class="material-symbols-outlined">shield_person</span>
                </div>
                <div class="min-w-0 flex-1">
                    <h3 class="text-lg font-bold">Peran Pengguna</h3>
                    <p class="text-xs text-gray-500">Tambah atau ubah informasi peran.</p>
                </div>
                <button type="button" onclick="this.closest('dialog').close()"
                        class="grid size-9 shrink-0 place-items-center rounded-full bg-gray-100 text-gray-500 transition hover:bg-gray-200" aria-label="Tutup">
                    <span class="material-symbols-outlined text-[20px]!">close</span>
                </button>
            </div>

            <div class="flex-1 space-y-4 overflow-y-auto px-6 py-5">
                <div>
                    <label for="role-nama" class="mb-1.5 block text-xs font-medium text-gray-700">Nama Peran <span class="text-red-500">*</span></label>
                    <input type="text" id="role-nama" name="nama" value="{{ $selected['nama'] }}" required
                           class="h-11 w-full rounded-xl bg-gray-100 px-4 text-sm text-gray-800 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30"
                           placeholder="Contoh: Manajer">
                </div>
                <div>
                    <label for="role-deskripsi" class="mb-1.5 block text-xs font-medium text-gray-700">Deskripsi</label>
                    <textarea id="role-deskripsi" name="deskripsi" rows="3"
                              class="w-full rounded-xl bg-gray-100 px-4 py-3 text-sm text-gray-800 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30"
                              placeholder="Jelaskan tanggung jawab peran ini">{{ $selected['deskripsi'] }}</textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-gray-100 px-6 py-4">
                <button type="button" onclick="this.closest('dialog').close()"
                        class="h-11 rounded-full bg-gray-100 px-6 text-sm font-semibold text-gray-700 transition hover:bg-gray-200">Batal</button>
                <button type="submit"
                        class="inline-flex h-11 items-center gap-2 rounded-full bg-tertiary px-6 text-sm font-semibold text-white transition hover:opacity-90">
                    <span class="material-symbols-outlined text-[18px]!">save</span> Simpan Peran
                </button>
            </div>
        </form>
    </dialog>

    <script>
        (() => {
            const modal = document.getElementById('modal-role');
            modal?.addEventListener('click', (e) => { if (e.target === modal) modal.close(); });
        })();
    </script>
</x-layout>
