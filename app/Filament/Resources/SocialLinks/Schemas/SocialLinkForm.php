<?php

namespace App\Filament\Resources\SocialLinks\Schemas;

use App\Models\SocialLink;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class SocialLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make([
                    'default' => 1,
                    'md' => 3,
                ])
                    ->schema([
                        TextInput::make('label')
                            ->label('Label')
                            ->required()
                            ->maxLength(255),

                        Select::make('group')
                            ->label('Group')
                            ->required()
                            ->options([
                                'social' => 'Social',
                                'shop' => 'Karya & toko',
                                'support' => 'Dukungan',
                            ]),


                        TextInput::make('url')->required()->live(onBlur: true)
                            ->afterStateUpdated(function (Set $set, Get $get, ?string $state) {
                                // Isi ikon otomatis dari URL, kecuali admin sudah memilih sendiri
                                if ($get('icon') === 'link' || blank($get('icon'))) {
                                    $set('icon', SocialLink::guessIcon($state));
                                }
                            }),
                        Select::make('icon')->options(config('social_icons'))->required()->searchable()->default('link'),
                    ])
                    ->columnSpanFull(),

                Placeholder::make('home_limit_info')
                    ->label('Batas Find Me')
                    ->content(function (?SocialLink $record) {
                        $count = SocialLink::query()
                            ->where('is_active', true)
                            ->where('show_on_home', true)
                            ->when(
                                $record?->exists,
                                fn($query) => $query->whereKeyNot($record->getKey())
                            )
                            ->count();

                        return "{$count} / 6 slot tersedia untuk link aktif lainnya.";
                    })
                    ->columnSpanFull(),

                Placeholder::make('footer_limit_info')
                    ->label('Batas Footer')
                    ->content(function (?SocialLink $record) {
                        $count = SocialLink::query()
                            ->where('is_active', true)
                            ->where('show_on_footer', true)
                            ->when(
                                $record?->exists,
                                fn($query) => $query->whereKeyNot($record->getKey())
                            )
                            ->count();

                        return "{$count} / 6 slot tersedia untuk link aktif lainnya.";
                    })
                    ->columnSpanFull(),

                Grid::make([
                    'default' => 1,
                    'md' => 3,
                ])
                    ->schema([
                        Toggle::make('is_active')
                            ->label('Apakah Aktif?')
                            ->default(true),

                        Toggle::make('show_on_home')
                            ->label('Tampil di "Find Me"')
                            ->default(true)
                            ->helperText('Maksimal 6 link aktif.'),

                        Toggle::make('show_on_footer')
                            ->label('Tampil di "Footer"')
                            ->default(true)
                            ->helperText('Maksimal 6 link aktif.'),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
