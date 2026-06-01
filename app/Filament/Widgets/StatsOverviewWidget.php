<?php
namespace App\Filament\Widgets;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\EmployeeEvaluation;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $today       = now()->toDateString();
        $totalPegawai = Employee::count();
        $hadirHariIni = Attendance::where('tanggal', $today)->count();
        $terlambat    = Attendance::where('tanggal', $today)->where('status', 'TERLAMBAT')->count();
        $belumAbsen   = $totalPegawai - $hadirHariIni;
        $rataRataSkor = EmployeeEvaluation::where('periode', now()->format('Y-m'))->avg('skor');

        return [
            Stat::make('Total Pegawai', $totalPegawai)
                ->description('Terdaftar di sistem')
                ->icon('heroicon-o-users')
                ->color('info'),

            Stat::make('Hadir Hari Ini', $hadirHariIni . ' / ' . $totalPegawai)
                ->description($terlambat . ' orang terlambat')
                ->icon('heroicon-o-check-circle')
                ->color('success'),

            Stat::make('Belum Absen', $belumAbsen)
                ->description('Per hari ini ' . now()->format('d M Y'))
                ->icon('heroicon-o-x-circle')
                ->color($belumAbsen > 0 ? 'danger' : 'success'),

            Stat::make('Rata-rata Penilaian', $rataRataSkor ? number_format($rataRataSkor, 1) . ' / 5' : '-')
                ->description('Bulan ' . now()->translatedFormat('F Y'))
                ->icon('heroicon-o-star')
                ->color('warning'),
        ];
    }
}