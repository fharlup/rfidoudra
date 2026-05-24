<?php
namespace App\Filament\Resources\Attendances\Schemas;

use App\Models\Employee;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class AttendanceForm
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
                DatePicker::make('tanggal')
                    ->label('Tanggal')
                    ->required(),
                TimePicker::make('waktu_masuk')
                    ->label('Jam Masuk')
                    ->required(),
                TimePicker::make('waktu_keluar')
                    ->label('Jam Keluar')
                    ->nullable(),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'TEPAT WAKTU' => 'Tepat Waktu',
                        'TERLAMBAT'   => 'Terlambat',
                        'ABSEN'       => 'Absen',
                    ])
                    ->required(),
            ]);
    }
}