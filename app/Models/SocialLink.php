<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Builder;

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
}
