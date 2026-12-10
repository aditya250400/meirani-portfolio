<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Slug dibuat otomatis dari kolom sumber (title/name) dan dijamin unik.
 * Slug ikut berubah kalau kolom sumbernya diubah.
 */
trait GeneratesSlug
{
    abstract public function slugSource(): string;

    protected static function bootGeneratesSlug(): void
    {
        static::saving(function (Model $model) {
            $source = $model->slugSource();

            if (blank($model->slug) || $model->isDirty($source)) {
                $model->slug = static::makeUniqueSlug((string) $model->{$source}, $model->getKey());
            }
        });
    }

    protected static function makeUniqueSlug(string $text, mixed $ignoreId = null): string
    {
        $base = Str::slug($text) ?: 'item';
        $slug = $base;
        $i = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
