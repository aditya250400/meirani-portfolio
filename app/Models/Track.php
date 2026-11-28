<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

use Illuminate\Database\Eloquent\Model;

class Track extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = ['title', 'artist', 'bpm', 'source_url', 'license_note'];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('audio')->singleFile();
    }
}
