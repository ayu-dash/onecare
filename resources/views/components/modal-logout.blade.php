<dialog id="modal-logout"
        class="m-auto w-[calc(100%-2rem)] max-w-md overflow-hidden rounded-3xl bg-white p-0 shadow-2xl backdrop:bg-black/40 backdrop:backdrop-blur-sm">
    <div class="p-6 text-center">
        <div class="mx-auto grid size-14 place-items-center rounded-full bg-danger-50 text-danger-500">
            <span class="material-symbols-outlined text-[28px]!">logout</span>
        </div>
        <h3 class="mt-4 text-lg font-bold text-secondary">Konfirmasi Keluar</h3>
        <p class="mt-2 text-sm leading-relaxed text-neutral-500">Apakah Anda yakin ingin keluar dari akun ini?</p>
    </div>
    <div class="flex items-center gap-3 border-t border-neutral-100 px-6 py-4">
        <button type="button" data-close-modal data-logout-close
                class="h-11 flex-1 rounded-full bg-neutral-100 px-5 text-sm font-semibold text-secondary transition hover:bg-neutral-200">
            Batal
        </button>
        <form method="POST" action="{{ route('logout') }}" class="flex-1">
            @csrf
            <button type="submit"
                    class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-full bg-danger-600 px-5 text-sm font-semibold text-white transition hover:bg-danger-700">
                <span class="material-symbols-outlined text-[18px]!">logout</span>
                Keluar
            </button>
        </form>
    </div>
</dialog>
