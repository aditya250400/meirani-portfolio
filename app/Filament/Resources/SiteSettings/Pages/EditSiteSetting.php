<?php

namespace App\Filament\Resources\SiteSettings\Pages;

use App\Filament\Resources\SiteSettings\SiteSettingResource;
use App\Models\Track;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\{
    RichEditor,
    Select,
    SpatieMediaLibraryFileUpload,
    Textarea,
    TextInput,
    Toggle
};
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View;
use Filament\Schemas\Components\Utilities\Get;

class EditSiteSetting extends EditRecord
{
    protected static string $resource = SiteSettingResource::class;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identity & Hero')
                    ->schema([
                        TextInput::make('site_name')->required(),


                        TextInput::make('hero_title'),
                        TextInput::make('tagline')->columnSpanFull(),

                        SpatieMediaLibraryFileUpload::make('hero_poster')
                            ->collection('hero_poster')
                            ->image()
                            ->imageEditor(),

                        SpatieMediaLibraryFileUpload::make('hero_video')
                            ->collection('hero_video')
                            ->acceptedFileTypes(['video/mp4', 'video/webm'])
                            ->maxSize(15360)
                            ->helperText('Pendek, tanpa suara, maksimal 15 MB.'),
                        SpatieMediaLibraryFileUpload::make('favicon')
                            ->label('Website Favicon')
                            ->collection('favicon')
                            ->image()
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                '1:1',
                            ])
                            ->maxSize(2048)
                            ->helperText('Upload favicon berbentuk persegi. Rekomendasi 512×512 px. Format PNG, WEBP, atau ICO yang didukung browser.')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('About')
                    ->schema([
                        TextInput::make('about_title'),

                        Textarea::make('about_description')
                            ->rows(5),

                        SpatieMediaLibraryFileUpload::make('about_photo')
                            ->collection('about_photo')
                            ->image()
                            ->imageEditor(),
                    ]),

                Section::make('Contact')
                    ->schema([
                        TextInput::make('wa_number')
                            ->helperText('Format 628xxxx, tanpa + dan spasi.')
                            ->regex('/^[0-9]{8,15}$/')
                            ->columnSpanFull(),

                        TextInput::make('wa_default_text')->columnSpanFull(),
                        Toggle::make('is_open_for_freelance'),
                        TextInput::make('availability_text'),
                    ])
                    ->columnSpanFull(),


                Section::make('Music & Theme')
                    ->schema([
                        Select::make('active_track_id')
                            ->label('Lagu aktif')
                            ->options(fn() => Track::pluck('title', 'id'))
                            ->searchable()
                            ->placeholder('Tanpa musik')
                            ->columnSpanFull(),

                        Select::make('theme_palette')
                            ->label('Theme Palette')
                            ->required()
                            ->live()
                            ->allowHtml()
                            ->options(fn() => collect(config('theme.palettes'))
                                ->sortBy('label', SORT_NATURAL | SORT_FLAG_CASE)
                                ->map(function ($p) {
                                    $dots = collect([
                                        'petal',
                                        'rose',
                                        'orchid',
                                        'lilac',
                                        'ink',
                                    ])
                                        ->map(fn($k) => sprintf(
                                            '<span style="display:inline-block;width:14px;height:14px;border-radius:50%%;background:%s"></span>',
                                            e($p['colors'][$k])
                                        ))
                                        ->implode('');

                                    return "
                        <span style='display:inline-flex;gap:4px;align-items:center'>
                            {$dots}
                            <span style='margin-left:6px'>" . e($p['label']) . "</span>
                        </span>
                    ";
                                })
                                ->all())
                            ->columnSpanFull(),

                        Select::make('font_pair')
                            ->label('Font Pair')
                            ->required()
                            ->live()
                            ->options(fn() => collect(config('theme.fonts'))
                                ->sortBy('label', SORT_NATURAL | SORT_FLAG_CASE)
                                ->map(fn($f) => $f['label'])
                                ->all())
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),



                View::make('filament.components.theme-preview')
                    ->viewData(fn(Get $get) => [
                        'paletteKey' => $get('theme_palette'),
                        'fontKey' => $get('font_pair'),
                    ])
                    ->columnSpanFull(),

                Section::make('SEO Default')
                    ->schema([
                        TextInput::make('default_meta_title')
                            ->maxLength(60),

                        Textarea::make('default_meta_description')
                            ->maxLength(160)
                            ->rows(2),

                        SpatieMediaLibraryFileUpload::make('og_image')
                            ->collection('og_image')
                            ->image()
                            ->helperText('Rekomendasi 1200×630 px.'),
                    ])->columnSpanFull(),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            // DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
