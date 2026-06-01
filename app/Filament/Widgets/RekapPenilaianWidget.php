<?php
namespace App\Filament\Widgets;

use App\Models\Employee;
use App\Models\EmployeeEvaluation;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class RekapPenilaianWidget extends BaseWidget
{
    protected static ?string $heading = 'Rekapitulasi Penilaian Bulan Ini';
    protected int|string|array $columnSpan = 'full';
    protected static ?int $sort = 4;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Employee::query()
                    ->withAvg(
                        ['evaluations' => fn ($q) => $q->where('periode', now()->format('Y-m'))],
                        'skor'
                    )
                    ->withCount(
                        ['evaluations' => fn ($q) => $q->where('periode', now()->format('Y-m'))]
                    )
            )
            ->columns([
                TextColumn::make('nama')
                    ->label('Nama Pegawai')
                    ->searchable()
                    ->icon('heroicon-o-user-circle'),

                TextColumn::make('departemen')
                    ->label('Departemen'),

                TextColumn::make('evaluations_count')
                    ->label('Jumlah Penilaian')
                    ->default('0'),

                TextColumn::make('evaluations_avg_skor')
                    ->label('Rata-rata Skor')
                    ->formatStateUsing(fn ($state) => $state
                        ? number_format($state, 1) . ' / 5'
                        : 'Belum dinilai'
                    )
                    ->badge()
                    ->color(fn ($state): string => match(true) {
                        $state === null      => 'gray',
                        $state >= 4.5        => 'success',
                        $state >= 3.0        => 'info',
                        $state >= 2.0        => 'warning',
                        default              => 'danger',
                    }),
            ])
            ->paginated([5, 10, 25])
            ->emptyStateHeading('Belum ada data penilaian bulan ini.');
    }
}