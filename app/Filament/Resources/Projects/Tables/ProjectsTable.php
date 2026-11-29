<?php

namespace App\Filament\Resources\Projects\Tables;

use App\Enums\ContentStatus;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\{IconColumn, SpatieMediaLibraryImageColumn, TextColumn};
use Filament\Tables\Filters\{SelectFilter, TrashedFilter};
use Filament\Actions\{DeleteAction, ForceDeleteBulkAction, RestoreBulkAction};

class ProjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('thumbnail')->collection('thumbnail')->conversion('thumb'),
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('platform.name')->badge(),
                TextColumn::make('year'),
                TextColumn::make('status')->badge(),
                IconColumn::make('is_featured')->boolean(),
                TextColumn::make('published_at')->dateTime('d M Y')->sortable(),
            ])
            ->filters([
                SelectFilter::make('platform')->relationship('platform', 'name'),
                SelectFilter::make('status')->options(ContentStatus::class),
                TrashedFilter::make(),
            ])
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([
                DeleteBulkAction::make(),
                RestoreBulkAction::make(),
                ForceDeleteBulkAction::make(),
            ])])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
