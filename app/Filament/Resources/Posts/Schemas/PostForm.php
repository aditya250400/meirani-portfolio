<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Enums\ContentStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Forms\Components\RichEditor\RichContentCustomBlocks\Block;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Artikel')->schema([
                    TextInput::make('title')->required()->unique(ignoreRecord: true)->live(onBlur: true),
                    Textarea::make('excerpt')->rows(2)->maxLength(300),
                    SpatieMediaLibraryFileUpload::make('cover')->collection('cover')->image()->imageEditor(),
                    RichEditor::make('body')
                        ->required()
                        ->fileAttachmentsDisk('public')
                        ->fileAttachmentsDirectory('posts/content')
                        ->fileAttachmentsVisibility('public')
                        ->columnSpanFull(),
                ])->columnSpanFull(),
                Section::make('Publikasi')->schema([
                    Select::make('status')->options(ContentStatus::class)->default('draft')->required(),
                    DateTimePicker::make('published_at'),
                ]),
                Section::make('SEO')->schema([
                    TextInput::make('seo_title')->maxLength(60),
                    Textarea::make('seo_description')->maxLength(160)->rows(2),
                ]),
            ]);
    }
}
