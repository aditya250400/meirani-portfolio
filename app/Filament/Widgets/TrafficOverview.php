<?php

namespace App\Filament\Widgets;

use App\Support\TrafficStats;
use Filament\Widgets\ChartWidget;

class TrafficOverview extends ChartWidget
{
    protected ?string $heading = 'Traffic Overview';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '280px';

    public ?string $filter = '7';

    protected function getFilters(): ?array
    {
        return [
            '7' => '7 hari terakhir',
            '30' => '30 hari terakhir',
            '12m' => '12 bulan terakhir',
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $rows = match ($this->filter) {
            '30' => TrafficStats::daily(30),
            '12m' => TrafficStats::monthly(12),
            default => TrafficStats::daily(7),
        };

        return [
            'datasets' => [
                [
                    'label' => 'Page views',
                    'data' => $rows->pluck('views')->all(),
                    'borderColor' => '#ec4899',
                    'backgroundColor' => 'rgba(236, 72, 153, 0.12)',
                    'fill' => true,
                    'tension' => 0.35,
                ],
                [
                    'label' => 'Pengunjung',
                    'data' => $rows->pluck('visitors')->all(),
                    'borderColor' => '#8b5cf6',
                    'backgroundColor' => 'rgba(139, 92, 246, 0.12)',
                    'fill' => true,
                    'tension' => 0.35,
                ],
            ],
            'labels' => $rows->pluck('label')->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]],
            ],
        ];
    }
}
