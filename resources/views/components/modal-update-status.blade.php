@props([
    'id' => 'modal-update-status',
    'formId' => 'form-update-status',
    'action' => '#',
    'subtitle' => 'Perbarui progres penanganan keluhan',
    'subtitleId' => null,
    'statusId' => 'update-status',
    'noteId' => 'update-catatan',
    'currentStatus' => 'Menunggu',
])

@php
    $label = 'mb-1.5 block text-xs font-medium text-gray-700';
    $input = 'h-11 w-full rounded-xl bg-gray-100 px-4 text-sm text-gray-800 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30';
    $selectClass = $input . ' appearance-none pr-10';
    $chevron = 'material-symbols-outlined pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[18px]! text-gray-400';
    $subtitleId = $subtitleId ?? $id . '-sub';
@endphp

<dialog id="{{ $id }}"
        class="m-auto w-[calc(100%-2rem)] max-w-lg overflow-hidden rounded-3xl bg-white p-0 shadow-2xl backdrop:bg-black/40 backdrop:backdrop-blur-sm">
    <form method="POST" action="{{ $action }}" id="{{ $formId }}" class="flex max-h-[90vh] flex-col">
        @csrf
        @method('PUT')

        <div class="flex items-center gap-4 border-b border-gray-100 px-6 py-5">
            <div class="grid size-12 shrink-0 place-items-center rounded-full bg-primary-50 text-primary">
                <span class="material-symbols-outlined">edit_note</span>
            </div>
            <div class="min-w-0 flex-1">
                <h3 class="text-lg font-bold">Perbarui Status Tugas</h3>
                <p id="{{ $subtitleId }}" class="text-xs text-gray-500">{{ $subtitle }}</p>
            </div>
            <button type="button" data-close-modal
                    class="grid size-9 shrink-0 place-items-center rounded-full bg-gray-100 text-gray-500 transition hover:bg-gray-200" aria-label="Tutup">
                <span class="material-symbols-outlined text-[20px]!">close</span>
            </button>
        </div>

        <div class="flex-1 space-y-4 overflow-y-auto px-6 py-5">
            <div>
                <label for="{{ $statusId }}" class="{{ $label }}">Status <span class="text-red-500">*</span></label>
                <div class="relative">
                    <select id="{{ $statusId }}" name="status" required class="{{ $selectClass }}">
                        @foreach (['Menunggu', 'Diproses', 'Selesai'] as $status)
                            <option value="{{ $status }}" @selected($currentStatus === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                    <span class="{{ $chevron }}">expand_more</span>
                </div>
            </div>

            <div>
                <label for="{{ $noteId }}" class="{{ $label }}">Catatan Penanganan <span class="font-normal text-gray-400">(Opsional)</span></label>
                <textarea id="{{ $noteId }}" name="catatan" rows="4"
                          class="w-full rounded-xl bg-gray-100 px-4 py-3 text-sm text-gray-800 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30"
                          placeholder="Tuliskan progres atau hasil penanganan..."></textarea>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 border-t border-gray-100 px-6 py-4">
            <button type="button" data-close-modal
                    class="h-11 rounded-full bg-gray-100 px-6 text-sm font-semibold text-gray-700 transition hover:bg-gray-200">
                Batal
            </button>
            <button type="submit"
                    class="inline-flex h-11 items-center gap-2 rounded-full bg-tertiary px-6 text-sm font-semibold text-white transition hover:opacity-90">
                <span class="material-symbols-outlined text-[18px]!">save</span> Simpan Status
            </button>
        </div>
    </form>
</dialog>

<script>
    (() => {
        const modal = document.getElementById(@json($id));
        if (!modal) return;
        modal.querySelectorAll('[data-close-modal]').forEach((b) => b.addEventListener('click', () => modal.close()));
        modal.addEventListener('click', (e) => { if (e.target === modal) modal.close(); });
    })();
</script>
