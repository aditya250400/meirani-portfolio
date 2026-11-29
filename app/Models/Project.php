<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Enums\ContentStatus;
use App\Models\Concerns\IsPublishable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\InteractsWithMedia;

class Project extends Model implements HasMedia
{
    use InteractsWithMedia, IsPublishable, SoftDeletes;

    protected $fillable = [
        'platform_id',
        'title',
        'slug',
        'year',
        'role',
        'summary',
        'description',
        'tools',
        'youtube_url',
        'try_url',
        'is_featured',
        'sort_order',
        'status',
        'published_at',
        'seo_title',
        'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'tools' => 'array',
            'is_featured' => 'boolean',
            'status' => ContentStatus::class,
            'published_at' => 'datetime',
        ];
    }

    public function platform()
    {
        return $this->belongsTo(Platform::class);
    }

    // ID video YouTube dari berbagai format link
    protected function youtubeId(): Attribute
    {
        return Attribute::get(function () {
            preg_match('~(?:youtu\.be/|v=|embed/|shorts/)([\w-]{11})~', (string) $this->youtube_url, $m);
            return $m[1] ?? null;
        });
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('thumbnail')->singleFile();
        $this->addMediaCollection('gallery');
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')->format('webp')->width(600)->nonQueued();
        $this->addMediaConversion('large')->format('webp')->width(1600)
            ->performOnCollections('gallery')->nonQueued();
    }

    protected static function booted(): void
    {
        static::saving(function (Project $project) {
            if ($project->isDirty('title') || empty($project->slug)) {
                $project->slug = Str::slug($project->title);
            }
        });
    }
}
