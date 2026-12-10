<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\CatalogItems\CatalogItemResource;
use App\Models\CatalogItem;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class RecentCatalogItems extends TableWidget
{
    protected static ?int $sort = 9;

    protected int|string|array $columnSpan = 1;

    public function table(Table $table): Table
    {
        return $table
            ->heading('Katalog terbaru')
            ->query(fn (): Builder => CatalogItem::query()->with('category')->latest()->limit(5))
            ->columns([
                TextColumn::make('title')->label('Judul')->limit(26)->weight('medium'),
                TextColumn::make('category.name')->label('Kategori')->badge()->color('gray'),
                TextColumn::make('price_type')->label('Harga')->badge(),
                IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->recordUrl(fn (CatalogItem $record) => CatalogItemResource::getUrl('edit', ['record' => $record]))
            ->paginated(false)
            ->emptyStateHeading('Belum ada katalog item');
    }
}
