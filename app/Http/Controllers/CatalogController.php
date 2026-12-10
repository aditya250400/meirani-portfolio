<?php

namespace App\Http\Controllers;

use App\Http\Resources\CatalogItemCardResource;
use App\Http\Resources\CatalogItemResource;
use App\Models\CatalogCategory;
use App\Models\CatalogItem;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CatalogController extends Controller
{
    public function index(Request $request): Response
    {
        $active = $request->string('category')->toString();

        // Chip filter: kategori aktif yang punya minimal satu item tampil
        $categories = CatalogCategory::active()
            ->withCount(['items as items_count' => fn ($q) => $q->active()])
            ->orderBy('sort_order')->orderBy('name')
            ->get()
            ->filter(fn ($c) => $c->items_count > 0)
            ->map(fn ($c) => ['name' => $c->name, 'slug' => $c->slug, 'count' => $c->items_count])
            ->values();

        $items = CatalogItem::visible()->with(['category', 'media'])
            ->when($active, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $active)))
            ->orderBy('sort_order')->latest()
            ->paginate(9)->withQueryString();

        return Inertia::render('Catalog/Index', [
            'items' => CatalogItemCardResource::collection($items),
            'categories' => $categories,
            'active' => $active ?: null,
        ]);
    }

    public function show(string $slug): Response
    {
        $item = CatalogItem::visible()->with(['category', 'media'])->where('slug', $slug)->firstOrFail();

        $related = CatalogItem::visible()->with(['category', 'media'])
            ->where('category_id', $item->category_id)
            ->whereKeyNot($item->id)
            ->orderBy('sort_order')->latest()
            ->limit(3)->get();

        return Inertia::render('Catalog/Show', [
            'item' => (new CatalogItemResource($item))->resolve(),
            'cta' => $item->cta(SiteSetting::current()),
            'related' => CatalogItemCardResource::collection($related)->resolve(),
        ]);
    }
}
