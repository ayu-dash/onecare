<x-layout>
    <x-slot:title>{{ $title ?? 'RBAC' }}</x-slot:title>

    <x-page :role="auth()->user()->role">
        <section class="card shadow-sm">
            <div class="flex flex-wrap items-center gap-3">
                <div class="w-full">
                    <h2 class="text-xl font-bold">Kelola RBAC</h2>
                    <p class="text-sm text-neutral-500">Atur permission untuk setiap role. Perubahan berlaku pada pengguna dengan role terkait.</p>
                </div>
            </div>

            <div class="mt-6 grid gap-6 xl:grid-cols-3">
                @foreach ($roles as $role)
                    @php
                        $rolePermissionSlugs = $role->permissions->pluck('slug')->all();
                    @endphp
                    <form method="POST" action="{{ route('rbac.update', $role) }}" class="flex flex-col rounded-3xl border border-neutral-100 bg-neutral-50/50 p-5">
                        @csrf
                        @method('PUT')

                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="text-lg font-bold text-secondary">{{ $role->name }}</h3>
                                    @if ($role->is_system)
                                        <span class="badge bg-neutral-200 text-neutral-600">Sistem</span>
                                    @endif
                                </div>
                                <p class="mt-1 text-xs text-neutral-500">{{ $role->description }}</p>
                                <p class="mt-1 font-mono text-[11px] text-neutral-400">slug: {{ $role->slug }}</p>
                            </div>
                            <div class="grid size-10 shrink-0 place-items-center rounded-full bg-primary-50 text-primary">
                                <span class="material-symbols-outlined text-[20px]!">shield_person</span>
                            </div>
                        </div>

                        <div class="mt-5 flex-1 space-y-5">
                            @foreach ($permissionGroups as $group => $permissions)
                                <div>
                                    <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-neutral-400">{{ $group ?? 'Lainnya' }}</p>
                                    <div class="space-y-2">
                                        @foreach ($permissions as $permission)
                                            @php $checked = in_array($permission->slug, $rolePermissionSlugs, true); @endphp
                                            <label class="flex items-start gap-3 rounded-2xl bg-white px-3 py-2.5 ring-1 ring-neutral-100 transition hover:ring-primary/30">
                                                <input type="checkbox" name="permissions[]" value="{{ $permission->slug }}"
                                                       @checked($checked)
                                                       class="mt-0.5 size-4 rounded border-neutral-300 text-primary focus:ring-primary/30">
                                                <span class="min-w-0">
                                                    <span class="block text-sm font-medium text-secondary">{{ $permission->name }}</span>
                                                    <span class="block text-[11px] text-neutral-400">{{ $permission->description }}</span>
                                                </span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @can('rbac.update')
                        <div class="mt-5 flex justify-end">
                            <button type="submit" class="btn btn-primary">
                                <span class="material-symbols-outlined text-[18px]!">save</span> Simpan
                            </button>
                        </div>
                        @endcan
                    </form>
                @endforeach
            </div>
        </section>
    </x-page>
</x-layout>
