<aside id="app-sidebar"
       class="fixed inset-y-0 left-0 z-50 flex w-68 -translate-x-full flex-col border-r border-[#060E54] bg-[#0A1680] text-white transition-all duration-200 ease-in-out lg:sticky lg:top-0 lg:h-screen lg:shrink-0 lg:translate-x-0">

    <!-- Brand Header -->
    <div class="sidebar-brand-row flex h-16 items-center justify-between border-b border-white/10 px-4">
        <a href="{{ route('dashboard') }}" class="sidebar-brand-link flex items-center gap-3 overflow-hidden">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#EBF1FE] text-[#0A1680] shadow-sm">
                <i data-lucide="users" class="h-5 w-5"></i>
            </div>
            <div class="sidebar-brand-text min-w-0">
                <p class="truncate text-sm font-bold tracking-tight text-white">HR Management</p>
                <p class="truncate text-[11px] font-medium text-[#93B2F8]">Employee Management System</p>
            </div>
        </a>

        <!-- Mobile Close -->
        <button id="sidebar-mobile-close" type="button"
                class="rounded-lg p-1.5 text-[#93B2F8] hover:bg-white/10 hover:text-white lg:hidden"
                aria-label="Tutup menu">
            <i data-lucide="x" class="h-5 w-5"></i>
        </button>

        <!-- Desktop Collapse -->
        <button id="sidebar-collapse-btn" type="button"
                class="hidden rounded-lg p-1.5 text-[#93B2F8] transition hover:bg-white/10 hover:text-white lg:inline-flex"
                title="Perkecil / Perluas Sidebar"
                aria-label="Toggle Sidebar">
            <i data-lucide="panel-left-close" class="h-4 w-4"></i>
        </button>
    </div>

    <!-- Navigation Groups -->
    <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-5">
        <!-- A. MENU UTAMA -->
        <div>
            <p class="sidebar-section-title mb-2 px-3 text-[11px] font-semibold tracking-wider text-[#93B2F8] uppercase">
                Menu Utama
            </p>
            <div class="space-y-1">
                <a href="{{ route('dashboard') }}"
                   title="Dashboard"
                   class="sidebar-nav-item relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-[#EBF1FE] text-[#0A1680] font-semibold shadow-xs' : 'text-white/80 hover:bg-[#060E54] hover:text-white' }}">
                    <i data-lucide="layout-dashboard" class="h-5 w-5 shrink-0 {{ request()->routeIs('dashboard') ? 'text-[#0A1680]' : 'text-[#93B2F8]' }}"></i>
                    <span class="sidebar-label truncate">Dashboard</span>
                </a>

                <a href="{{ route('pegawai.index') }}"
                   title="Data Pegawai"
                   class="sidebar-nav-item relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('pegawai.*') ? 'bg-[#EBF1FE] text-[#0A1680] font-semibold shadow-xs' : 'text-white/80 hover:bg-[#060E54] hover:text-white' }}">
                    <i data-lucide="users" class="h-5 w-5 shrink-0 {{ request()->routeIs('pegawai.*') ? 'text-[#0A1680]' : 'text-[#93B2F8]' }}"></i>
                    <span class="sidebar-label truncate">Data Pegawai</span>
                </a>
            </div>
        </div>

        <!-- B. DATA MASTER -->
        <div>
            <p class="sidebar-section-title mb-2 px-3 text-[11px] font-semibold tracking-wider text-[#93B2F8] uppercase">
                Data Master
            </p>
            <div class="space-y-1">
                <a href="{{ route('jabatan.index') }}"
                   title="Data Jabatan"
                   class="sidebar-nav-item relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('jabatan.*') ? 'bg-[#EBF1FE] text-[#0A1680] font-semibold shadow-xs' : 'text-white/80 hover:bg-[#060E54] hover:text-white' }}">
                    <i data-lucide="briefcase-business" class="h-5 w-5 shrink-0 {{ request()->routeIs('jabatan.*') ? 'text-[#0A1680]' : 'text-[#93B2F8]' }}"></i>
                    <span class="sidebar-label truncate">Data Jabatan</span>
                </a>

                <a href="{{ route('departemen.index') }}"
                   title="Data Departemen"
                   class="sidebar-nav-item relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('departemen.*') ? 'bg-[#EBF1FE] text-[#0A1680] font-semibold shadow-xs' : 'text-white/80 hover:bg-[#060E54] hover:text-white' }}">
                    <i data-lucide="building-2" class="h-5 w-5 shrink-0 {{ request()->routeIs('departemen.*') ? 'text-[#0A1680]' : 'text-[#93B2F8]' }}"></i>
                    <span class="sidebar-label truncate">Data Departemen</span>
                </a>
            </div>
        </div>

        <!-- C. PENGATURAN -->
        <div>
            <p class="sidebar-section-title mb-2 px-3 text-[11px] font-semibold tracking-wider text-[#93B2F8] uppercase">
                Pengaturan
            </p>
            <div class="space-y-1">
                <a href="{{ route('account.index') }}"
                   title="Pengaturan Akun"
                   class="sidebar-nav-item relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('account.*') ? 'bg-[#EBF1FE] text-[#0A1680] font-semibold shadow-xs' : 'text-white/80 hover:bg-[#060E54] hover:text-white' }}">
                    <i data-lucide="user-cog" class="h-5 w-5 shrink-0 {{ request()->routeIs('account.*') ? 'text-[#0A1680]' : 'text-[#93B2F8]' }}"></i>
                    <span class="sidebar-label truncate">Pengaturan Akun</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Admin Account Info & Logout at Bottom -->
    @auth
    <div class="space-y-1 border-t border-white/10 p-3">
        <a href="{{ route('account.index') }}"
           class="sidebar-user-row flex items-center gap-3 rounded-xl p-2 transition hover:bg-[#060E54]">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#EBF1FE] text-sm font-bold text-[#0A1680] shadow-xs">
                {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="sidebar-user-info min-w-0 flex-1">
                <p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                <p class="truncate text-xs text-[#93B2F8]">{{ auth()->user()->email }}</p>
            </div>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    title="Logout"
                    class="sidebar-nav-item flex w-full cursor-pointer items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm font-medium text-white/80 transition hover:bg-[#B91C1C] hover:text-white">
                <i data-lucide="log-out" class="h-5 w-5 shrink-0 text-[#93B2F8]"></i>
                <span class="sidebar-label truncate">Logout</span>
            </button>
        </form>
    </div>
    @endauth
</aside>
