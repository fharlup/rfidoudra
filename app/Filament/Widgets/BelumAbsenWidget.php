<?php
namespace App\Filament\Widgets;

use App\Models\Attendance;
use App\Models\Employee;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class BelumAbsenWidget extends BaseWidget
{
    protected static ?string $heading = 'Pegawai Belum Absen Hari Ini';
    protected int|string|array $columnSpan = 'full';
    protected static ?int $sort = 3;

    public function table(Table $table): Table
    {
        $sudahAbsenIds = Attendance::where('tanggal', now()->toDateString())
            ->pluck('employee_id');

        return $table
            ->query(
                Employee::query()
                    ->whereNotIn('id', $sudahAbsenIds)
            )
            ->columns([
                TextColumn::make('nama')
                    ->label('Nama Pegawai')
                    ->searchable()
                    ->icon('heroicon-o-user-circle'),

                TextColumn::make('nip')
                    ->label('NIP'),

                TextColumn::make('departemen')
                    ->label('Departemen')
                    ->badge()
                    ->color('gray'),

                TextColumn::make('rfid_id')
                    ->label('RFID ID'),
            ])
            ->paginated([5, 10])
            ->emptyStateHeading('Semua pegawai sudah absen! 🎉')
            ->emptyStateDescription('Tidak ada pegawai yang belum absen hari ini.');
    }
}