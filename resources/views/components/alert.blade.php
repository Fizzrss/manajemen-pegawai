@if (session('success'))
    <div data-alert-box class="flex items-start justify-between gap-3 rounded-xl border border-[#16A34A]/25 bg-[#DCFCE7] px-4 py-3 text-sm text-[#16A34A] shadow-xs">
        <div class="flex items-start gap-2.5">
            <i data-lucide="check-circle-2" class="mt-0.5 h-5 w-5 shrink-0 text-[#16A34A]"></i>
            <p class="font-medium">{{ session('success') }}</p>
        </div>
        <button type="button" data-dismiss-alert class="rounded-lg p-1 text-[#16A34A] hover:bg-[#16A34A]/10" aria-label="Tutup">
            <i data-lucide="x" class="h-4 w-4"></i>
        </button>
    </div>
@endif

@if (session('error'))
    <div data-alert-box class="flex items-start justify-between gap-3 rounded-xl border border-[#B91C1C]/25 bg-[#FEE2E2] px-4 py-3 text-sm text-[#B91C1C] shadow-xs">
        <div class="flex items-start gap-2.5">
            <i data-lucide="alert-circle" class="mt-0.5 h-5 w-5 shrink-0 text-[#B91C1C]"></i>
            <p class="font-medium">{{ session('error') }}</p>
        </div>
        <button type="button" data-dismiss-alert class="rounded-lg p-1 text-[#B91C1C] hover:bg-[#B91C1C]/10" aria-label="Tutup">
            <i data-lucide="x" class="h-4 w-4"></i>
        </button>
    </div>
@endif

@if (session('warning'))
    <div data-alert-box class="flex items-start justify-between gap-3 rounded-xl border border-[#F1B94C] bg-[#FBEDB0] px-4 py-3 text-sm text-[#78350F] shadow-xs">
        <div class="flex items-start gap-2.5">
            <i data-lucide="alert-triangle" class="mt-0.5 h-5 w-5 shrink-0 text-[#B45309]"></i>
            <p class="font-medium">{{ session('warning') }}</p>
        </div>
        <button type="button" data-dismiss-alert class="rounded-lg p-1 text-[#78350F] hover:bg-[#F1B94C]/30" aria-label="Tutup">
            <i data-lucide="x" class="h-4 w-4"></i>
        </button>
    </div>
@endif
