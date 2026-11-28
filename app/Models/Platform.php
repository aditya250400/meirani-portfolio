<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Platform extends Model
{
    protected $fillable = ['name', 'slug', 'sort_order'];


    protected static function booted(): void
    {
        static::saving(function (Platform $platform) {
            if ($platform->isDirty('name') || empty($platform->slug)) {
                $platform->slug = Str::slug($platform->name);
            }
        });
    }


    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}
