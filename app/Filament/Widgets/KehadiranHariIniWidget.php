<?php
namespace App\Filament\Widgets;

use App\Models\Attendance;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class KehadiranHariIniWidget extends BaseWidget
{
    protected static ?string $heading = 'Kehadiran Hari Ini';
    protected int|string|array $columnSpan = 'full';
    protected static ?int $sort = 2;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Attendance::query()
                    ->with('employee')
                    ->where('tanggal', now()->toDateString())
                    ->latest('waktu_masuk')
            )
            ->columns([
                TextColumn::make('employee.nama')
                    ->label('Nama Pegawai')
                    ->searchable()
                    ->icon('heroicon-o-user-circle'),

                TextColumn::make('employee.departemen')
                    ->label('Departemen'),

                TextColumn::make('waktu_masuk')
                    ->label('Jam Masuk'),

                TextColumn::make('waktu_keluar')
                    ->label('Jam Pulang')
                    ->default('-'),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match($state) {
                        'TEPAT WAKTU' => 'success',
                        'TERLAMBAT'   => 'danger',
                        default       => 'gray',
                    }),
            ])
            ->paginated([5, 10, 25]);
    }
}