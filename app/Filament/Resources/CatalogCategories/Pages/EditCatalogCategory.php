<?php

namespace App\Filament\Resources\CatalogCategories\Pages;

use App\Filament\Resources\CatalogCategories\CatalogCategoryResource;
use App\Models\CatalogCategory;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCatalogCategory extends EditRecord
{
    protected static string $resource = CatalogCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->before(fn (DeleteAction $action, CatalogCategory $record) => CatalogCategoryResource::guardDelete($action, $record)),
        ];
    }
}
