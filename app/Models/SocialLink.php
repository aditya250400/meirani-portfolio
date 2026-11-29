<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Builder;
use Illuminate\Validation\ValidationException;

class SocialLink extends Model
{
    protected $fillable = [
        'label',
        'url',
        'group',
        'sort_order',
        'is_active',
        'show_on_home',
        'show_on_footer',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'show_on_home' => 'boolean',
            'show_on_footer' => 'boolean',
        ];
    }

    public function scopeActive(Builder $q): void
    {
        $q->where('is_active', true)->orderBy('sort_order');
    }



    // Tambahkan di dalam class SocialLink

    protected static function booted(): void
    {
        static::saving(function (SocialLink $socialLink) {
            if (! $socialLink->is_active) {
                return;
            }

            $query = static::query()
                ->where('is_active', true)
                ->when(
                    $socialLink->exists,
                    fn($query) => $query->where(
                        $socialLink->getKeyName(),
                        '!=',
                        $socialLink->getKey()
                    )
                );

            if ($socialLink->show_on_home) {
                $homeCount = (clone $query)
                    ->where('show_on_home', true)
                    ->count();

                if ($homeCount >= 6) {
                    throw ValidationException::withMessages([
                        'show_on_home' => 'Find Me sudah penuh! Maksimal hanya 6 link aktif. Nonaktifkan link lainnya terlebih dahulu.',
                    ]);
                }
            }

            if ($socialLink->show_on_footer) {
                $footerCount = (clone $query)
                    ->where('show_on_footer', true)
                    ->count();

                if ($footerCount >= 3) {
                    throw ValidationException::withMessages([
                        'show_on_footer' => 'Footer sudah penuh! Maksimal hanya 3 link aktif. Nonaktifkan link lainnya terlebih dahulu.',
                    ]);
                }
            }
        });
    }
}
