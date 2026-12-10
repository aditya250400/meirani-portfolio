<?php

namespace App\Filament\Resources\CatalogCategories\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CatalogCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        // Slug tidak ada di form: dibuat otomatis dari nama oleh model
        return $schema->components([
            Section::make()->schema([
                TextInput::make('name')
                    ->label('Nama kategori')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                Textarea::make('description')
                    ->label('Deskripsi')
                    ->rows(3),
                TextInput::make('sort_order')
                    ->label('Urutan')
                    ->numeric()->minValue(0)->default(0)->required(),
                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
            ])->columnSpanFull(),
        ]);
    }
}
