@extends('layouts.app')

@section('title', 'Tambah Pegawai')
@section('page-title', 'Tambah Pegawai')
@section('page-subtitle', 'Tambahkan data pegawai baru ke sistem')

@section('content')
    <!-- Page Header -->
    <section class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-[#1F2937] sm:text-3xl">
                Tambah Pegawai
            </h2>
            <p class="mt-1 text-sm text-[#8C8FA3]">
                Tambahkan data pegawai baru ke dalam sistem kepegawaian perusahaan.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('pegawai.index') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-[#ECEEF8] bg-white px-4 py-2.5 text-sm font-semibold text-[#374151] shadow-xs transition hover:border-purple-200 hover:bg-[#F8F7FF] hover:text-[#8B5CF6]">
                <i data-lucide="arrow-left" class="h-4 w-4 text-[#8C8FA3]"></i>
                <span>Kembali ke Daftar Pegawai</span>
            </a>
        </div>
    </section>

    <div class="card-pastel rounded-3xl p-6">
        <div class="mb-6 border-b border-[#E5E7EB] pb-4">
            <h2 class="text-base font-bold text-[#1F2937]">Formulir Pegawai Baru</h2>
            <p class="text-xs text-[#6B7280]">Lengkapi informasi pegawai di bawah ini. Kolom bertanda <span class="text-red-500">*</span> wajib diisi.</p>
        </div>

        <form method="POST" action="{{ route('pegawai.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @include('pegawai._form')

            <div class="flex items-center justify-end gap-3 border-t border-[#E5E7EB] pt-5">
                <a href="{{ route('pegawai.index') }}"
                   class="rounded-xl border border-[#E5E7EB] bg-white px-4 py-2.5 text-sm font-medium text-[#374151] transition hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-[#0A1680] px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#060E54]">
                    <i data-lucide="save" class="h-4 w-4"></i>
                    <span>Simpan Pegawai</span>
                </button>
            </div>
        </form>
    </div>
@endsection
