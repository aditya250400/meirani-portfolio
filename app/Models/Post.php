<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Models\Concerns\IsPublishable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Post extends Model implements HasMedia
{
    use InteractsWithMedia, IsPublishable, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'body',
        'status',
        'published_at',
        'seo_title',
        'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'status' => ContentStatus::class,
            'published_at' => 'datetime',
        ];
    }

    protected function readingMinutes(): Attribute
    {
        return Attribute::get(fn() => max(1, (int) ceil(str_word_count(strip_tags((string) $this->body)) / 200)));
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')->format('webp')->width(800)->nonQueued();
        // $this->addMediaConversion('large')->format('webp')->width(1600)->nonQueued();
    }

    protected static function booted(): void
    {
        static::saving(function (Post $post) {
            if ($post->isDirty('title') || empty($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
        });
    }
}
