<?php

namespace App\Filament\Resources\CatalogItems\Schemas;

use App\Enums\CatalogActionType;
use App\Enums\CatalogPriceType;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class CatalogItemForm
{
    public static function configure(Schema $schema): Schema
    {
        $priceApplies = fn(Get $get): bool => CatalogPriceType::fromState($get('price_type'))?->hasPrice() ?? false;
        $isExternal = fn(Get $get): bool => CatalogActionType::fromState($get('action_type')) === CatalogActionType::External;
        $isWhatsApp = fn(Get $get): bool => CatalogActionType::fromState($get('action_type')) === CatalogActionType::WhatsApp;

        return $schema->components([
            Section::make('Informasi utama')->schema([
                TextInput::make('title')
                    ->label('Judul')
                    ->required()->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->columnSpanFull(),
                Select::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name', fn($query) => $query->orderBy('sort_order')->orderBy('name'))
                    ->required()->searchable()->preload()
                    ->createOptionForm([
                        TextInput::make('name')->label('Nama kategori')->required()->maxLength(255)
                            ->unique('catalog_categories', 'name'),
                    ]),
                Textarea::make('excerpt')
                    ->label('Deskripsi singkat')
                    ->rows(3)->maxLength(300)
                    ->helperText('Maksimal 300 karakter. Tampil di kartu katalog.')
                    ->columnSpanFull(),
                RichEditor::make('content')
                    ->label('Konten detail')
                    ->toolbarButtons(['bold', 'italic', 'underline', 'strike', 'link', 'h2', 'h3', 'blockquote', 'bulletList', 'orderedList', 'undo', 'redo'])
                    ->columnSpanFull(),
                SpatieMediaLibraryFileUpload::make('image')
                    ->label('Gambar utama')
                    ->collection('image')
                    ->image()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->imageEditor()
                    ->maxSize(4096)
                    ->helperText('JPG, PNG, atau WebP, maksimal 4 MB. Rasio 4:3 paling pas. Dikonversi otomatis ke WebP.')
                    ->columnSpanFull(),
            ])->columns(1),

            Section::make('Harga')->schema([
                Select::make('price_type')
                    ->label('Jenis harga')
                    ->options(CatalogPriceType::class)
                    ->default(CatalogPriceType::Fixed->value)
                    ->required()->live(),
                TextInput::make('price')
                    ->label('Harga')
                    ->numeric()->prefix('Rp')->minValue(0)->maxValue(9999999999)
                    ->visible($priceApplies)
                    ->required($priceApplies),
            ])->columns(1),

            Section::make('Tombol pemesanan (CTA)')->schema([
                Select::make('action_type')
                    ->label('Jenis CTA')
                    ->options(CatalogActionType::class)
                    ->default(CatalogActionType::WhatsApp->value)
                    ->required()->live(),
                TextInput::make('action_url')
                    ->label('URL tujuan')
                    ->rule('url:http,https')
                    ->maxLength(2000)
                    ->required($isExternal)
                    ->placeholder('https://...')
                    ->helperText(fn(Get $get) => $isExternal($get)
                        ? 'Wajib diisi. Hanya http:// atau https://.'
                        : 'Tidak dipakai untuk WhatsApp (nomor diambil dari Settings).'),
                Textarea::make('whatsapp_message')
                    ->label('Pesan WhatsApp')
                    ->rows(3)
                    ->visible($isWhatsApp)
                    ->helperText('Kosong = memakai teks default di Settings.')
                    ->columnSpanFull(),
            ])->columns(2),

            Section::make('Tampilan')->schema([
                Toggle::make('is_featured')->label('Tampilkan di Home (featured)'),
                Toggle::make('is_active')->label('Aktif')->default(true),
                TextInput::make('sort_order')->label('Urutan')->numeric()->minValue(0)->default(0)->required(),
            ])->columns(3),

            Section::make('SEO')->collapsed()->schema([
                TextInput::make('seo_title')->label('SEO title')->maxLength(60),
                Textarea::make('seo_description')->label('SEO description')->rows(2)->maxLength(160),
            ]),
        ]);
    }
}
