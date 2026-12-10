<?php

namespace App\Filament\Resources\CatalogCategories\Tables;

use App\Filament\Resources\CatalogCategories\CatalogCategoryResource;
use App\Models\CatalogCategory;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

class CatalogCategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable()->weight('medium'),
                TextColumn::make('slug')->color('gray')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('description')->label('Deskripsi')->limit(50)->toggleable(),
                TextColumn::make('items_count')->counts('items')->label('Jumlah item')->badge(),
                ToggleColumn::make('is_active')->label('Aktif'),
            ])
            ->filters([
                TernaryFilter::make('is_active')->label('Status aktif'),
            ])
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->before(fn (DeleteAction $action, CatalogCategory $record) => CatalogCategoryResource::guardDelete($action, $record)),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->before(fn (DeleteBulkAction $action, Collection $records) => CatalogCategoryResource::guardDelete($action, $records)),
                ]),
            ]);
    }
}
