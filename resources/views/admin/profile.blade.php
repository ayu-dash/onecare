<x-layout>
    <x-slot:title>{{ $title ?? 'Profil' }}</x-slot:title>

    <div class="min-h-screen flex flex-col gap-6 px-4 pb-28 sm:pb-6 sm:pl-24">
        <x-navbar></x-navbar>
        <x-header></x-header>

        @php
            $user = [
                'nama' => 'Admin OneCare',
                'email' => 'admin@onecare.id',
                'hp' => '+62 812-0000-0001',
                'role' => 'Admin',
                'bergabung' => '01 Jan 2024',
                'foto' => null,
            ];

            $label = 'mb-1.5 block text-xs font-medium text-gray-700';
            $input = 'h-11 w-full rounded-xl bg-gray-100 px-4 text-sm text-gray-800 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30';
            $fieldWrap = 'relative';
            $fieldIcon = 'material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-[18px]! text-gray-400';
            $inputIcon = 'h-11 w-full rounded-xl bg-gray-100 pl-10 pr-4 text-sm text-gray-800 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30';
        @endphp

        <section class="grid gap-4 lg:grid-cols-3">
            {{-- ================= KARTU PROFIL ================= --}}
            <div class="card shadow-sm lg:col-span-1">
                <div class="flex flex-col items-center text-center">
                    <img src="{{ $user['foto'] ?? 'https://api.dicebear.com/9.x/initials/svg?seed=' . urlencode($user['nama']) }}"
                         alt="{{ $user['nama'] }}"
                         class="size-24 rounded-full bg-gray-200 object-cover">
                    <h2 class="mt-4 text-xl font-bold text-gray-900">{{ $user['nama'] }}</h2>
                    <p class="text-sm text-gray-500">{{ $user['email'] }}</p>
                    <span class="mt-3 inline-flex rounded-full bg-primary-50 px-3 py-1 text-xs font-semibold text-primary-700">
                        {{ $user['role'] }}
                    </span>
                </div>

                <div class="mt-6 space-y-3 border-t border-gray-100 pt-4 text-sm">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-gray-500">Nomor HP</span>
                        <span class="font-medium text-gray-800">{{ $user['hp'] }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-gray-500">Bergabung</span>
                        <span class="font-medium text-gray-800">{{ $user['bergabung'] }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-gray-500">Status</span>
                        <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">Aktif</span>
                    </div>
                </div>
            </div>

            {{-- ================= FORM PROFIL ================= --}}
            <div class="space-y-4 lg:col-span-2">
                <div class="card shadow-sm">
                    <div class="border-b border-gray-100 pb-4">
                        <h2 class="text-xl font-bold">Informasi Profil</h2>
                        <p class="text-sm text-gray-500">Perbarui informasi akun Anda.</p>
                    </div>

                    <form method="POST" action="#" enctype="multipart/form-data" class="mt-5 space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="profile-nama" class="{{ $label }}">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" id="profile-nama" name="nama" required class="{{ $input }}" value="{{ $user['nama'] }}">
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="profile-email" class="{{ $label }}">Email <span class="text-red-500">*</span></label>
                                <div class="{{ $fieldWrap }}">
                                    <span class="{{ $fieldIcon }}">mail</span>
                                    <input type="email" id="profile-email" name="email" required class="{{ $inputIcon }}" value="{{ $user['email'] }}">
                                </div>
                            </div>
                            <div>
                                <label for="profile-hp" class="{{ $label }}">Nomor HP</label>
                                <div class="{{ $fieldWrap }}">
                                    <span class="{{ $fieldIcon }}">call</span>
                                    <input type="tel" id="profile-hp" name="hp" class="{{ $inputIcon }}" value="{{ $user['hp'] }}">
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="profile-foto" class="{{ $label }}">Foto Profil <span class="font-normal text-gray-400">(Opsional)</span></label>
                            <input type="file" id="profile-foto" name="foto" accept="image/png,image/jpeg,image/webp"
                                   class="block w-full rounded-xl bg-gray-100 px-4 py-2.5 text-sm text-gray-700 file:mr-3 file:rounded-full file:border-0 file:bg-white file:px-4 file:py-2 file:text-xs file:font-semibold file:text-gray-700 hover:file:bg-gray-50">
                            <p class="mt-1 text-[11px] text-gray-400">JPG, PNG, atau WebP. Maks 2 MB.</p>
                        </div>

                        <div class="flex justify-end border-t border-gray-100 pt-4">
                            <button type="submit"
                                    class="inline-flex h-11 items-center gap-2 rounded-full bg-tertiary px-6 text-sm font-semibold text-white transition hover:opacity-90">
                                <span class="material-symbols-outlined text-[18px]!">save</span> Simpan Profil
                            </button>
                        </div>
                    </form>
                </div>

                <div class="card shadow-sm">
                    <div class="border-b border-gray-100 pb-4">
                        <h2 class="text-xl font-bold">Ubah Password</h2>
                        <p class="text-sm text-gray-500">Gunakan password yang kuat untuk menjaga keamanan akun.</p>
                    </div>

                    <form method="POST" action="#" class="mt-5 space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="password-current" class="{{ $label }}">Password Saat Ini <span class="text-red-500">*</span></label>
                            <input type="password" id="password-current" name="current_password" required class="{{ $input }}" autocomplete="current-password">
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="password-new" class="{{ $label }}">Password Baru <span class="text-red-500">*</span></label>
                                <input type="password" id="password-new" name="password" required minlength="8" class="{{ $input }}" autocomplete="new-password">
                            </div>
                            <div>
                                <label for="password-confirm" class="{{ $label }}">Konfirmasi Password Baru <span class="text-red-500">*</span></label>
                                <input type="password" id="password-confirm" name="password_confirmation" required minlength="8" class="{{ $input }}" autocomplete="new-password">
                            </div>
                        </div>

                        <div class="flex justify-end border-t border-gray-100 pt-4">
                            <button type="submit"
                                    class="inline-flex h-11 items-center gap-2 rounded-full bg-gray-900 px-6 text-sm font-semibold text-white transition hover:bg-gray-800">
                                <span class="material-symbols-outlined text-[18px]!">lock_reset</span> Perbarui Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
</x-layout>
