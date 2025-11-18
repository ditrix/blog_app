<?php

namespace App\Http\Controllers;

use App\Http\Resources\BlogPostResource;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BlogPostController extends Controller
{
    public function index(Request $request): Response
    {
        $posts = BlogPost::published()
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->paginate(5);

        return Inertia::render('Blog/Index', [
            'posts' => $posts->through(
                fn (BlogPost $post) => (new BlogPostResource($post))->resolve($request),
            ),
        ]);
    }

    public function show(string $slug): Response
    {
        $post = BlogPost::published()->where('slug', $slug)->firstOrFail();

        $previous = BlogPost::published()
            ->where('created_at', '<', $post->created_at)
            ->latest('created_at')
            ->first();

        $next = BlogPost::published()
            ->where('created_at', '>', $post->created_at)
            ->oldest('created_at')
            ->first();

        return Inertia::render('Blog/Show', [
            'post' => (new BlogPostResource($post))->resolve(request()),
            'previous' => $previous
                ? [
                    'title' => $previous->title,
                    'slug' => $previous->slug,
                    'url' => route('blog.show', $previous->slug),
                ]
                : null,
            'next' => $next
                ? [
                    'title' => $next->title,
                    'slug' => $next->slug,
                    'url' => route('blog.show', $next->slug),
                ]
                : null,
            'index_url' => route('blog.index'),
        ]);
    }
}

