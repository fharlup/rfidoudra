<?php
namespace App\Filament\Resources\EmployeeEvaluations\Schemas;

use App\Models\Employee;
use App\Models\EvaluationCategory;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class EmployeeEvaluationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('employee_id')
                    ->label('Pegawai')
                    ->options(Employee::pluck('nama', 'id'))
                    ->searchable()
                    ->required(),
                Select::make('evaluation_category_id')
                    ->label('Kategori Penilaian')
                    ->options(EvaluationCategory::pluck('nama_kategori', 'id'))
                    ->searchable()
                    ->required(),
                TextInput::make('skor')
                    ->label('Skor (1-5)')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(5)
                    ->required(),
                TextInput::make('periode')
                    ->label('Periode')
                    ->type('month') // Memunculkan native month picker browser
                    ->required(),
                Textarea::make('keterangan')
                    ->label('Keterangan')
                    ->nullable()
                    ->columnSpanFull(),
            ]);
    }
}