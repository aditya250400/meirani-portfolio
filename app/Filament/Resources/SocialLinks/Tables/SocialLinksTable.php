<?php

namespace App\Filament\Resources\SocialLinks\Tables;

use App\Models\SocialLink;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SocialLinksTable
{
    /**
     * Update toggle with maximum active limits.
     */
    protected static function updateLimitedToggle(
        SocialLink $record,
        string $column,
        bool $state,
        int $limit,
        string $label,
    ): void {
        DB::transaction(function () use (
            $record,
            $column,
            $state,
            $limit,
            $label
        ) {
            // Lock rows to prevent concurrent updates.
            SocialLink::query()
                ->orderBy('id')
                ->lockForUpdate()
                ->get(['id']);

            $current = SocialLink::query()
                ->lockForUpdate()
                ->findOrFail($record->getKey());

            // No additional quota is needed when switching OFF.
            if (! $state) {
                $current->update([
                    $column => false,
                ]);

                return;
            }

            // Inactive links do not consume quota.
            if (! $current->is_active) {
                $current->update([
                    $column => true,
                ]);

                return;
            }

            // Count other active links already enabled.
            $count = SocialLink::query()
                ->where('is_active', true)
                ->where($column, true)
                ->whereKeyNot($current->getKey())
                ->count();

            if ($count >= $limit) {
                Notification::make()
                    ->danger()
                    ->title("Batas {$label} tercapai!")
                    ->body(
                        "Maksimal {$limit} link aktif. Nonaktifkan link lainnya terlebih dahulu."
                    )
                    ->persistent()
                    ->send();

                throw ValidationException::withMessages([
                    $column => "Maksimal {$limit} link aktif untuk {$label}.",
                ]);
            }

            // Save only after validation passes.
            $current->update([
                $column => true,
            ]);
        });
    }

    public static function configure(Table $table): Table
    {
        return $table
            ->heading('Social Links')
            ->description('
        Batas tampilan: Find Me maksimal 6 link aktif,
        Footer maksimal 6 link aktif. Link nonaktif tidak dihitung
        dalam batas kuota.
    ')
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
                    ->label('Show on Home')
                    ->updateStateUsing(
                        fn(SocialLink $record, $state) =>
                        self::updateLimitedToggle(
                            $record,
                            'show_on_home',
                            (bool) $state,
                            6,
                            'Find Me',
                        )
                    ),

                ToggleColumn::make('show_on_footer')
                    ->label('Show on Footer')
                    ->updateStateUsing(
                        fn(SocialLink $record, $state) =>
                        self::updateLimitedToggle(
                            $record,
                            'show_on_footer',
                            (bool) $state,
                            6,
                            'Footer',
                        )
                    ),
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
