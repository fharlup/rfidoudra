<?php
namespace App\Filament\Resources\Attendances\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;

class AttendancesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->heading('Penilaian Kehadiran')
            ->columns([
                TextColumn::make('employee.nama')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-user-circle'),

                TextColumn::make('employee.rfid_id')
                    ->label('ID'),

                TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d-m-Y')
                    ->sortable(),

                TextColumn::make('waktu_masuk')
                    ->label('Datang'),

                TextColumn::make('waktu_keluar')
                    ->label('Pulang')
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
            ->filters([
                Filter::make('tanggal_range')
                    ->form([
                        DatePicker::make('dari')
                            ->label('Dari')
                            ->default(now()),
                        DatePicker::make('sampai')
                            ->label('Sampai')
                            ->default(now()),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['dari'],    fn ($q, $v) => $q->whereDate('tanggal', '>=', $v))
                            ->when($data['sampai'],  fn ($q, $v) => $q->whereDate('tanggal', '<=', $v));
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['dari'])   $indicators[] = 'Dari: '   . $data['dari'];
                        if ($data['sampai']) $indicators[] = 'Sampai: ' . $data['sampai'];
                        return $indicators;
                    }),
            ])
            ->filtersLayout(\Filament\Tables\Enums\FiltersLayout::AboveContent)
            ->recordActions([
                EditAction::make()->label('')->icon('heroicon-o-pencil-square'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }
}