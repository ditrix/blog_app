<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBlogPostRequest;
use App\Http\Requests\UpdateBlogPostRequest;
use App\Http\Resources\BlogPostResource;
use App\Models\BlogPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class BlogPostController extends Controller
{
    public function index(): Response
    {
        $posts = BlogPost::orderByDesc('created_at')->paginate(10);

        return Inertia::render('Dashboard', [
            'posts' => $posts->through(
                fn (BlogPost $post) => (new BlogPostResource($post))->resolve(request()),
            ),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Dashboard/Blog/Create');
    }

    public function store(StoreBlogPostRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->buildSlug($data['title']);
        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $data['is_published'] ? now() : null;
        $data['image_path'] = $request->file('image')->store('blog', 'public');

        BlogPost::create($data);

        return redirect()->route('dashboard');
    }

    public function edit(BlogPost $post): Response
    {
        return Inertia::render('Dashboard/Blog/Edit', [
            'post' => (new BlogPostResource($post))->resolve(request()),
        ]);
    }

    public function update(UpdateBlogPostRequest $request, BlogPost $post): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->buildSlug($data['title'], $post);
        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $data['is_published']
            ? ($post->published_at ?? now())
            : null;

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($post->image_path);
            $data['image_path'] = $request->file('image')->store('blog', 'public');
        }

        $post->update($data);

        return redirect()->route('dashboard');
    }

    public function destroy(BlogPost $post): RedirectResponse
    {
        Storage::disk('public')->delete($post->image_path);
        $post->delete();

        return redirect()->route('dashboard');
    }

    private function buildSlug(string $title, ?BlogPost $post = null): string
    {
        $base = Str::slug($title);
        $base = $base === '' ? 'post' : $base;
        $slug = $base;
        $count = 1;

        while (
            BlogPost::query()
                ->where('slug', $slug)
                ->when($post, fn ($query) => $query->where('id', '!=', $post->id))
                ->exists()
        ) {
            $slug = "{$base}-{$count}";
            $count++;
        }

        return $slug;
    }
}

