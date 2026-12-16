@extends('layouts.app')

@section('title', 'Pengaturan Akun')
@section('page-title', 'Pengaturan Akun')
@section('page-subtitle', 'Kelola informasi profil dan keamanan akun Admin')

@section('content')
    <!-- Page Header -->
    <section class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-[#1F2937] sm:text-3xl">
                Pengaturan Akun
            </h2>
            <p class="mt-1 text-sm text-[#8C8FA3]">
                Kelola informasi profil administrator dan keamanan kata sandi akun Anda.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-[#E2E8F0] bg-[#FCFDFF] px-4 py-2.5 text-sm font-semibold text-[#374151] shadow-xs transition hover:border-[#93B2F8] hover:bg-[#EBF1FE] hover:text-[#0A1680]">
                <i data-lucide="arrow-left" class="h-4 w-4 text-[#8C8FA3]"></i>
                <span>Kembali ke Dashboard</span>
            </a>
        </div>
    </section>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Form Profil Admin -->
        <section class="card-pastel rounded-3xl p-6">
            <div class="mb-6 flex items-center gap-3 border-b border-[#E2E8F0] pb-4">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#EBF1FE] text-[#0A1680]">
                    <i data-lucide="user-cog" class="h-5 w-5"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-[#1F2937]">Informasi Profil Admin</h2>
                    <p class="text-xs text-[#6B7280]">Perbarui nama dan alamat email akun Anda</p>
                </div>
            </div>

            <form method="POST" action="{{ route('account.profile.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="mb-1.5 block text-sm font-medium text-[#374151]">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input id="name"
                           name="name"
                           type="text"
                           value="{{ old('name', $user->name) }}"
                           required
                           maxlength="255"
                           class="w-full rounded-xl border {{ $errors->has('name') ? 'border-red-400' : 'border-[#E5E7EB]' }} bg-white px-3.5 py-2.5 text-sm text-[#1F2937] outline-none transition focus:border-[#7C3AED] focus:ring-3 focus:ring-purple-200">
                    @error('name')
                        <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-[#374151]">
                        Alamat Email <span class="text-red-500">*</span>
                    </label>
                    <input id="email"
                           name="email"
                           type="email"
                           value="{{ old('email', $user->email) }}"
                           required
                           maxlength="255"
                           class="w-full rounded-xl border {{ $errors->has('email') ? 'border-red-400' : 'border-[#E5E7EB]' }} bg-white px-3.5 py-2.5 text-sm text-[#1F2937] outline-none transition focus:border-[#7C3AED] focus:ring-3 focus:ring-purple-200">
                    @error('email')
                        <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-[#0A1680] px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#060E54]">
                        <i data-lucide="save" class="h-4 w-4"></i>
                        <span>Simpan Profil</span>
                    </button>
                </div>
            </form>
        </section>

        <!-- Form Ubah Password -->
        <section class="card-pastel rounded-3xl p-6">
            <div class="mb-6 flex items-center gap-3 border-b border-[#E2E8F0] pb-4">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#EBF1FE] text-[#0A1680]">
                    <i data-lucide="key-round" class="h-5 w-5"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-[#1F2937]">Ubah Password</h2>
                    <p class="text-xs text-[#6B7280]">Pastikan menggunakan password yang kuat minimal 8 karakter</p>
                </div>
            </div>

            <form method="POST" action="{{ route('account.password.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="mb-1.5 block text-sm font-medium text-[#374151]">
                        Password Lama <span class="text-red-500">*</span>
                    </label>
                    <input id="current_password"
                           name="current_password"
                           type="password"
                           required
                           autocomplete="current-password"
                           placeholder="Masukkan password saat ini"
                           class="w-full rounded-xl border {{ $errors->has('current_password') ? 'border-red-400' : 'border-[#E5E7EB]' }} bg-white px-3.5 py-2.5 text-sm text-[#1F2937] outline-none transition focus:border-[#7C3AED] focus:ring-3 focus:ring-purple-200">
                    @error('current_password')
                        <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-[#374151]">
                        Password Baru <span class="text-red-500">*</span>
                    </label>
                    <input id="password"
                           name="password"
                           type="password"
                           required
                           autocomplete="new-password"
                           placeholder="Minimal 8 karakter"
                           class="w-full rounded-xl border {{ $errors->has('password') ? 'border-red-400' : 'border-[#E5E7EB]' }} bg-white px-3.5 py-2.5 text-sm text-[#1F2937] outline-none transition focus:border-[#7C3AED] focus:ring-3 focus:ring-purple-200">
                    @error('password')
                        <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-[#374151]">
                        Konfirmasi Password Baru <span class="text-red-500">*</span>
                    </label>
                    <input id="password_confirmation"
                           name="password_confirmation"
                           type="password"
                           required
                           autocomplete="new-password"
                           placeholder="Ulangi password baru"
                           class="w-full rounded-xl border border-[#E5E7EB] bg-white px-3.5 py-2.5 text-sm text-[#1F2937] outline-none transition focus:border-[#7C3AED] focus:ring-3 focus:ring-purple-200">
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-[#0A1680] px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#060E54]">
                        <i data-lucide="shield-check" class="h-4 w-4"></i>
                        <span>Perbarui Password</span>
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection
