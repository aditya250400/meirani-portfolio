<?php

namespace App\Models\Concerns;

use App\Enums\ContentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait IsPublishable
{
    public static function bootIsPublishable(): void
    {
        // Saat status diubah ke published, isi tanggal terbit otomatis
        static::saving(function (Model $model) {
            if ($model->status === ContentStatus::Published && ! $model->published_at) {
                $model->published_at = now();
            }
        });
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('status', ContentStatus::Published)
            ->where('published_at', '<=', now());
    }
}
