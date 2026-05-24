<?php

namespace App\Filament\Resources\EvaluationCategories\Pages;

use App\Filament\Resources\EvaluationCategories\EvaluationCategoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditEvaluationCategory extends EditRecord
{
    protected static string $resource = EvaluationCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
