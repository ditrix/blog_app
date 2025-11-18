<?php

use App\Http\Controllers\BlogPostController;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use function Pest\Laravel\actingAs;

it('lets admins create posts through the dashboard', function () {
    Storage::fake('public');

    $user = User::factory()->create();

    $response = actingAs($user)->post(route('dashboard.posts.store'), [
        'title' => 'Новая статья',
        'excerpt' => 'Краткое описание',
        'body' => '<p>Контент статьи</p>',
        'image' => UploadedFile::fake()->image('cover.jpg'),
        'is_published' => '1',
    ]);

    $response->assertRedirect(route('dashboard'));

    $post = BlogPost::query()->first();

    expect($post)
        ->title->toBe('Новая статья')
        ->is_published->toBeTrue()
        ->published_at->not->toBeNull();

    Storage::disk('public')->assertExists($post->image_path);
});

it('shows only published posts on the public blog', function () {
    BlogPost::factory()->count(2)->create(['is_published' => false]);
    BlogPost::factory()->count(3)->create(['is_published' => true]);

    $controller = app(BlogPostController::class);

    $request = Request::create('/blog', 'GET', [], [], [], ['HTTP_X_INERTIA' => 'true']);
    $indexResponse = $controller->index($request)->toResponse($request);
    $posts = json_decode($indexResponse->getContent(), true)['props']['posts']['data'];

    expect($posts)->toHaveCount(3);
    foreach ($posts as $post) {
        expect($post['is_published'])->toBeTrue();
    }

    $post = BlogPost::published()->first();
    $showRequest = Request::create("/blog/{$post->slug}", 'GET', [], [], [], ['HTTP_X_INERTIA' => 'true']);
    $showResponse = $controller->show($post->slug)->toResponse($showRequest);
    $showProps = json_decode($showResponse->getContent(), true)['props'];

    expect($showProps['post']['slug'])->toBe($post->slug);
});

