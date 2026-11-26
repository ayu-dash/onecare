<x-layout>
    <x-slot:title>{{ $title ?? 'Tenant' }}</x-slot:title>

    {{-- main container --}}
    <div class="min-h-screen flex flex-col gap-6 px-4 pb-28 sm:pb-6 sm:pl-24">
        {{-- navbar --}}
        <x-navbar></x-navbar>

        {{-- header --}}
        <x-header></x-header>

          {{-- bento grid --}}
        <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <x-stat-card label="Total Unit" value="128" icon="domain" icon-class="bg-primary-50 text-primary" />
            <x-stat-card label="Tersewa" value="14" icon="key" icon-class="bg-primary-50 text-primary" />
            <x-stat-card label="Tersedia" value="23" icon="door_open" icon-class="bg-orange-100 text-orange-600" />
            <x-stat-card label="Dalam Perbaikan" value="5" icon="construction" icon-class="bg-blue-100 text-blue-600" />

            
        </section>
    </div>
</x-layout>