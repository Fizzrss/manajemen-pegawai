@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan informasi dan statistik pegawai')

@section('content')
    <!-- Dashboard Header -->
    <section class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-[#1F2937] sm:text-3xl">
                Selamat Datang kembali, {{ auth()->user()->name }}!
            </h2>
            <p class="mt-1 text-sm text-[#8C8FA3]">
                Ringkasan informasi dan statistik kepegawaian perusahaan secara menyeluruh.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('pegawai.index') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-[#E2E8F0] bg-[#FCFDFF] px-4 py-2.5 text-sm font-semibold text-[#374151] shadow-xs transition hover:border-[#93B2F8] hover:bg-[#EBF1FE] hover:text-[#0A1680]">
                <i data-lucide="users" class="h-4 w-4 text-[#64748B]"></i>
                <span>Data Pegawai</span>
            </a>
            <a href="{{ route('pegawai.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-[#0A1680] px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#060E54]">
                <i data-lucide="plus" class="h-4 w-4"></i>
                <span>Tambah Pegawai</span>
            </a>
        </div>
    </section>

    <!-- KPI Cards -->
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <!-- Total Pegawai -->
        <div class="rounded-2xl bg-[#0A1680] p-5 text-white shadow-sm transition hover:bg-[#060E54]">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-white/90">Total Pegawai</p>
                    <p class="mt-2 text-3xl font-bold tracking-tight">{{ number_format($totalPegawai) }}</p>
                    <p class="mt-1.5 text-xs text-white/80">Seluruh pegawai terdaftar</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/15 text-white">
                    <i data-lucide="users" class="h-6 w-6"></i>
                </div>
            </div>
        </div>

        <!-- Pegawai Aktif -->
        <div class="card-pastel rounded-2xl p-5 transition hover:border-[#93B2F8]">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-[#64748B]">Pegawai Aktif</p>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-[#1F2937]">{{ number_format($pegawaiAktif) }}</p>
                    <p class="mt-1.5 text-xs font-medium text-[#16A34A]">
                        {{ $totalPegawai > 0 ? round(($pegawaiAktif / $totalPegawai) * 100, 1) : 0 }}% dari total pegawai
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#DCFCE7] text-[#16A34A]">
                    <i data-lucide="user-check" class="h-6 w-6"></i>
                </div>
            </div>
        </div>

        <!-- Pegawai Tidak Aktif -->
        <div class="card-pastel rounded-2xl p-5 transition hover:border-[#93B2F8]">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-[#64748B]">Pegawai Tidak Aktif</p>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-[#1F2937]">{{ number_format($pegawaiTidakAktif) }}</p>
                    <p class="mt-1.5 text-xs text-[#64748B]">
                        {{ $totalPegawai > 0 ? round(($pegawaiTidakAktif / $totalPegawai) * 100, 1) : 0 }}% dari total pegawai
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#FEE2E2] text-[#B91C1C]">
                    <i data-lucide="user-x" class="h-6 w-6"></i>
                </div>
            </div>
        </div>

        <!-- Total Departemen -->
        <div class="card-pastel rounded-2xl p-5 transition hover:border-[#93B2F8]">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-[#64748B]">Total Departemen</p>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-[#1F2937]">{{ number_format($totalDepartemen) }}</p>
                    <p class="mt-1.5 text-xs text-[#64748B]">Unit departemen aktif</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#EBF1FE] text-[#0A1680]">
                    <i data-lucide="building-2" class="h-6 w-6"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Charts Grid -->
    <section id="dashboard-charts"
             data-total-pegawai="{{ $totalPegawai }}"
             data-gender="{{ json_encode($genderData) }}"
             data-departemen="{{ json_encode($departemenData) }}"
             data-monthly="{{ json_encode($monthlyData) }}"
             class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- 1. Grafik Jenis Kelamin (Doughnut Chart) -->
        <div class="card-pastel rounded-3xl p-6 lg:col-span-5">
            <div class="mb-4">
                <h3 class="text-base font-bold text-[#1F2937]">Pegawai Berdasarkan Jenis Kelamin</h3>
                <p class="text-xs text-[#8C8FA3]">Distribusi pegawai laki-laki dan perempuan</p>
            </div>

            @if ($totalPegawai === 0)
                <div class="flex h-64 flex-col items-center justify-center rounded-2xl border border-dashed border-[#DFD5FF] bg-[#F8F7FF] p-6 text-center">
                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#EFEAFF] text-[#8B5CF6]">
                        <i data-lucide="users" class="h-5 w-5"></i>
                    </div>
                    <p class="mt-3 text-sm font-semibold text-[#1F2937]">Belum ada data pegawai</p>
                    <p class="mt-1 text-xs text-[#8C8FA3]">Grafik akan muncul setelah data pegawai ditambahkan.</p>
                </div>
            @else
                <div class="relative mx-auto h-64 max-w-xs">
                    <canvas id="genderChart"></canvas>
                </div>
                <div class="mt-4 grid grid-cols-2 gap-3 border-t border-[#E2E8F0] pt-4 text-xs">
                    <div class="flex items-center justify-between rounded-xl bg-[#EBF1FE] px-3 py-2">
                        <span class="flex items-center gap-2 font-medium text-[#1F2937]">
                            <span class="h-2.5 w-2.5 rounded-full bg-[#0A1680]"></span>
                            Laki-laki
                        </span>
                        <span class="font-bold text-[#1F2937]">{{ $genderData['counts'][0] }}</span>
                    </div>
                    <div class="flex items-center justify-between rounded-xl bg-[#FBEDB0]/55 px-3 py-2">
                        <span class="flex items-center gap-2 font-medium text-[#1F2937]">
                            <span class="h-2.5 w-2.5 rounded-full bg-[#F1B94C]"></span>
                            Perempuan
                        </span>
                        <span class="font-bold text-[#1F2937]">{{ $genderData['counts'][1] }}</span>
                    </div>
                </div>
            @endif
        </div>

        <!-- 2. Grafik Pegawai Berdasarkan Departemen (Bar Chart) -->
        <div class="card-pastel rounded-3xl p-6 lg:col-span-7">
            <div class="mb-4">
                <h3 class="text-base font-bold text-[#1F2937]">Pegawai Berdasarkan Departemen</h3>
                <p class="text-xs text-[#8C8FA3]">Jumlah pegawai di setiap departemen perusahaan</p>
            </div>

            @if (count($departemenData['labels']) === 0 || $totalPegawai === 0)
                <div class="flex h-72 flex-col items-center justify-center rounded-2xl border border-dashed border-[#DFD5FF] bg-[#F8F7FF] p-6 text-center">
                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#EFEAFF] text-[#8B5CF6]">
                        <i data-lucide="building-2" class="h-5 w-5"></i>
                    </div>
                    <p class="mt-3 text-sm font-semibold text-[#1F2937]">Data statistik departemen belum tersedia</p>
                    <p class="mt-1 text-xs text-[#8C8FA3]">Tambahkan data pegawai untuk melihat distribusi per departemen.</p>
                </div>
            @else
                <div class="relative h-72 w-full">
                    <canvas id="departemenChart"></canvas>
                </div>
            @endif
        </div>

        <!-- 3. Grafik Penambahan Pegawai Per Bulan (Line Chart) -->
        <div class="card-pastel rounded-3xl p-6 lg:col-span-12">
            <div class="mb-4 flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                <div>
                    <h3 class="text-base font-bold text-[#1F2937]">Penambahan Pegawai Per Bulan</h3>
                    <p class="text-xs text-[#8C8FA3]">Tren pegawai baru berdasarkan tanggal masuk dalam 12 bulan terakhir</p>
                </div>
                <span class="inline-flex items-center rounded-xl bg-[#EBF1FE] px-3 py-1 text-xs font-semibold text-[#0A1680]">
                    12 Bulan Terakhir
                </span>
            </div>

            @if (array_sum($monthlyData['counts']) === 0)
                <div class="flex h-64 flex-col items-center justify-center rounded-2xl border border-dashed border-[#DFD5FF] bg-[#F8F7FF] p-6 text-center">
                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#EFEAFF] text-[#8B5CF6]">
                        <i data-lucide="calendar" class="h-5 w-5"></i>
                    </div>
                    <p class="mt-3 text-sm font-semibold text-[#1F2937]">Belum ada penambahan pegawai dalam 12 bulan terakhir</p>
                    <p class="mt-1 text-xs text-[#8C8FA3]">Grafik tren bulanan akan otomatis terisi saat pegawai baru ditambahkan.</p>
                </div>
            @else
                <div class="relative h-72 w-full">
                    <canvas id="monthlyChart"></canvas>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const Chart = window.Chart;
    if (!Chart) return;

    const chartsRoot = document.getElementById('dashboard-charts');
    if (!chartsRoot) return;

    const totalPegawai = Number(chartsRoot.dataset.totalPegawai || 0);
    const genderData = JSON.parse(chartsRoot.dataset.gender || '{"labels":[],"counts":[]}');
    const departemenData = JSON.parse(chartsRoot.dataset.departemen || '{"labels":[],"counts":[]}');
    const monthlyData = JSON.parse(chartsRoot.dataset.monthly || '{"labels":[],"counts":[]}');

    // 1. Doughnut Chart - Jenis Kelamin (Chart.js Docs Style)
    const genderCanvas = document.getElementById('genderChart');
    if (genderCanvas && totalPegawai > 0) {
        new Chart(genderCanvas, {
            type: 'doughnut',
            data: {
                labels: genderData.labels,
                datasets: [{
                    data: genderData.counts,
                    backgroundColor: ['#0A1680', '#F1B94C'],
                    borderColor: '#FFFFFF',
                    borderWidth: 2,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top'
                    },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                const value = ctx.raw || 0;
                                const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                const pct = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                return ` ${ctx.label}: ${value} orang (${pct}%)`;
                            }
                        }
                    }
                }
            }
        });
    }

    // 2. Bar Chart - Departemen (Chart.js Docs Style)
    const deptCanvas = document.getElementById('departemenChart');
    if (deptCanvas && departemenData.labels.length > 0 && totalPegawai > 0) {
        const barBgPalette = [
            '#0A1680',
            '#16A34A',
            '#F1B94C',
            '#93B2F8',
            '#B91C1C'
        ];
        const barBorderPalette = [
            '#060E54',
            '#15803D',
            '#D97706',
            '#3B82F6',
            '#991B1B'
        ];
        const barBgColors = departemenData.labels.map((_, i) => barBgPalette[i % barBgPalette.length]);
        const barBorderColors = departemenData.labels.map((_, i) => barBorderPalette[i % barBorderPalette.length]);

        const wrappedDeptLabels = departemenData.labels.map((label) =>
            label.includes(' ') ? label.split(' ') : label
        );

        new Chart(deptCanvas, {
            type: 'bar',
            data: {
                labels: wrappedDeptLabels,
                datasets: [{
                    data: departemenData.counts,
                    backgroundColor: barBgColors,
                    borderColor: barBorderColors,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            title: (items) => departemenData.labels[items[0]?.dataIndex ?? 0] || '',
                            label: (ctx) => ` ${ctx.raw} pegawai`
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            offset: true
                        },
                        ticks: {
                            maxRotation: 0,
                            minRotation: 0,
                            autoSkip: false,
                            font: { size: 11 }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            stepSize: 1
                        }
                    }
                }
            }
        });
    }

    // 3. Line Chart - Penambahan Pegawai Per Bulan (Chart.js Docs Style)
    const monthlyCanvas = document.getElementById('monthlyChart');
    if (monthlyCanvas && monthlyData.counts.some((v) => v > 0)) {
        new Chart(monthlyCanvas, {
            type: 'line',
            data: {
                labels: monthlyData.labels,
                datasets: [{
                    data: monthlyData.counts,
                    fill: false,
                    borderColor: 'rgb(22, 163, 74)',
                    backgroundColor: 'rgb(22, 163, 74)',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => ` ${ctx.raw} pegawai baru`
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            stepSize: 1
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush
