<?php

namespace App\Filament\Widgets;

use App\Models\Brand;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use Filament\Widgets\Widget;

class WebsiteInformation extends Widget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 1;

    protected string $view = 'filament.widgets.website-information';

    protected function getViewData(): array
    {
        $s = SiteSetting::current()->load('activeTrack');

        return [
            'open' => (bool) $s->is_open_for_freelance,
            'availability' => $s->availability_text,
            'track' => $s->activeTrack,
            'brands' => Brand::where('is_active', true)->count(),
            'links' => SocialLink::where('is_active', true)->count(),
        ];
    }
}
