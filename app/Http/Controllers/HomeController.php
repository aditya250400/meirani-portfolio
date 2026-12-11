<?php

namespace App\Http\Controllers;

use App\Http\Resources\CatalogItemCardResource;
use App\Http\Resources\PostCardResource;
use App\Http\Resources\ProjectCardResource;
use App\Models\Brand;
use App\Models\CatalogItem;
use App\Models\Post;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        $s = SiteSetting::current()->load('media');

        $featured = Project::published()->where('is_featured', true)
            ->with(['platform', 'media'])
            ->orderBy('sort_order')->latest('published_at')
            ->limit(6)->get();

        // Kalau belum ada yang ditandai featured, pakai 3 karya terbaru
        if ($featured->isEmpty()) {
            $featured = Project::published()->with(['platform', 'media'])
                ->latest('published_at')->limit(3)->get();
        }

        $catalog = CatalogItem::visible()->featured()->with('category')
            ->orderBy('sort_order')->latest()->limit(6)->get();

        $posts = Post::published()->with('media')->latest('published_at')->limit(4)->get();

        return Inertia::render('Home', [
            'hero' => [
                'title' => $s->hero_title ?: $s->site_name,
                'tagline' => $s->tagline,
                'poster' => $s->getFirstMediaUrl('hero_poster', 'webp') ?: null,
                'video' => $s->getFirstMediaUrl('hero_video') ?: null,
            ],
            'about' => [
                'title' => $s->about_title,
                'text' => $s->about_description,
                'photo' => $s->getFirstMediaUrl('about_photo', 'webp') ?: null,
            ],
            'projects' => ProjectCardResource::collection($featured)->resolve(),
            'brands' => Brand::active()->with('media')->get()->map(fn($b) => [
                'name' => $b->name,
                'description' => $b->description,
                'url' => $b->url,
                'logo' => $b->getFirstMediaUrl('logo') ?: null,
            ])->values(),
            'links' => SocialLink::active()
                ->where('show_on_home', true)
                ->orderBy('sort_order')
                ->get()
                ->map(fn($l) => [
                    'label' => $l->label,
                    'url' => $l->url,
                    'icon' => $l->icon,
                ])
                ->values(),
            'catalog' => CatalogItemCardResource::collection($catalog)->resolve(),
            'posts' => PostCardResource::collection($posts)->resolve(),
        ]);
    }
}
