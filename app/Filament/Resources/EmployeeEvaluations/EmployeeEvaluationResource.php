<?php

namespace App\Filament\Resources\EmployeeEvaluations;

use App\Filament\Resources\EmployeeEvaluations\Pages\CreateEmployeeEvaluation;
use App\Filament\Resources\EmployeeEvaluations\Pages\EditEmployeeEvaluation;
use App\Filament\Resources\EmployeeEvaluations\Pages\ListEmployeeEvaluations;
use App\Filament\Resources\EmployeeEvaluations\Schemas\EmployeeEvaluationForm;
use App\Filament\Resources\EmployeeEvaluations\Tables\EmployeeEvaluationsTable;
use App\Models\EmployeeEvaluation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EmployeeEvaluationResource extends Resource
{
    protected static ?string $model = EmployeeEvaluation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return EmployeeEvaluationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EmployeeEvaluationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEmployeeEvaluations::route('/'),
            'create' => CreateEmployeeEvaluation::route('/create'),
            'edit' => EditEmployeeEvaluation::route('/{record}/edit'),
        ];
    }
}
