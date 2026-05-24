<?php

namespace App\Filament\Resources\EvaluationCategories\Pages;

use App\Filament\Resources\EvaluationCategories\EvaluationCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEvaluationCategories extends ListRecords
{
    protected static string $resource = EvaluationCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
