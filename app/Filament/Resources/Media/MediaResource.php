<?php

namespace App\Filament\Resources\Media;

use App\Filament\Resources\Media\Pages\ListMedia;
use App\Models\Brand;
use App\Models\Post;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Track;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Number;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaResource extends Resource
{
    protected static ?string $model = Media::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-photo';

    protected static ?string $navigationLabel = 'Media Gallery';

    protected static ?string $modelLabel = 'media';

    protected static ?string $pluralModelLabel = 'Media Gallery';

    protected static ?string $slug = 'media';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with('model');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ViewColumn::make('preview')
                    ->label('Preview')
                    ->view('filament.media.columns.preview')
                    ->width('240px'),

                TextColumn::make('file_name')
                    ->label('Nama File')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(
                        fn(Media $record) =>
                        $record->mime_type
                    )
                    ->limit(35)
                    ->tooltip(
                        fn(Media $record) =>
                        $record->file_name
                    ),

                TextColumn::make('model_type')
                    ->label('Pemilik')
                    ->formatStateUsing(
                        fn($state, Media $record) =>
                        self::getMediaOwnerLabel($record)
                    )
                    ->color('gray')
                    ->size('sm'),

                TextColumn::make('collection_name')
                    ->label('Koleksi')
                    ->badge()
                    ->color('info'),

                TextColumn::make('size')
                    ->label('Ukuran')
                    ->formatStateUsing(
                        fn($state) =>
                        Number::fileSize((int) $state)
                    )
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Tanggal Upload')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([12, 24, 48, 96])
            ->filters([
                SelectFilter::make('type')
                    ->label('Jenis Media')
                    ->options([
                        'image' => 'Gambar',
                        'video' => 'Video',
                        'audio' => 'Audio',
                        'other' => 'Dokumen',
                    ])
                    ->query(function (Builder $query, array $data) {
                        $type = $data['value'] ?? null;

                        return match ($type) {
                            'image', 'video', 'audio' =>
                            $query->where(
                                'mime_type',
                                'like',
                                $type . '/%'
                            ),

                            'other' => $query->where(function ($q) {
                                $q->where('mime_type', 'not like', 'image/%')
                                    ->where('mime_type', 'not like', 'video/%')
                                    ->where('mime_type', 'not like', 'audio/%');
                            }),

                            default => $query,
                        };
                    }),

                SelectFilter::make('collection_name')
                    ->label('Koleksi')
                    ->options(
                        fn() => Media::query()
                            ->distinct()
                            ->orderBy('collection_name')
                            ->pluck('collection_name', 'collection_name')
                            ->all()
                    ),

                SelectFilter::make('model_type')
                    ->label('Digunakan Di')
                    ->options([
                        Project::class => 'Project',
                        Post::class => 'Post',
                        Track::class => 'Track',
                        Brand::class => 'Brand',
                        SiteSetting::class => 'Settings',
                    ]),
            ])
            ->recordActions([
                Action::make('preview')
                    ->label('Preview')
                    ->icon('heroicon-o-eye')
                    ->modalHeading(
                        fn(Media $record) =>
                        $record->file_name
                    )
                    ->modalContent(
                        fn(Media $record) =>
                        view('filament.media.preview', [
                            'media' => $record,
                        ])
                    )
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup')
                    ->modalWidth('4xl'),

                Action::make('open')
                    ->label('Buka File')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(
                        fn(Media $record) =>
                        $record->getUrl()
                    )
                    ->openUrlInNewTab(),

                DeleteAction::make()
                    ->modalDescription(
                        'File ini akan dihapus permanen dan tidak lagi tersedia pada konten yang menggunakannya.'
                    ),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    protected static function getMediaOwnerLabel(Media $record): string
    {
        $model = $record->model;

        $name = $model?->title
            ?? $model?->name
            ?? $model?->site_name
            ?? "#{$record->model_id}";

        return class_basename($record->model_type) . " · {$name}";
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMedia::route('/'),
        ];
    }
}
