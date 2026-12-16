@extends('layouts.app')

@section('title', 'Detail Pegawai')
@section('page-title', 'Detail Pegawai')
@section('page-subtitle', 'Informasi lengkap data kepegawaian')

@section('content')
    <!-- Page Header -->
    <section class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-[#1F2937] sm:text-3xl">
                Detail Pegawai
            </h2>
            <p class="mt-1 text-sm text-[#8C8FA3]">
                Informasi lengkap data kepegawaian {{ $pegawai->nama }}.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('pegawai.index') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-[#E2E8F0] bg-[#FCFDFF] px-4 py-2.5 text-sm font-semibold text-[#374151] shadow-xs transition hover:border-[#93B2F8] hover:bg-[#EBF1FE] hover:text-[#0A1680]">
                <i data-lucide="arrow-left" class="h-4 w-4 text-[#64748B]"></i>
                <span>Kembali</span>
            </a>
            <a href="{{ route('pegawai.edit', $pegawai) }}"
               class="inline-flex items-center gap-2 rounded-xl bg-[#0A1680] px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#060E54]">
                <i data-lucide="pencil" class="h-4 w-4"></i>
                <span>Edit Data</span>
            </a>
            <button type="button"
                    data-delete-url="{{ route('pegawai.destroy', $pegawai) }}"
                    data-delete-name="pegawai {{ $pegawai->nama }}"
                    class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-[#B91C1C]/30 bg-[#FCFDFF] px-4 py-2.5 text-sm font-semibold text-[#B91C1C] transition hover:bg-[#FEE2E2]">
                <i data-lucide="trash-2" class="h-4 w-4"></i>
                <span>Hapus</span>
            </button>
        </div>
    </section>

    <div class="card-pastel rounded-3xl p-6">
        <div class="flex flex-col gap-4 border-b border-[#E5E7EB] pb-6 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                @if ($pegawai->foto)
                    <img src="{{ asset('storage/' . $pegawai->foto) }}"
                         alt="{{ $pegawai->nama }}"
                         class="h-16 w-16 shrink-0 rounded-2xl border border-[#ECEEF8] object-cover">
                @else
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-[#EBF1FE] text-xl font-bold text-[#0A1680]">
                        {{ strtoupper(mb_substr($pegawai->nama, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <h2 class="text-xl font-bold text-[#1F2937]">{{ $pegawai->nama }}</h2>
                    <p class="mt-0.5 text-sm text-[#6B7280]">
                        {{ $pegawai->jabatan?->nama_jabatan ?? '-' }} &bull; {{ $pegawai->departemen?->nama_departemen ?? '-' }}
                    </p>
                </div>
            </div>

            <div>
                @if ($pegawai->status === 'Aktif')
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#DCFCE7] px-3.5 py-1.5 text-xs font-semibold text-[#16A34A]">
                        <span class="h-2 w-2 rounded-full bg-[#16A34A]"></span>
                        Aktif
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FEE2E2] px-3.5 py-1.5 text-xs font-semibold text-[#B91C1C]">
                        <span class="h-2 w-2 rounded-full bg-[#B91C1C]"></span>
                        Tidak Aktif
                    </span>
                @endif
            </div>
        </div>

        <dl class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <dt class="text-xs font-medium text-[#64748B] uppercase">NIP</dt>
                <dd class="mt-1 font-mono text-sm font-semibold text-[#0A1680]">{{ $pegawai->nip }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-[#6B7280] uppercase">Jenis Kelamin</dt>
                <dd class="mt-1 text-sm font-medium text-[#1F2937]">{{ $pegawai->jenis_kelamin }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-[#6B7280] uppercase">Tanggal Masuk</dt>
                <dd class="mt-1 text-sm font-medium text-[#1F2937]">{{ $pegawai->tanggal_masuk?->locale('id')->translatedFormat('d F Y') }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-[#6B7280] uppercase">Tempat, Tanggal Lahir</dt>
                <dd class="mt-1 text-sm font-medium text-[#1F2937]">
                    @if ($pegawai->tempat_lahir || $pegawai->tanggal_lahir)
                        {{ $pegawai->tempat_lahir ?: '-' }},
                        {{ $pegawai->tanggal_lahir ? $pegawai->tanggal_lahir->locale('id')->translatedFormat('d F Y') : '-' }}
                    @else
                        -
                    @endif
                </dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-[#6B7280] uppercase">Nomor HP</dt>
                <dd class="mt-1 text-sm font-medium text-[#1F2937]">{{ $pegawai->no_hp ?: '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-[#6B7280] uppercase">Email</dt>
                <dd class="mt-1 text-sm font-medium text-[#1F2937]">{{ $pegawai->email ?: '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-[#6B7280] uppercase">Jabatan</dt>
                <dd class="mt-1 text-sm font-medium text-[#1F2937]">{{ $pegawai->jabatan?->nama_jabatan ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-[#6B7280] uppercase">Departemen</dt>
                <dd class="mt-1 text-sm font-medium text-[#1F2937]">{{ $pegawai->departemen?->nama_departemen ?? '-' }}</dd>
            </div>
            <div class="sm:col-span-2 lg:col-span-3">
                <dt class="text-xs font-medium text-[#6B7280] uppercase">Alamat</dt>
                <dd class="mt-1 text-sm text-[#1F2937]">{{ $pegawai->alamat ?: '-' }}</dd>
            </div>
        </dl>
    </div>
@endsection
