<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Posts\PostResource;
use App\Models\Post;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class RecentPosts extends TableWidget
{
    protected static ?int $sort = 6;

    protected int|string|array $columnSpan = 1;

    public function table(Table $table): Table
    {
        return $table
            ->heading('Post terbaru')
            ->query(fn (): Builder => Post::query()->latest()->limit(5))
            ->columns([
                TextColumn::make('title')->label('Judul')->limit(34)->weight('medium'),
                TextColumn::make('status')->badge(),
            ])
            ->recordUrl(fn (Post $record) => PostResource::getUrl('edit', ['record' => $record]))
            ->paginated(false)
            ->emptyStateHeading('Belum ada post');
    }
}
