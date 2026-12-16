<header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-[#E2E8F0] bg-[#FCFDFF] px-4 sm:px-6 lg:px-8">
    <div class="flex min-w-0 items-center gap-3">
        <button id="sidebar-mobile-open" type="button"
                class="inline-flex items-center justify-center rounded-xl border border-[#E2E8F0] bg-[#FCFDFF] p-2 text-[#475569] transition hover:bg-[#EBF1FE] hover:text-[#0A1680] lg:hidden"
                aria-label="Buka menu">
            <i data-lucide="menu" class="h-5 w-5"></i>
        </button>

        <div class="flex items-center gap-2.5 truncate text-sm">
            <span class="font-bold text-[#1F2937]">HR Management</span>
            <span class="text-[#CBD5E1]">/</span>
            <span class="truncate font-medium text-[#64748B]">@yield('page-title', 'Dashboard')</span>
        </div>
    </div>

    <div class="flex shrink-0 items-center gap-3">
        <div class="hidden items-center gap-2 text-xs font-medium text-[#64748B] md:flex">
            <i data-lucide="calendar" class="h-4 w-4 text-[#94A3B8]"></i>
            <span>{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}</span>
        </div>

        @auth
        <a href="{{ route('account.index') }}"
           title="Pengaturan Akun ({{ auth()->user()->name }})"
           class="flex h-9 w-9 items-center justify-center rounded-full border border-[#E2E8F0] bg-[#0A1680] text-xs font-bold text-white uppercase shadow-xs transition hover:bg-[#060E54]">
            {{ mb_substr(auth()->user()->name, 0, 2) }}
        </a>
        @endauth
    </div>
</header>
