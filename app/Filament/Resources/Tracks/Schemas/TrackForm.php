<?php

namespace App\Filament\Resources\Tracks\Schemas;

use Filament\Forms\Components\{SpatieMediaLibraryFileUpload, TextInput};
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TrackForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->required(),
                TextInput::make('artist'),
                TextInput::make('bpm')->numeric()->minValue(40)->maxValue(220)->required()
                    ->helperText('Dipakai untuk animasi denyut.'),

                SpatieMediaLibraryFileUpload::make('audio')->collection('audio')
                    ->acceptedFileTypes(['audio/mpeg', 'audio/mp4', 'audio/aac'])
                    ->maxSize(20480)
                    // 15 MB
                    ->helperText('MP3/AAC sekitar 128 kbps. Maksimal 12MB.')

            ]);
    }
}
