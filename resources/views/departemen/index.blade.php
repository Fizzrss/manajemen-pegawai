@extends('layouts.app')

@section('title', 'Data Departemen')
@section('page-title', 'Data Departemen')
@section('page-subtitle', 'Kelola daftar departemen perusahaan')

@section('content')
    @if ($errors->any())
        <div data-alert-box class="flex items-start justify-between gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <div class="flex items-start gap-2.5">
                <i data-lucide="alert-circle" class="mt-0.5 h-5 w-5 shrink-0 text-red-600"></i>
                <ul class="list-disc pl-4 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" data-dismiss-alert class="rounded-lg p-1 text-red-600 hover:bg-red-100">
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>
    @endif

    <!-- Page Header -->
    <section class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-[#1F2937] sm:text-3xl">
                Data Departemen
            </h2>
            <p class="mt-1 text-sm text-[#8C8FA3]">
                Kelola daftar departemen dan unit kerja operasional perusahaan.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('pegawai.index') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-[#E2E8F0] bg-[#FCFDFF] px-4 py-2.5 text-sm font-semibold text-[#374151] shadow-xs transition hover:border-[#93B2F8] hover:bg-[#EBF1FE] hover:text-[#0A1680]">
                <i data-lucide="users" class="h-4 w-4 text-[#64748B]"></i>
                <span>Data Pegawai</span>
            </a>
            <button type="button"
                    onclick="openDepartemenModal('create')"
                    class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#0A1680] px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#060E54]">
                <i data-lucide="plus" class="h-4 w-4"></i>
                <span>Tambah Departemen</span>
            </button>
        </div>
    </section>

    <!-- Search Bar -->
    <section class="card-pastel rounded-3xl p-5">
        <form method="GET" action="{{ route('departemen.index') }}" class="flex w-full max-w-md items-center gap-2">
            <div class="relative flex-1">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-[#6B7280]">
                    <i data-lucide="search" class="h-4 w-4"></i>
                </span>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Cari nama departemen..."
                       class="w-full rounded-xl border border-[#E5E7EB] bg-white py-2 pr-3 pl-9 text-sm text-[#1F2937] placeholder-gray-400 outline-none transition focus:border-[#7C3AED] focus:ring-3 focus:ring-purple-200">
            </div>
            <button type="submit"
                    class="cursor-pointer rounded-xl border border-[#E5E7EB] bg-white px-4 py-2 text-sm font-medium text-[#374151] transition hover:bg-purple-50 hover:text-[#6D28D9]">
                Cari
            </button>
            @if ($search !== '')
                <a href="{{ route('departemen.index') }}"
                   class="rounded-xl border border-[#E5E7EB] bg-white p-2 text-[#6B7280] transition hover:bg-gray-50"
                   title="Reset">
                    <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                </a>
            @endif
        </form>
    </section>

    <!-- Table Card -->
    <section class="card-pastel overflow-hidden rounded-3xl">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#ECEEF8] text-left text-sm">
                <thead class="bg-[#F8F9FE] text-xs font-semibold tracking-wider text-[#8C8FA3] uppercase">
                    <tr>
                        <th class="px-4 py-3.5">No.</th>
                        <th class="px-4 py-3.5">Nama Departemen</th>
                        <th class="px-4 py-3.5">Deskripsi</th>
                        <th class="px-4 py-3.5">Jumlah Pegawai</th>
                        <th class="px-4 py-3.5">Tanggal Dibuat</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E7EB] bg-white">
                    @forelse ($departemens as $item)
                        <tr class="transition hover:bg-purple-50/30">
                            <td class="px-4 py-3.5 whitespace-nowrap text-[#6B7280]">
                                {{ $departemens->firstItem() + $loop->index }}
                            </td>
                            <td class="px-4 py-3.5 font-semibold whitespace-nowrap text-[#1F2937]">
                                {{ $item->nama_departemen }}
                            </td>
                            <td class="max-w-md px-4 py-3.5 text-[#6B7280]">
                                {{ $item->deskripsi ?: '-' }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full bg-[#EBF1FE] px-2.5 py-0.5 text-xs font-semibold text-[#0A1680]">
                                    {{ $item->pegawai_count }} Pegawai
                                </span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-[#6B7280]">
                                {{ $item->created_at ? $item->created_at->locale('id')->translatedFormat('d M Y') : '-' }}
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <button type="button"
                                            data-url="{{ route('departemen.update', $item) }}"
                                            data-nama="{{ $item->nama_departemen }}"
                                            data-deskripsi="{{ $item->deskripsi }}"
                                            onclick="openDepartemenModal('edit', this)"
                                            title="Edit Departemen"
                                            class="cursor-pointer rounded-lg border border-[#E5E7EB] bg-white p-1.5 text-[#4B5563] transition hover:border-purple-200 hover:bg-purple-50 hover:text-[#7C3AED]">
                                        <i data-lucide="pencil" class="h-4 w-4"></i>
                                    </button>
                                    <button type="button"
                                            data-delete-url="{{ route('departemen.destroy', $item) }}"
                                            data-delete-name="departemen {{ $item->nama_departemen }}"
                                            title="Hapus Departemen"
                                            class="cursor-pointer rounded-lg border border-[#E5E7EB] bg-white p-1.5 text-red-600 transition hover:border-red-200 hover:bg-red-50">
                                        <i data-lucide="trash-2" class="h-4 w-4"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#F3E8FF] text-[#7C3AED]">
                                    <i data-lucide="building-2" class="h-6 w-6"></i>
                                </div>
                                <p class="mt-3 text-sm font-semibold text-[#1F2937]">Data departemen belum tersedia</p>
                                <p class="mt-1 text-xs text-[#6B7280]">Tambahkan data departemen baru untuk mengelola unit kerja.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($departemens->hasPages())
            <div class="border-t border-[#E5E7EB] bg-[#F9FAFB] px-4 py-3">
                {{ $departemens->links() }}
            </div>
        @endif
    </section>

    <!-- Modal Tambah / Edit Departemen -->
    <div id="departemen-modal"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900/50 p-4 backdrop-blur-[1px]"
         role="dialog" aria-modal="true">
        <div class="w-full max-w-lg rounded-2xl border border-[#E5E7EB] bg-white p-6 shadow-xl">
            <div class="flex items-center justify-between border-b border-[#E5E7EB] pb-4">
                <h3 id="departemen-modal-title" class="text-base font-bold text-[#1F2937]">Tambah Departemen</h3>
                <button type="button" onclick="closeDepartemenModal()" class="cursor-pointer rounded-lg p-1 text-[#6B7280] hover:bg-gray-100">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <form id="departemen-modal-form" method="POST" action="{{ route('departemen.store') }}" class="mt-5 space-y-4">
                @csrf
                <input type="hidden" name="_method" id="departemen-modal-method" value="POST">

                <div>
                    <label for="nama_departemen" class="mb-1.5 block text-sm font-medium text-[#374151]">
                        Nama Departemen <span class="text-red-500">*</span>
                    </label>
                    <input id="nama_departemen"
                           name="nama_departemen"
                           type="text"
                           required
                           maxlength="100"
                           placeholder="Contoh: Engineering"
                           class="w-full rounded-xl border border-[#E5E7EB] bg-white px-3.5 py-2.5 text-sm text-[#1F2937] outline-none transition focus:border-[#7C3AED] focus:ring-3 focus:ring-purple-200">
                </div>

                <div>
                    <label for="deskripsi_dept" class="mb-1.5 block text-sm font-medium text-[#374151]">
                        Deskripsi
                    </label>
                    <textarea id="deskripsi_dept"
                              name="deskripsi"
                              rows="3"
                              placeholder="Deskripsi singkat fungsi departemen"
                              class="w-full rounded-xl border border-[#E5E7EB] bg-white px-3.5 py-2.5 text-sm text-[#1F2937] outline-none transition focus:border-[#7C3AED] focus:ring-3 focus:ring-purple-200"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-[#E5E7EB] pt-4">
                    <button type="button"
                            onclick="closeDepartemenModal()"
                            class="cursor-pointer rounded-xl border border-[#E5E7EB] bg-white px-4 py-2 text-sm font-medium text-[#374151] transition hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit"
                            class="cursor-pointer rounded-xl bg-[#0A1680] px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-[#060E54]">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function openDepartemenModal(mode, button = null) {
    const modal = document.getElementById('departemen-modal');
    const title = document.getElementById('departemen-modal-title');
    const form = document.getElementById('departemen-modal-form');
    const methodInput = document.getElementById('departemen-modal-method');
    const namaInput = document.getElementById('nama_departemen');
    const deskripsiInput = document.getElementById('deskripsi_dept');

    if (mode === 'edit' && button) {
        title.textContent = 'Edit Departemen';
        form.action = button.dataset.url || '';
        methodInput.value = 'PUT';
        namaInput.value = button.dataset.nama || '';
        deskripsiInput.value = button.dataset.deskripsi || '';
    } else {
        title.textContent = 'Tambah Departemen';
        form.action = "{{ route('departemen.store') }}";
        methodInput.value = 'POST';
        namaInput.value = '';
        deskripsiInput.value = '';
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    namaInput.focus();
}

function closeDepartemenModal() {
    const modal = document.getElementById('departemen-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.getElementById('departemen-modal')?.addEventListener('click', function (e) {
    if (e.target === this) closeDepartemenModal();
});
</script>
@endpush
