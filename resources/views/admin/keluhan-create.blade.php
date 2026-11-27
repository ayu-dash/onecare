<x-layout>
    <x-slot:title>{{ $title ?? 'Buat Keluhan' }}</x-slot:title>

    <x-page :role="auth()->user()->role">
        <header class="flex flex-col gap-4 pt-6 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm text-neutral-500">Buat keluhan baru atas nama tenant</p>
                <h1 class="text-2xl font-semibold leading-tight text-secondary">Buat Keluhan</h1>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                <span class="material-symbols-outlined text-[18px]!">arrow_back</span> Kembali
            </a>
        </header>

        <section class="card shadow-sm max-w-2xl">
            <form method="POST" action="{{ route('keluhan.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label for="tenant_id" class="field-label">Tenant <span class="text-danger-500">*</span></label>
                    <div class="relative">
                        <select id="tenant_id" name="tenant_id" required class="select">
                            <option value="" disabled selected>Pilih tenant</option>
                            @foreach ($tenants as $tenant)
                                <option value="{{ $tenant->id }}" @selected(old('tenant_id') == $tenant->id)>
                                    {{ $tenant->user?->name ?? 'Tenant #'.$tenant->id }}{{ $tenant->unit ? ' — '.$tenant->unit->nama : '' }}
                                </option>
                            @endforeach
                        </select>
                        <span class="material-symbols-outlined select-chevron">expand_more</span>
                    </div>
                </div>

                <div>
                    <label for="judul" class="field-label">Judul Keluhan <span class="text-danger-500">*</span></label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul') }}" required class="input" placeholder="Contoh: AC kamar utama tidak dingin">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="kategori" class="field-label">Kategori <span class="text-danger-500">*</span></label>
                        <div class="relative">
                            <select id="kategori" name="kategori" required class="select">
                                <option value="" disabled @selected(!old('kategori'))>Pilih kategori</option>
                                @foreach (['AC & Sirkulasi','Plumbing','Kelistrikan','Fasilitas','Struktural'] as $k)
                                    <option value="{{ $k }}" @selected(old('kategori') === $k)>{{ $k }}</option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined select-chevron">expand_more</span>
                        </div>
                    </div>
                    <div>
                        <label for="prioritas" class="field-label">Prioritas <span class="text-danger-500">*</span></label>
                        <div class="relative">
                            <select id="prioritas" name="prioritas" required class="select">
                                @foreach (['Rendah','Sedang','Tinggi'] as $p)
                                    <option value="{{ $p }}" @selected(old('prioritas', 'Sedang') === $p)>{{ $p }}</option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined select-chevron">expand_more</span>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="deskripsi" class="field-label">Deskripsi <span class="text-danger-500">*</span></label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" required
                              class="w-full rounded-xl bg-neutral-100 px-4 py-3 text-sm text-secondary placeholder:text-neutral-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30"
                              placeholder="Jelaskan kendala yang terjadi secara detail...">{{ old('deskripsi') }}</textarea>
                </div>

                <div>
                    <label for="foto" class="field-label">Foto Bukti <span class="font-normal text-neutral-400">(Opsional)</span></label>
                    <input type="file" id="foto" name="foto[]" multiple accept="image/png,image/jpeg,image/webp"
                           class="block w-full rounded-xl bg-neutral-100 px-4 py-2.5 text-sm text-secondary file:mr-3 file:rounded-full file:border-0 file:bg-white file:px-4 file:py-2 file:text-xs file:font-semibold file:text-secondary hover:file:bg-neutral-50">
                    <p class="mt-1 text-[11px] text-neutral-400">JPG, PNG, atau WebP. Bisa lebih dari satu foto.</p>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-neutral-100 pt-4">
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary px-6">Batal</a>
                    <button type="submit" class="btn btn-primary px-6">
                        <span class="material-symbols-outlined text-[18px]!">send</span> Kirim Keluhan
                    </button>
                </div>
            </form>
        </section>
    </x-page>
</x-layout>
