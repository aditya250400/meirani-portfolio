<?php

namespace App\Filament\Resources\SocialLinks\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SocialLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('label')
                    ->required(),
                Textarea::make('url')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('group')
                    ->required()
                    ->default('social'),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->required(),
                Toggle::make('show_on_home')
                    ->required(),
                Toggle::make('show_on_footer')
                    ->required(),
            ]);
    }
}
