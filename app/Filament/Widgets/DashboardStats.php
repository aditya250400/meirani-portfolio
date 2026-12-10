<?php

namespace App\Filament\Widgets;

use App\Enums\ContentStatus;
use App\Models\Platform;
use App\Models\Post;
use App\Models\Project;
use App\Models\SocialLink;
use App\Support\TrafficStats;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getColumns(): int
    {
        return 3;
    }

    protected function getStats(): array
    {
        $week = TrafficStats::daily(7);

        $projects = Project::count();
        $projectsPublished = Project::where('status', ContentStatus::Published)->count();
        $posts = Post::count();
        $postsPublished = Post::where('status', ContentStatus::Published)->count();
        $links = SocialLink::count();
        $linksActive = SocialLink::where('is_active', true)->count();

        return [
            Stat::make('Pengunjung hari ini', number_format(TrafficStats::visitorsToday()))
                ->description('Zona waktu WIB')
                ->chart($week->pluck('visitors')->all())
                ->color('primary'),

            Stat::make('Page views 7 hari', number_format(TrafficStats::pageViews(7)))
                ->description('Termasuk hari ini')
                ->chart($week->pluck('views')->all())
                ->color('primary'),

            Stat::make('Total projects', number_format($projects))
                ->description("{$projectsPublished} published · " . ($projects - $projectsPublished) . ' draft'),

            Stat::make('Total posts', number_format($posts))
                ->description("{$postsPublished} published · " . ($posts - $postsPublished) . ' draft'),

            Stat::make('Total platforms', number_format(Platform::count()))
                ->description('Dipakai untuk filter karya'),

            Stat::make('Total social links', number_format($links))
                ->description("{$linksActive} aktif"),
        ];
    }
}
