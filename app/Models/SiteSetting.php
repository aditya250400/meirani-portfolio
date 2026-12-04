<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class SiteSetting extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'site_name',
        'hero_title',
        'tagline',
        'about_title',
        'about_description',
        'wa_number',
        'wa_default_text',
        'is_open_for_freelance',
        'availability_text',
        'active_track_id',
        'theme_palette',
        'font_pair',
        'default_meta_title',
        'default_meta_description',
    ];

    protected function casts(): array
    {
        return ['is_open_for_freelance' => 'boolean'];
    }

    public static function current(): static
    {
        return static::firstOrCreate(['id' => 1]);
    }

    public function activeTrack()
    {
        return $this->belongsTo(Track::class, 'active_track_id');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('hero_poster')->singleFile()->useDisk('public');
        $this->addMediaCollection('hero_video')->singleFile()->useDisk('public');
        $this->addMediaCollection('about_photo')->singleFile()->useDisk('public');
        $this->addMediaCollection('og_image')->singleFile()->useDisk('public');
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('webp')->format('webp')->width(1600)
            ->performOnCollections('hero_poster', 'about_photo', 'og_image')
            ->nonQueued();
    }

    protected function whatsappUrl(): Attribute
    {
        return Attribute::get(fn() => $this->wa_number
            ? 'https://wa.me/' . preg_replace('/\D/', '', $this->wa_number) . '?text=' . rawurlencode((string) $this->wa_default_text)
            : null);
    }
}
