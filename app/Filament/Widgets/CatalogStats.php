<?php

namespace App\Filament\Widgets;

use App\Models\CatalogCategory;
use App\Models\CatalogItem;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CatalogStats extends StatsOverviewWidget
{
    protected static ?int $sort = 7;

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        $items = CatalogItem::count();
        $itemsActive = CatalogItem::active()->count();
        $categories = CatalogCategory::count();
        $categoriesActive = CatalogCategory::active()->count();
        $withoutImage = CatalogItem::doesntHave('media')->count();

        return [
            Stat::make('Total katalog item', number_format($items))
                ->description("{$itemsActive} aktif · ".($items - $itemsActive).' nonaktif'),

            // Hanya yang benar-benar tampil di Home (aktif + kategori aktif)
            Stat::make('Featured di Home', number_format(CatalogItem::visible()->featured()->count()))
                ->description('Aktif dan ditandai featured'),

            Stat::make('Kategori katalog', number_format($categories))
                ->description("{$categoriesActive} aktif"),

            Stat::make('Item tanpa gambar', number_format($withoutImage))
                ->description($withoutImage > 0 ? 'Perlu dilengkapi' : 'Semua sudah punya gambar')
                ->color($withoutImage > 0 ? 'warning' : 'success'),
        ];
    }
}
