@extends('layouts.app')

@section('title', 'Data Pegawai')
@section('page-title', 'Data Pegawai')
@section('page-subtitle', 'Kelola seluruh informasi pegawai perusahaan')

@section('content')
    <!-- Page Header -->
    <section class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-[#1F2937] sm:text-3xl">
                Data Pegawai
            </h2>
            <p class="mt-1 text-sm text-[#8C8FA3]">
                Kelola seluruh informasi pegawai, jabatan, departemen, dan status kepegawaian.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-[#E2E8F0] bg-[#FCFDFF] px-4 py-2.5 text-sm font-semibold text-[#374151] shadow-xs transition hover:border-[#93B2F8] hover:bg-[#EBF1FE] hover:text-[#0A1680]">
                <i data-lucide="layout-dashboard" class="h-4 w-4 text-[#64748B]"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('pegawai.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0A1680] px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#060E54]">
                <i data-lucide="plus" class="h-4 w-4"></i>
                <span>Tambah Pegawai</span>
            </a>
        </div>
    </section>

    <!-- Filter Card -->
    <section class="card-pastel rounded-3xl p-5">
        <!-- Search & Filter Form -->
        <form method="GET" action="{{ route('pegawai.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12">
            <div class="relative lg:col-span-4">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-[#6B7280]">
                    <i data-lucide="search" class="h-4 w-4"></i>
                </span>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Cari NIP, nama, email, atau no. HP..."
                       class="w-full rounded-xl border border-[#E5E7EB] bg-white py-2 pr-3 pl-9 text-sm text-[#1F2937] placeholder-gray-400 transition outline-none focus:border-[#7C3AED] focus:ring-3 focus:ring-purple-200">
            </div>

            <div class="lg:col-span-3">
                <select name="departemen_id"
                        class="w-full rounded-xl border border-[#E5E7EB] bg-white px-3 py-2 text-sm text-[#1F2937] transition outline-none focus:border-[#7C3AED] focus:ring-3 focus:ring-purple-200">
                    <option value="">Semua Departemen</option>
                    @foreach ($departemens as $dept)
                        <option value="{{ $dept->id }}" {{ (string) $departemenId === (string) $dept->id ? 'selected' : '' }}>
                            {{ $dept->nama_departemen }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <select name="jabatan_id"
                        class="w-full rounded-xl border border-[#E5E7EB] bg-white px-3 py-2 text-sm text-[#1F2937] transition outline-none focus:border-[#7C3AED] focus:ring-3 focus:ring-purple-200">
                    <option value="">Semua Jabatan</option>
                    @foreach ($jabatans as $jab)
                        <option value="{{ $jab->id }}" {{ (string) $jabatanId === (string) $jab->id ? 'selected' : '' }}>
                            {{ $jab->nama_jabatan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <select name="status"
                        class="w-full rounded-xl border border-[#E5E7EB] bg-white px-3 py-2 text-sm text-[#1F2937] transition outline-none focus:border-[#7C3AED] focus:ring-3 focus:ring-purple-200">
                    <option value="">Semua Status</option>
                    <option value="Aktif" {{ $status === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Tidak Aktif" {{ $status === 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>

            <div class="flex items-center gap-2 lg:col-span-1">
                <button type="submit"
                        title="Terapkan Filter"
                        class="inline-flex w-full cursor-pointer items-center justify-center gap-1.5 rounded-xl bg-[#0A1680] px-3 py-2 text-sm font-semibold text-white transition hover:bg-[#060E54]">
                    <i data-lucide="filter" class="h-4 w-4"></i>
                    <span class="lg:hidden">Filter</span>
                </button>
                @if ($search !== '' || $departemenId || $jabatanId || $status)
                    <a href="{{ route('pegawai.index') }}"
                       title="Reset Filter"
                       class="inline-flex items-center justify-center rounded-xl border border-[#E5E7EB] bg-white p-2 text-[#6B7280] transition hover:bg-gray-50 hover:text-[#1F2937]">
                        <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                    </a>
                @endif
            </div>
        </form>
    </section>

    <!-- Table Card -->
    <section class="card-pastel overflow-hidden rounded-3xl">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#ECEEF8] text-left text-sm">
                <thead class="bg-[#F8F9FE] text-xs font-semibold tracking-wider text-[#8C8FA3] uppercase">
                    <tr>
                        <th class="px-4 py-3.5">No.</th>
                        <th class="px-4 py-3.5">NIP</th>
                        <th class="px-4 py-3.5">Nama Pegawai</th>
                        <th class="px-4 py-3.5">Jenis Kelamin</th>
                        <th class="px-4 py-3.5">Jabatan</th>
                        <th class="px-4 py-3.5">Departemen</th>
                        <th class="px-4 py-3.5">Tanggal Masuk</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E7EB] bg-white">
                    @forelse ($pegawai as $item)
                        <tr class="transition hover:bg-purple-50/30">
                            <td class="px-4 py-3.5 whitespace-nowrap text-[#6B7280]">
                                {{ $pegawai->firstItem() + $loop->index }}
                            </td>
                            <td class="px-4 py-3.5 font-mono text-xs font-semibold whitespace-nowrap text-[#0A1680]">
                                {{ $item->nip }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    @if ($item->foto)
                                        <img src="{{ asset('storage/' . $item->foto) }}"
                                             alt="{{ $item->nama }}"
                                             class="h-9 w-9 shrink-0 rounded-full border border-[#E2E8F0] object-cover">
                                    @else
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#EBF1FE] text-xs font-bold text-[#0A1680]">
                                            {{ strtoupper(mb_substr($item->nama, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-semibold text-[#1F2937]">{{ $item->nama }}</div>
                                        @if ($item->email)
                                            <div class="text-xs text-[#6B7280]">{{ $item->email }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-[#4B5563]">
                                {{ $item->jenis_kelamin }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-[#374151]">
                                {{ $item->jabatan?->nama_jabatan ?? '-' }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-[#374151]">
                                {{ $item->departemen?->nama_departemen ?? '-' }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-[#6B7280]">
                                {{ $item->tanggal_masuk?->locale('id')->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @if ($item->status === 'Aktif')
                                    <span class="inline-flex items-center gap-1 rounded-full bg-[#DCFCE7] px-2.5 py-1 text-xs font-semibold text-[#16A34A]">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#16A34A]"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-[#FEE2E2] px-2.5 py-1 text-xs font-semibold text-[#B91C1C]">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#B91C1C]"></span>
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a href="{{ route('pegawai.show', $item) }}"
                                       title="Detail Pegawai"
                                       class="rounded-lg border border-[#E2E8F0] bg-[#FCFDFF] p-1.5 text-[#475569] transition hover:border-[#93B2F8] hover:bg-[#EBF1FE] hover:text-[#0A1680]">
                                        <i data-lucide="eye" class="h-4 w-4"></i>
                                    </a>
                                    <a href="{{ route('pegawai.edit', $item) }}"
                                       title="Edit Pegawai"
                                       class="rounded-lg border border-[#E2E8F0] bg-[#FCFDFF] p-1.5 text-[#475569] transition hover:border-[#93B2F8] hover:bg-[#EBF1FE] hover:text-[#0A1680]">
                                        <i data-lucide="pencil" class="h-4 w-4"></i>
                                    </a>
                                    <button type="button"
                                            data-delete-url="{{ route('pegawai.destroy', $item) }}"
                                            data-delete-name="pegawai {{ $item->nama }}"
                                            title="Hapus Pegawai"
                                            class="cursor-pointer rounded-lg border border-[#E2E8F0] bg-[#FCFDFF] p-1.5 text-[#B91C1C] transition hover:border-[#B91C1C]/30 hover:bg-[#FEE2E2]">
                                        <i data-lucide="trash-2" class="h-4 w-4"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-12 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#F3E8FF] text-[#7C3AED]">
                                    <i data-lucide="users" class="h-6 w-6"></i>
                                </div>
                                <p class="mt-3 text-sm font-semibold text-[#1F2937]">Data pegawai belum tersedia</p>
                                <p class="mt-1 text-xs text-[#6B7280]">
                                    @if ($search !== '' || $departemenId || $jabatanId || $status)
                                        Tidak ada pegawai yang sesuai dengan kriteria pencarian atau filter Anda.
                                    @else
                                        Mulai dengan menambahkan data pegawai baru.
                                    @endif
                                </p>
                                <div class="mt-4">
                                    <a href="{{ route('pegawai.create') }}"
                                       class="inline-flex items-center gap-2 rounded-xl bg-[#7C3AED] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#6D28D9]">
                                        <i data-lucide="plus" class="h-4 w-4"></i>
                                        <span>Tambah Pegawai</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pegawai->hasPages())
            <div class="border-t border-[#E5E7EB] bg-[#F9FAFB] px-4 py-3">
                {{ $pegawai->links() }}
            </div>
        @endif
    </section>
@endsection
