<div id="delete-confirm-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900/50 p-4 backdrop-blur-[1px]"
     role="dialog" aria-modal="true" aria-labelledby="delete-modal-title">
    <div class="w-full max-w-md rounded-2xl border border-[#E2E8F0] bg-[#FCFDFF] p-6 text-center shadow-xl">
        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#FEE2E2] text-[#B91C1C]">
            <i data-lucide="alert-triangle" class="h-6 w-6"></i>
        </div>

        <div class="mt-4">
            <h3 id="delete-modal-title" class="text-base font-bold text-[#1F2937]">Konfirmasi Penghapusan</h3>
            <p class="mt-2 text-sm text-[#64748B]">
                Apakah Anda yakin ingin menghapus <span id="delete-target-name" class="font-semibold text-[#1F2937]">data ini</span>? Tindakan ini tidak dapat dibatalkan.
            </p>
        </div>

        <form id="delete-confirm-form" method="POST" action="#" class="mt-6 flex items-center justify-center gap-3">
            @csrf
            @method('DELETE')
            <button type="button" data-close-delete-modal
                    class="flex-1 cursor-pointer rounded-xl border border-[#CBD5E1] bg-[#FCFDFF] px-4 py-2.5 text-sm font-medium text-[#374151] transition hover:bg-[#F3F6FC]">
                Batal
            </button>
            <button type="submit"
                    class="flex-1 cursor-pointer rounded-xl bg-[#B91C1C] px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-red-800">
                Ya, Hapus
            </button>
        </form>
    </div>
</div>
