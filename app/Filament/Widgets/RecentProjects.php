<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Projects\ProjectResource;
use App\Models\Project;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class RecentProjects extends TableWidget
{
    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = 1;

    public function table(Table $table): Table
    {
        return $table
            ->heading('Project terbaru')
            ->query(fn (): Builder => Project::query()->with('platform')->latest()->limit(5))
            ->columns([
                TextColumn::make('title')->label('Judul')->limit(28)->weight('medium'),
                TextColumn::make('platform.name')->label('Platform')->badge()->color('gray'),
                TextColumn::make('status')->badge(),
            ])
            ->recordUrl(fn (Project $record) => ProjectResource::getUrl('edit', ['record' => $record]))
            ->paginated(false)
            ->emptyStateHeading('Belum ada project');
    }
}
