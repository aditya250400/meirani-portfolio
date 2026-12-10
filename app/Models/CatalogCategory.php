<?php

namespace App\Models;

use App\Models\Concerns\GeneratesSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CatalogCategory extends Model
{
    use GeneratesSlug;

    protected $fillable = ['name', 'description', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function slugSource(): string
    {
        return 'name';
    }

    protected static function booted(): void
    {
        // Pengaman terakhir (selain validasi di Filament): kategori yang masih punya item tidak boleh dihapus
        static::deleting(function (self $category) {
            if ($category->items()->exists()) {
                return false;
            }
        });
    }

    public function items(): HasMany
    {
        return $this->hasMany(CatalogItem::class, 'category_id');
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }
}
