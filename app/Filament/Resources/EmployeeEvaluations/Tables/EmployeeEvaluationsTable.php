<?php
namespace App\Filament\Resources\EmployeeEvaluations\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Tables\Enums\FiltersLayout;
use Illuminate\Database\Eloquent\Builder;

class EmployeeEvaluationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('employee.nama')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-user-circle'),

                TextColumn::make('employee.rfid_id')
                    ->label('ID'),

                TextColumn::make('skor')
                    ->label('Penilaian')
                    ->badge()
                    ->formatStateUsing(fn (int $state): string => match($state) {
                        1 => 'Sangat Buruk',
                        2 => 'Buruk',
                        3 => 'Cukup',
                        4 => 'Baik',
                        5 => 'Sangat Baik',
                        default => '-',
                    })
                    ->color(fn (int $state): string => match($state) {
                        1 => 'danger',
                        2 => 'warning',
                        3 => 'gray',
                        4 => 'info',
                        5 => 'success',
                        default => 'gray',
                    }),

                TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->limit(40)
                    ->default('-'),
            ])
            ->filters([
                Filter::make('periode')
                    ->form([
                        Select::make('bulan')
                            ->label('Bulan')
                            ->options(
                                collect(range(0, 11))->mapWithKeys(fn ($i) => [
                                    now()->startOfMonth()->subMonths($i)->format('Y-m') =>
                                    now()->startOfMonth()->subMonths($i)->translatedFormat('F Y')
                                ])
                            )
                            ->default(now()->format('Y-m')),
                    ])
                    ->query(fn (Builder $q, array $data) =>
                        $q->when($data['bulan'] ?? null, fn ($q, $v) => $q->where('periode', $v))
                    ),

                SelectFilter::make('evaluation_category_id')
                    ->label('Kategori')
                    ->relationship('evaluationCategory', 'nama_kategori'),
            ])
            ->filtersLayout(FiltersLayout::AboveContent)
            ->recordActions([
                Action::make('nilai')
                    ->label('')
                    ->icon('heroicon-o-pencil-square')
                    ->modalHeading(fn ($record) =>
                        strtoupper($record->employee->nama) . ' — ' . $record->employee->rfid_id
                    )
                    ->modalWidth('2xl')
                    ->form([
                        Radio::make('skor')
                            ->label('Penilaian')
                            ->options([
                                1 => 'Sangat Buruk',
                                2 => 'Buruk',
                                3 => 'Cukup',
                                4 => 'Baik',
                                5 => 'Sangat Baissk',
                            ])
                            ->descriptions([
                                1 => '★',
                                2 => '★★',
                                3 => '★★★',
                                4 => '★★★★',
                                5 => '★★★★★',
                            ])
                            ->inline()
                            ->inlineLabel(false)
                            ->required(),

                        Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->placeholder('Deskripsi penilaian...')
                            ->nullable()
                            ->columnSpanFull(),
                    ])
                    ->fillForm(fn ($record): array => [
                        'skor'       => $record->skor,
                        'keterangan' => $record->keterangan,
                    ])
                    ->action(function ($record, array $data): void {
                        $record->update([
                            'skor'       => $data['skor'],
                            'keterangan' => $data['keterangan'],
                        ]);
                    })
                    ->modalSubmitActionLabel('SIMPAN'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}