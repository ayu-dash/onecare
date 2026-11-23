<x-layout>
    <x-slot:title>{{ $title ?? 'Halaman' }}</x-slot:title>

    <div class="min-h-screen flex flex-col gap-6 px-4 pb-28 sm:pb-6 sm:pl-24">
        <x-navbar></x-navbar>

        <div class="pt-6">
            <h1 class="text-xl font-medium">{{ $title ?? 'Halaman' }}</h1>
            <p class="mt-2 text-gray-500">Halaman ini belum tersedia.</p>
        </div>
    </div>
</x-layout>
