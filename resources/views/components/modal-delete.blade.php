@props([
    'id' => 'modal-delete',
    'title' => 'Hapus Data',
    'message' => 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.',
    'action' => '#',
    'method' => 'DELETE',
    'confirm' => 'Hapus',
    'cancel' => 'Batal',
])

<dialog id="{{ $id }}"
        {{ $attributes->merge(['class' => 'm-auto w-[calc(100%-2rem)] max-w-md overflow-hidden rounded-3xl bg-white p-0 shadow-2xl backdrop:bg-black/40 backdrop:backdrop-blur-sm']) }}
        onclick="if (event.target === this) this.close()">
    <form id="{{ $id }}-form" method="POST" action="{{ $action }}" class="flex flex-col">
        @csrf
        @if (strtoupper($method) !== 'GET' && strtoupper($method) !== 'POST')
            @method($method)
        @endif

        <div class="p-6 text-center">
            <div class="mx-auto grid size-14 place-items-center rounded-full bg-red-50 text-red-500">
                <span class="material-symbols-outlined text-[28px]!">delete</span>
            </div>

            <h3 class="mt-4 text-lg font-bold text-gray-900">{{ $title }}</h3>
            <p id="{{ $id }}-message" class="mt-2 text-sm leading-relaxed text-gray-500">{{ $message }}</p>

            {{ $slot }}
        </div>

        <div class="flex items-center gap-3 border-t border-gray-100 px-6 py-4">
            <button type="button"
                    onclick="this.closest('dialog').close()"
                    class="h-11 flex-1 rounded-full bg-gray-100 px-5 text-sm font-semibold text-gray-700 transition hover:bg-gray-200">
                {{ $cancel }}
            </button>
            <button type="submit"
                    class="inline-flex h-11 flex-1 items-center justify-center gap-2 rounded-full bg-red-600 px-5 text-sm font-semibold text-white transition hover:bg-red-700">
                <span class="material-symbols-outlined text-[18px]!">delete</span>
                {{ $confirm }}
            </button>
        </div>
    </form>
</dialog>
