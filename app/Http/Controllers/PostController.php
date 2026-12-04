<?php

namespace App\Http\Controllers;

use App\Http\Resources\PostCardResource;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    public function index(): Response
    {
        $posts = Post::published()->with('media')->latest('published_at')->paginate(10);

        return Inertia::render('Blog/Index', [
            'posts' => PostCardResource::collection($posts),
        ]);
    }

    public function show(string $slug): Response
    {
        $post = Post::published()->with('media')->where('slug', $slug)->firstOrFail();

        return Inertia::render('Blog/Show', [
            'post' => (new PostResource($post))->resolve(),
        ]);
    }
}
