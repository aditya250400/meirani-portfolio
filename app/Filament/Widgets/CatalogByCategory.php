<?php

namespace App\Filament\Widgets;

use App\Models\CatalogCategory;
use Filament\Widgets\ChartWidget;

class CatalogByCategory extends ChartWidget
{
    protected ?string $heading = 'Katalog per kategori';

    protected static ?int $sort = 8;

    protected int|string|array $columnSpan = 1;

    protected ?string $maxHeight = '260px';

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $rows = CatalogCategory::query()
            ->withCount('items')
            ->orderBy('sort_order')->orderBy('name')
            ->get()
            ->filter(fn ($c) => $c->items_count > 0)
            ->values();

        $colors = ['#ec4899', '#8b5cf6', '#f59e0b', '#10b981', '#3b82f6', '#ef4444', '#14b8a6', '#a855f7'];

        return [
            'datasets' => [[
                'label' => 'Item',
                'data' => $rows->pluck('items_count')->all(),
                'backgroundColor' => $rows->keys()->map(fn ($i) => $colors[$i % count($colors)])->all(),
                'borderWidth' => 0,
            ]],
            'labels' => $rows->pluck('name')->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['position' => 'bottom']],
            'scales' => ['x' => ['display' => false], 'y' => ['display' => false]],
        ];
    }
}
