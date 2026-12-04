<?php

namespace App\Http\Middleware;

use App\Models\SiteSetting;
use App\Models\SocialLink;
use Illuminate\Http\Request;
use Inertia\Middleware;
use Tighten\Ziggy\Ziggy;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */


    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {

        $s = SiteSetting::current()->load(['media', 'activeTrack.media']);
        $track = $s->activeTrack;


        return [
            ...parent::share($request),
            'site' => [
                'name' => $s->site_name,
                'tagline' => $s->tagline,
                'open' => (bool) $s->is_open_for_freelance,
                'availability' => $s->availability_text ?: 'Open for freelance',
                'whatsapp' => $s->whatsapp_url,
                'seo' => [
                    'title' => $s->default_meta_title,
                    'description' => $s->default_meta_description,
                    'image' => $s->getFirstMediaUrl('og_image', 'webp') ?: null,
                ],
                'track' => $track ? [
                    'title' => $track->title,
                    'bpm' => $track->bpm,
                    'url' => $track->getFirstMediaUrl('audio') ?: null,
                ] : null,
                'favicon' => $s->getFirstMediaUrl('favicon', 'webp')
                    ?: asset('favicon.webp'),
            ],

            'footerLinks' => fn() => SocialLink::active()->where('show_on_footer', true)
                ->get()->map(fn($l) => ['label' => $l->label, 'url' => $l->url, 'icon' => $l->icon])->values(),
            'ziggy' => fn() => [
                ...(new Ziggy)->toArray(),
                'location' => $request->url(),
            ],
        ];
    }
}
