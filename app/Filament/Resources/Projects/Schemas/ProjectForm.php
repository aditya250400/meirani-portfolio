<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Enums\ContentStatus;
use Filament\Schemas\Schema;
use App\Models\Project;
use Filament\Forms\Components\{DateTimePicker, RichEditor, Select, SpatieMediaLibraryFileUpload, TagsInput, Textarea, TextInput, Toggle};
use Filament\Schemas\Components\{Grid, Section};
use Illuminate\Support\Str;
use Filament\Schemas\Components\Utilities\Set;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Konten')->schema([
                    TextInput::make('title')->required()->unique(ignoreRecord: true)->live(onBlur: true)
                        ->unique(),
                    Select::make('platform_id')->relationship('platform', 'name')->required()->preload(),
                    TextInput::make('year')->maxLength(4),
                    TextInput::make('role'),
                    Textarea::make('summary')->rows(2)->maxLength(200),
                    TagsInput::make('tools'),
                    RichEditor::make('description')->columnSpanFull(),
                ])->columns(2)->columnSpanFull(),

                Section::make('Media & Link')->schema([
                    SpatieMediaLibraryFileUpload::make('thumbnail')->collection('thumbnail')->image()->acceptedFileTypes([
                        'image/webp',
                        'image/png',
                        'image/jpeg',
                    ])->imageEditor(),
                    SpatieMediaLibraryFileUpload::make('gallery')->collection('gallery')->multiple()->reorderable()->image(),
                    TextInput::make('youtube_url')->url()
                        ->rule('regex:~(youtu\.be/|youtube\.com/(watch\?v=|embed/|shorts/))[\w-]{11}~')
                        ->validationMessages(['regex' => 'Link YouTube tidak valid.']),
                    TextInput::make('try_url')->url()->label('Link "Try the effect"'),
                ])->columns(2)->columnSpanFull(),

                Section::make('Publikasi')->schema([
                    Select::make('status')->options(ContentStatus::class)->default('draft')->required(),
                    DateTimePicker::make('published_at')->helperText('Kosong = otomatis saat dipublish. Isi tanggal depan untuk jadwal terbit.'),
                    Toggle::make('is_featured')->label('Tampil di Home'),
                ]),

                Section::make('SEO')->schema([
                    TextInput::make('seo_title')->maxLength(60),
                    Textarea::make('seo_description')->maxLength(160)->rows(2),
                ]),
            ]);
    }
}
