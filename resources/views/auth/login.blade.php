@extends('layouts.guest')

@section('title', 'Login Admin')

@section('content')
<div class="flex min-h-screen flex-col bg-[#F3F6FC] text-[#1F2937]">
    <!-- Main Split Layout -->
    <main class="relative flex flex-1 items-center overflow-hidden py-10 lg:py-0">
        <!-- Subtle Decorative Wave Lines (Desktop Background) -->
        <div class="pointer-events-none absolute inset-x-0 top-10 hidden opacity-70 lg:block" aria-hidden="true">
            <svg viewBox="0 0 1440 280" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full">
                <path d="M-40 160C160 60 320 260 520 150C720 40 880 240 1080 130C1240 40 1360 170 1480 120" stroke="#93B2F8" stroke-width="2" stroke-opacity="0.65"/>
                <path d="M-40 185C180 95 340 280 540 170C740 60 900 260 1100 155C1260 70 1380 190 1480 145" stroke="#0A1680" stroke-width="1.5" stroke-opacity="0.22"/>
                <path d="M-40 135C140 35 300 230 500 125C700 20 860 215 1060 110C1220 25 1350 145 1480 95" stroke="#CBD5E1" stroke-width="1.5" stroke-opacity="0.8"/>
            </svg>
        </div>

        <div class="relative z-10 mx-auto grid w-full max-w-7xl grid-cols-1 items-center gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <!-- Left Hero Content -->
            <div class="space-y-6 text-center lg:col-span-7 lg:text-left">
                <div class="inline-flex items-center gap-2 rounded-full border border-[#E2E8F0] bg-[#FCFDFF] px-3.5 py-1.5 text-xs font-semibold text-[#0A1680] shadow-xs">
                    <i data-lucide="shield-check" class="h-4 w-4 text-[#0A1680]"></i>
                    <span>Sistem Informasi Kepegawaian</span>
                </div>

                <div class="space-y-2">
                    <p class="text-2xl font-normal text-[#475569] sm:text-3xl">Kelola perusahaan dengan</p>
                    <h1 class="text-3xl leading-tight font-bold tracking-tight text-[#1F2937] sm:text-4xl lg:text-5xl">
                        Manajemen Pegawai yang Terstruktur
                    </h1>
                </div>

                <p class="mx-auto max-w-xl text-sm leading-relaxed text-[#64748B] sm:text-base lg:mx-0">
                    Pantau statistik kepegawaian, kelola data pegawai, jabatan, dan departemen secara akurat dalam satu dashboard terpusat.
                </p>

                <div class="pt-2 text-xs text-[#64748B]">
                    <p class="font-medium text-[#94A3B8]">Akses Terbatas</p>
                    <p class="mt-0.5 font-semibold text-[#1F2937] underline decoration-[#CBD5E1] underline-offset-4">
                        Hanya untuk Administrator Terdaftar
                    </p>
                </div>
            </div>

            <!-- Right Floating Login Card -->
            <div class="mx-auto w-full max-w-md lg:col-span-5 lg:ml-auto">
                <div class="rounded-3xl border border-[#E2E8F0] bg-[#FCFDFF] p-7 shadow-xl shadow-[#0A1680]/8 sm:p-9">
                    <div class="mb-7">
                        <h2 class="text-xl font-bold tracking-tight text-[#1F2937]">
                            Masuk untuk melanjutkan<span class="text-[#0A1680]">.</span>
                        </h2>
                        <p class="mt-1 text-xs text-[#64748B]">Gunakan akun Admin Anda untuk mengakses sistem.</p>
                    </div>

                    @include('components.alert')

                    <form method="POST" action="{{ route('login.post') }}" class="mt-4 space-y-6">
                        @csrf

                        <!-- Email -->
                        <div>
                            <div class="relative flex items-center border-b {{ $errors->has('email') ? 'border-[#B91C1C]' : 'border-[#CBD5E1] focus-within:border-[#0A1680]' }} pb-2 transition">
                                <span class="mr-3 text-[#64748B]">
                                    <i data-lucide="mail" class="h-4.5 w-4.5"></i>
                                </span>
                                <input id="email"
                                       name="email"
                                       type="email"
                                       value="{{ old('email') }}"
                                       required
                                       autofocus
                                       autocomplete="email"
                                       placeholder="Masukkan email admin"
                                       class="w-full bg-transparent text-sm text-[#1F2937] placeholder-[#94A3B8] outline-none">
                            </div>
                            @error('email')
                                <p class="mt-1.5 text-xs font-medium text-[#B91C1C]">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div>
                            <div class="relative flex items-center border-b {{ $errors->has('password') ? 'border-[#B91C1C]' : 'border-[#CBD5E1] focus-within:border-[#0A1680]' }} pb-2 transition">
                                <span class="mr-3 text-[#64748B]">
                                    <i data-lucide="lock" class="h-4.5 w-4.5"></i>
                                </span>
                                <input id="password"
                                       name="password"
                                       type="password"
                                       required
                                       autocomplete="current-password"
                                       placeholder="Masukkan password"
                                       class="w-full bg-transparent pr-2 text-sm text-[#1F2937] placeholder-[#94A3B8] outline-none">
                                <button type="button"
                                        id="toggle-password-btn"
                                        aria-label="Tampilkan atau sembunyikan password"
                                        class="cursor-pointer rounded-lg p-1 text-[#64748B] transition hover:bg-[#EBF1FE] hover:text-[#0A1680]">
                                    <span id="icon-eye-open" class="inline-flex items-center">
                                        <i data-lucide="eye" class="h-4.5 w-4.5"></i>
                                    </span>
                                    <span id="icon-eye-closed" class="hidden items-center">
                                        <i data-lucide="eye-off" class="h-4.5 w-4.5"></i>
                                    </span>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1.5 text-xs font-medium text-[#B91C1C]">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Remember Me -->
                        <div class="flex items-center justify-between pt-1">
                            <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-medium text-[#64748B]">
                                <input type="checkbox"
                                       name="remember"
                                       {{ old('remember') ? 'checked' : '' }}
                                       class="h-4 w-4 rounded border-[#CBD5E1] text-[#0A1680] focus:ring-[#93B2F8]">
                                <span>Ingat saya</span>
                            </label>
                        </div>

                        <!-- Submit -->
                        <button type="submit"
                                class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#0A1680] px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#060E54] focus:ring-3 focus:ring-[#93B2F8]/50 focus:outline-none">
                            <span>Login</span>
                        </button>
                    </form>

                    <div class="mt-7 flex items-center justify-center gap-2 border-t border-[#E2E8F0] pt-5 text-xs text-[#64748B]">
                        <span class="flex h-5 w-5 items-center justify-center rounded-md bg-[#EBF1FE] text-[#0A1680]">
                            <i data-lucide="building-2" class="h-3 w-3"></i>
                        </span>
                        <span class="font-semibold text-[#1F2937]">HR Management</span>
                        <span>&bull;</span>
                        <span>{{ date('Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('toggle-password-btn');
    const passwordInput = document.getElementById('password');
    const eyeOpen = document.getElementById('icon-eye-open');
    const eyeClosed = document.getElementById('icon-eye-closed');

    if (toggleBtn && passwordInput) {
        toggleBtn.addEventListener('click', function () {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            eyeOpen?.classList.toggle('hidden', isHidden);
            eyeOpen?.classList.toggle('inline-flex', !isHidden);
            eyeClosed?.classList.toggle('hidden', !isHidden);
            eyeClosed?.classList.toggle('inline-flex', isHidden);
        });
    }
});
</script>
@endsection
