<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SiteSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('site_name')
                    ->required()
                    ->default('Meirani'),
                TextInput::make('hero_title')
                    ->default(null),
                TextInput::make('tagline')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('about_title')
                    ->default(null),
                Textarea::make('about_description')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('wa_number')
                    ->default(null),
                TextInput::make('wa_default_text')
                    ->default(null),
                Toggle::make('is_open_for_freelance')
                    ->required(),
                TextInput::make('availability_text')
                    ->default(null),
                TextInput::make('active_track_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('theme_palette')
                    ->required()
                    ->default('bloom-pink'),
                TextInput::make('font_pair')
                    ->required()
                    ->default('syne-dm'),
                TextInput::make('default_meta_title')
                    ->default(null),
                Textarea::make('default_meta_description')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
