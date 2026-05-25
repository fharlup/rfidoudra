<?php
namespace App\Filament\Resources\EvaluationCategories;

use App\Filament\Resources\EvaluationCategories\Pages\CreateEvaluationCategory;
use App\Filament\Resources\EvaluationCategories\Pages\EditEvaluationCategory;
use App\Filament\Resources\EvaluationCategories\Pages\ListEvaluationCategories;
use App\Filament\Resources\EvaluationCategories\Schemas\EvaluationCategoryForm;
use App\Filament\Resources\EvaluationCategories\Tables\EvaluationCategoriesTable;
use App\Models\EvaluationCategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EvaluationCategoryResource extends Resource
{
    protected static ?string $model = EvaluationCategory::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function getNavigationGroup(): ?string
    {
        return 'Master Data';
    }

    public static function getNavigationLabel(): string
    {
        return 'Kategori Penilaian';
    }

    public static function getNavigationSort(): ?int
    {
        return 2;
    }

    public static function form(Schema $schema): Schema
    {
        return EvaluationCategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EvaluationCategoriesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListEvaluationCategories::route('/'),
            'create' => CreateEvaluationCategory::route('/create'),
            'edit'   => EditEvaluationCategory::route('/{record}/edit'),
        ];
    }
}