<?php

namespace App\Filament\Resources\CatalogItems\Tables;

use App\Enums\CatalogActionType;
use App\Enums\CatalogPriceType;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CatalogItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['category', 'media']))
            ->columns([
                SpatieMediaLibraryImageColumn::make('image')->label('Gambar')->collection('image')->conversion('thumb')->square()->size(56),
                TextColumn::make('title')->label('Judul')->searchable()->weight('medium')->limit(40),
                TextColumn::make('category.name')->label('Kategori')->badge()->color('gray')->sortable(),
                TextColumn::make('price_type')->label('Jenis harga')->badge(),
                TextColumn::make('price')->label('Harga')
                    ->formatStateUsing(fn ($state) => $state === null ? '—' : 'Rp '.number_format((float) $state, 0, ',', '.')),
                TextColumn::make('action_type')->label('CTA')->badge()->toggleable(),
                ToggleColumn::make('is_featured')->label('Featured'),
                ToggleColumn::make('is_active')->label('Aktif'),
            ])
            ->filters([
                SelectFilter::make('category_id')->label('Kategori')->relationship('category', 'name'),
                SelectFilter::make('price_type')->label('Jenis harga')->options(CatalogPriceType::class),
                SelectFilter::make('action_type')->label('Jenis CTA')->options(CatalogActionType::class),
                TernaryFilter::make('is_featured')->label('Featured'),
                TernaryFilter::make('is_active')->label('Aktif'),
            ])
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
