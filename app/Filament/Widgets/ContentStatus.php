<?php

namespace App\Filament\Widgets;

use App\Enums\ContentStatus as Status;
use App\Models\Post;
use App\Models\Project;
use Filament\Widgets\Widget;

class ContentStatus extends Widget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 1;

    protected string $view = 'filament.widgets.content-status';

    protected function getViewData(): array
    {
        $count = fn (string $model) => [
            'total' => $model::count(),
            'published' => $model::where('status', Status::Published)->count(),
            'draft' => $model::where('status', Status::Draft)->count(),
        ];

        return [
            'projects' => $count(Project::class),
            'posts' => $count(Post::class),
        ];
    }
}
