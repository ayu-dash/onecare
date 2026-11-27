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
    $subtitleId = $subtitleId ?? $id . '-sub';
@endphp

<dialog id="{{ $id }}"
        class="m-auto w-[calc(100%-2rem)] max-w-lg overflow-hidden rounded-3xl bg-white p-0 shadow-2xl backdrop:bg-black/40 backdrop:backdrop-blur-sm">
    <form method="POST" action="{{ $action }}" id="{{ $formId }}" class="flex max-h-[90vh] flex-col">
        @csrf
        @method('PUT')

        <div class="flex items-center gap-4 border-b border-neutral-100 px-6 py-5">
            <div class="grid size-12 shrink-0 place-items-center rounded-full bg-primary-50 text-primary">
                <span class="material-symbols-outlined">edit_note</span>
            </div>
            <div class="min-w-0 flex-1">
                <h3 class="text-lg font-bold">Perbarui Status Tugas</h3>
                <p id="{{ $subtitleId }}" class="text-xs text-neutral-500">{{ $subtitle }}</p>
            </div>
            <button type="button" data-close-modal
                    class="grid size-9 shrink-0 place-items-center rounded-full bg-neutral-100 text-neutral-500 transition hover:bg-neutral-200" aria-label="Tutup">
                <span class="material-symbols-outlined text-[20px]!">close</span>
            </button>
        </div>

        <div class="flex-1 space-y-4 overflow-y-auto px-6 py-5">
            <div>
                <label class="field-label">Status <span class="text-danger-500">*</span></label>
                @php
                    $allowedStatuses = match ($currentStatus) {
                        'Diproses' => ['Selesai'],
                        'Selesai', 'Ditolak', 'Dibatalkan' => [$currentStatus],
                        default => ['Diproses'],
                    };
                    $singleStatus = count($allowedStatuses) === 1;
                    $statusValue = $allowedStatuses[0];
                @endphp
                <input type="hidden" id="{{ $statusId }}" name="status" value="{{ $statusValue }}">
                <div id="{{ $statusId }}-display" class="{{ $singleStatus ? '' : 'hidden' }}">
                    <div class="inline-flex rounded-full bg-neutral-100 px-4 py-2 text-sm font-semibold text-secondary">{{ $statusValue }}</div>
                </div>
                <div id="{{ $statusId }}-select-wrap" class="{{ $singleStatus ? 'hidden' : '' }} relative">
                    <select id="{{ $statusId }}-select" class="select" onchange="document.getElementById(@js($statusId)).value=this.value">
                        @foreach ($allowedStatuses as $status)
                            <option value="{{ $status }}" @selected($statusValue === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                    <span class="material-symbols-outlined select-chevron">expand_more</span>
                </div>
            </div>

            <div>
                <label for="{{ $noteId }}" class="field-label">Catatan Penanganan <span class="font-normal text-neutral-400">(Opsional)</span></label>
                <textarea id="{{ $noteId }}" name="catatan" rows="4"
                          class="w-full rounded-xl bg-neutral-100 px-4 py-3 text-sm text-secondary placeholder:text-neutral-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/30"
                          placeholder="Tuliskan progres atau hasil penanganan..."></textarea>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 border-t border-neutral-100 px-6 py-4">
            <button type="button" data-close-modal
                    class="btn btn-secondary px-6">
                Batal
            </button>
            <button type="submit"
                    class="btn btn-primary px-6">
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
