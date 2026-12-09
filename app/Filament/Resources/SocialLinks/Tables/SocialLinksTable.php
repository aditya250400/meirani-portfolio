<?php

namespace App\Filament\Resources\SocialLinks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class SocialLinksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->heading('Social Links')
            ->columns([
                TextColumn::make('icon')->badge(),

                TextColumn::make('label')
                    ->label('Label')
                    ->searchable(),

                TextColumn::make('group')
                    ->label('Group')
                    ->badge(),

                ToggleColumn::make('is_active')
                    ->label('Active'),

                ToggleColumn::make('show_on_home')
                    ->label('Show on Home'),

                ToggleColumn::make('show_on_footer')
                    ->label('Show on Footer'),
            ])
            ->reorderable('sort_order')
            ->defaultSort('sort_order', 'asc')
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
