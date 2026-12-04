<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectCardResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->title,
            'platform' => $this->platform?->name,
            'year' => $this->year,
            'thumbnail' => $this->getFirstMediaUrl('thumbnail', 'thumb') ?: null,
            'url' => route('projects.show', $this->slug),
        ];
    }
}
