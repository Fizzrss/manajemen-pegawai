<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use App\Models\Pegawai;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $statusCounts = Pegawai::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $pegawaiAktif = (int) ($statusCounts['Aktif'] ?? 0);
        $pegawaiTidakAktif = (int) ($statusCounts['Tidak Aktif'] ?? 0);
        $totalPegawai = $pegawaiAktif + $pegawaiTidakAktif;
        $totalDepartemen = Departemen::count();

        $genderCounts = Pegawai::query()
            ->select('jenis_kelamin', DB::raw('COUNT(*) as total'))
            ->groupBy('jenis_kelamin')
            ->pluck('total', 'jenis_kelamin');

        $genderData = [
            'labels' => ['Laki-laki', 'Perempuan'],
            'counts' => [
                (int) ($genderCounts['Laki-laki'] ?? 0),
                (int) ($genderCounts['Perempuan'] ?? 0),
            ],
        ];

        $departemenStats = Departemen::query()
            ->withCount('pegawai')
            ->orderBy('nama_departemen')
            ->get(['id', 'nama_departemen']);

        $departemenData = [
            'labels' => $departemenStats->pluck('nama_departemen')->values()->all(),
            'counts' => $departemenStats->pluck('pegawai_count')->map(fn ($v) => (int) $v)->values()->all(),
        ];

        $startMonth = Carbon::now()->subMonths(11)->startOfMonth();
        $endMonth = Carbon::now()->endOfMonth();

        $driver = DB::connection()->getDriverName();
        $yearExpr = $driver === 'sqlite' ? "CAST(strftime('%Y', tanggal_masuk) AS INTEGER)" : 'YEAR(tanggal_masuk)';
        $monthExpr = $driver === 'sqlite' ? "CAST(strftime('%m', tanggal_masuk) AS INTEGER)" : 'MONTH(tanggal_masuk)';

        $monthlyRaw = Pegawai::query()
            ->whereBetween('tanggal_masuk', [$startMonth->toDateString(), $endMonth->toDateString()])
            ->select(
                DB::raw("{$yearExpr} as tahun"),
                DB::raw("{$monthExpr} as bulan"),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('tahun', 'bulan')
            ->get()
            ->keyBy(fn ($row) => sprintf('%04d-%02d', $row->tahun, $row->bulan));

        $monthlyLabels = [];
        $monthlyCounts = [];

        for ($i = 0; $i < 12; $i++) {
            $monthDate = $startMonth->copy()->addMonths($i);
            $key = $monthDate->format('Y-m');
            $monthlyLabels[] = $monthDate->locale('id')->translatedFormat('M Y');
            $monthlyCounts[] = (int) ($monthlyRaw->get($key)->total ?? 0);
        }

        $monthlyData = [
            'labels' => $monthlyLabels,
            'counts' => $monthlyCounts,
        ];

        return view('dashboard.index', compact(
            'totalPegawai',
            'pegawaiAktif',
            'pegawaiTidakAktif',
            'totalDepartemen',
            'genderData',
            'departemenData',
            'monthlyData'
        ));
    }
}
