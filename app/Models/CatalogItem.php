<?php

namespace App\Models;

use App\Enums\CatalogActionType;
use App\Enums\CatalogPriceType;
use App\Models\Concerns\GeneratesSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class CatalogItem extends Model implements HasMedia
{
    use GeneratesSlug, InteractsWithMedia;

    protected $fillable = [
        'category_id',
        'title',
        'excerpt',
        'content',
        'price',
        'price_type',
        'action_type',
        'action_url',
        'whatsapp_message',
        'is_featured',
        'is_active',
        'sort_order',
        'seo_title',
        'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'price_type' => CatalogPriceType::class,
            'action_type' => CatalogActionType::class,
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function slugSource(): string
    {
        return 'title';
    }

    protected static function booted(): void
    {
        static::saving(function (self $item) {
            // Harga hanya berlaku untuk fixed dan starting_from
            if ($item->price_type && ! $item->price_type->hasPrice()) {
                $item->price = null;
            }
        });
        // File gambar dihapus otomatis oleh Media Library saat item dihapus atau gambar diganti
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')->format('webp')->width(600)->nonQueued();
        $this->addMediaConversion('large')->format('webp')->width(1600)->nonQueued();
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(CatalogCategory::class, 'category_id');
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): void
    {
        $query->where('is_featured', true);
    }

    /** Item aktif DAN kategorinya juga aktif: syarat tampil di publik. */
    public function scopeVisible(Builder $query): void
    {
        $query->where('is_active', true)
            ->whereHas('category', fn($q) => $q->where('is_active', true));
    }

    protected function priceLabel(): Attribute
    {
        return Attribute::get(function () {
            $rupiah = null;
            if ($this->price !== null) {
                $p = (float) $this->price;
                $rupiah = 'Rp ' . number_format($p, floor($p) == $p ? 0 : 2, ',', '.');
            }

            return match ($this->price_type) {
                CatalogPriceType::Fixed => $rupiah ?? 'Hubungi untuk harga',
                CatalogPriceType::StartingFrom => $rupiah ? "Mulai dari {$rupiah}" : 'Hubungi untuk harga',
                CatalogPriceType::Custom => 'Custom Pricing',
                CatalogPriceType::Free => 'Free',
                default => '',
            };
        });
    }

    /**
     * Tombol CTA. Null kalau tidak bisa dibuat (nomor WA kosong atau URL tidak valid).
     *
     * @return array{type:string,label:string,url:string}|null
     */
    public function cta(SiteSetting $settings): ?array
    {
        if ($this->action_type === CatalogActionType::External) {
            $url = trim((string) $this->action_url);

            return preg_match('~^https?://~i', $url)
                ? [
                    'type' => 'external',
                    'label' => 'Kunjungi tautan',
                    'url' => $url,
                    'icon' => SocialLink::guessIcon($url),   // instagram, tiktok, dst. atau 'link'
                ]
                : null;
        }


        $number = preg_replace('/\D/', '', (string) $settings->wa_number);
        if ($number === '') {
            return null;
        }

        $message = trim((string) $this->whatsapp_message) !== ''
            ? $this->whatsapp_message
            : $settings->wa_default_text;
        return [
            'type' => 'whatsapp',
            'label' => 'Pesan lewat WhatsApp',
            'url' => 'https://wa.me/' . $number . (filled($message) ? '?text=' . rawurlencode($message) : ''),
            'icon' => 'whatsapp',
        ];
    }
}
