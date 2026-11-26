<x-layout>
    <x-slot:title>{{ $title ?? 'Halaman' }}</x-slot:title>

    {{-- main container     --}}
    <div class="min-h-screen flex flex-col gap-6 px-4 pb-28 sm:pb-6 sm:pl-24">
        {{-- navbar --}}
        <x-navbar></x-navbar>

        {{-- header --}}
        <x-header></x-header>
        
</x-layout>