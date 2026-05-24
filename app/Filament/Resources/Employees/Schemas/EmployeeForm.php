<?php

namespace App\Filament\Resources\Employees\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EmployeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('rfid_id')
                    ->required(),
                TextInput::make('nama')
                    ->required(),
                TextInput::make('nip')
                    ->required(),
                TextInput::make('departemen')
                    ->required(),
            ]);
    }
}
