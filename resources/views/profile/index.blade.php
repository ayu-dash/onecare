<x-layout>
    <x-slot:title>{{ $title ?? 'Onecare' }}</x-slot:title>

    @php
        $role = $role ?? 'admin';
        $profiles = [
            'admin' => [
                'nama' => 'Admin OneCare',
                'email' => 'admin@onecare.id',
                'hp' => '+62 812-0000-0001',
                'role' => 'Admin',
                'bergabung' => '01 Jan 2024',
                'foto' => null,
            ],
            'teknisi' => [
                'nama' => 'Hendra Kurniawan',
                'email' => 'hendra.k@onecare.id',
                'hp' => '+62 812-3300-4401',
                'role' => 'Teknisi',
                'bergabung' => '15 Mar 2024',
                'foto' => null,
            ],
            'tenant' => [
                'nama' => 'Siti Rahmawati',
                'email' => 'siti.rahma@megaindo.co.id',
                'hp' => '+62 812-9842-1102',
                'role' => 'Tenant',
                'bergabung' => '01 Jun 2024',
                'foto' => null,
            ],
        ];
        $user = $profiles[$role] ?? $profiles['admin'];
    @endphp

    <x-page :role="$role">

        <section class="grid gap-4 lg:grid-cols-3">
            {{-- ================= KARTU PROFIL ================= --}}
            <div class="card shadow-sm lg:col-span-1">
                <div class="flex flex-col items-center text-center">
                    <img src="{{ $user['foto'] ?? 'https://api.dicebear.com/10.x/adventurer-neutral/svg?seed=' . urlencode($user['nama']) }}"
                         alt="{{ $user['nama'] }}"
                         class="size-24 rounded-full bg-neutral-200 object-cover">
                    <h2 class="mt-4 text-xl font-bold text-secondary">{{ $user['nama'] }}</h2>
                    <p class="text-sm text-neutral-500">{{ $user['email'] }}</p>
                    <span class="mt-3 inline-flex rounded-full bg-primary-50 px-3 py-1 text-xs font-semibold text-primary-700">
                        {{ $user['role'] }}
                    </span>
                </div>

                <div class="mt-6 space-y-3 border-t border-neutral-100 pt-4 text-sm">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-neutral-500">Nomor HP</span>
                        <span class="font-medium text-secondary">{{ $user['hp'] }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-neutral-500">Bergabung</span>
                        <span class="font-medium text-secondary">{{ $user['bergabung'] }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-neutral-500">Status</span>
                        <span class="inline-flex rounded-full bg-success-50 px-2.5 py-1 text-[11px] font-semibold text-success-700">Aktif</span>
                    </div>
                </div>
            </div>

            {{-- ================= FORM PROFIL ================= --}}
            <div class="space-y-4 lg:col-span-2">
                <div class="card shadow-sm">
                    <div class="border-b border-neutral-100 pb-4">
                        <h2 class="text-xl font-bold">Informasi Profil</h2>
                        <p class="text-sm text-neutral-500">Perbarui informasi akun Anda.</p>
                    </div>

                    <form method="POST" action="#" enctype="multipart/form-data" class="mt-5 space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="profile-nama" class="field-label">Nama Lengkap <span class="text-danger-500">*</span></label>
                            <input type="text" id="profile-nama" name="nama" required class="input" value="{{ $user['nama'] }}">
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="profile-email" class="field-label">Email <span class="text-danger-500">*</span></label>
                                <div class="relative">
                                    <span class="material-symbols-outlined input-icon">mail</span>
                                    <input type="email" id="profile-email" name="email" required class="input pl-10 pr-4" value="{{ $user['email'] }}">
                                </div>
                            </div>
                            <div>
                                <label for="profile-hp" class="field-label">Nomor HP</label>
                                <div class="relative">
                                    <span class="material-symbols-outlined input-icon">call</span>
                                    <input type="tel" id="profile-hp" name="hp" class="input pl-10 pr-4" value="{{ $user['hp'] }}">
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="profile-foto" class="field-label">Foto Profil <span class="font-normal text-neutral-400">(Opsional)</span></label>
                            <input type="file" id="profile-foto" name="foto" accept="image/png,image/jpeg,image/webp"
                                   class="block w-full rounded-xl bg-neutral-100 px-4 py-2.5 text-sm text-secondary file:mr-3 file:rounded-full file:border-0 file:bg-white file:px-4 file:py-2 file:text-xs file:font-semibold file:text-secondary hover:file:bg-neutral-50">
                            <p class="mt-1 text-[11px] text-neutral-400">JPG, PNG, atau WebP. Maks 2 MB.</p>
                        </div>

                        <div class="flex justify-end border-t border-neutral-100 pt-4">
                            <button type="submit"
                                    class="inline-flex h-11 items-center gap-2 rounded-full bg-tertiary px-6 text-sm font-semibold text-white transition hover:opacity-90">
                                <span class="material-symbols-outlined text-[18px]!">save</span> Simpan Profil
                            </button>
                        </div>
                    </form>
                </div>

                <div class="card shadow-sm">
                    <div class="border-b border-neutral-100 pb-4">
                        <h2 class="text-xl font-bold">Ubah Password</h2>
                        <p class="text-sm text-neutral-500">Gunakan password yang kuat untuk menjaga keamanan akun.</p>
                    </div>

                    <form method="POST" action="#" class="mt-5 space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="password-current" class="field-label">Password Saat Ini <span class="text-danger-500">*</span></label>
                            <input type="password" id="password-current" name="current_password" required class="input" autocomplete="current-password">
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="password-new" class="field-label">Password Baru <span class="text-danger-500">*</span></label>
                                <input type="password" id="password-new" name="password" required minlength="8" class="input" autocomplete="new-password">
                            </div>
                            <div>
                                <label for="password-confirm" class="field-label">Konfirmasi Password Baru <span class="text-danger-500">*</span></label>
                                <input type="password" id="password-confirm" name="password_confirmation" required minlength="8" class="input" autocomplete="new-password">
                            </div>
                        </div>

                        <div class="flex justify-end border-t border-neutral-100 pt-4">
                            <button type="submit"
                                    class="inline-flex h-11 items-center gap-2 rounded-full bg-secondary px-6 text-sm font-semibold text-white transition hover:bg-secondary">
                                <span class="material-symbols-outlined text-[18px]!">lock_reset</span> Perbarui Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </x-page>
</x-layout>
