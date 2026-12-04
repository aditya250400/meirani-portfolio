<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProjectCardResource;
use App\Http\Resources\ProjectDetailResource;
use App\Models\Platform;
use App\Models\Project;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function index(Request $request): Response
    {
        $active = $request->string('platform')->toString();

        // Chip filter: hanya platform yang punya karya terbit
        $platforms = Platform::whereHas('projects', fn($q) => $q->published())
            ->orderBy('sort_order')->get(['name', 'slug']);

        $projects = Project::published()->with(['platform', 'media'])
            ->when($active, fn($q) => $q->whereHas('platform', fn($p) => $p->where('slug', $active)))
            ->orderBy('sort_order')->latest('published_at')
            ->paginate(12)->withQueryString();

        return Inertia::render('Projects/Index', [
            'projects' => ProjectCardResource::collection($projects),
            'platforms' => $platforms,
            'active' => $active ?: null,
        ]);
    }

    public function show(string $slug): Response
    {
        $project = Project::published()->with(['platform', 'media'])
            ->where('slug', $slug)->firstOrFail();

        // Urutan sama dengan halaman daftar, untuk navigasi sebelumnya/berikutnya
        $all = Project::published()->orderBy('sort_order')->latest('published_at')
            ->get(['id', 'slug', 'title']);
        $i = $all->search(fn($p) => $p->id === $project->id);

        $nav = fn($p) => $p ? ['title' => $p->title, 'url' => route('projects.show', $p->slug)] : null;

        return Inertia::render('Projects/Show', [
            'project' => (new ProjectDetailResource($project))->resolve(),
            'prev' => $nav($i > 0 ? $all[$i - 1] : null),
            'next' => $nav($all[$i + 1] ?? null),
        ]);
    }
}
