<?php

namespace App\Http\Controllers;

use App\Models\SocialLink;
use Inertia\Inertia;
use Inertia\Response;

class ContactController extends Controller
{
    private const GROUPS = [
        'social' => 'Social',
        'shop' => 'Karya & toko',
        'support' => 'Dukungan',
    ];

    public function __invoke(): Response
    {
        $links = SocialLink::active()->get()->groupBy('group');

        $groups = collect(self::GROUPS)
            ->map(fn($label, $key) => [
                'label' => $label,
                'links' => ($links[$key] ?? collect())
                    ->map(fn($l) => [
                        'label' => $l->label,
                        'url' => $l->url,
                        'icon' => $l->icon,
                    ])
                    ->values(),
            ])
            ->filter(fn($g) => $g['links']->isNotEmpty())
            ->values();

        return Inertia::render('Contact', ['groups' => $groups]);
    }
}
