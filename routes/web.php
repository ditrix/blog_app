<?php

use App\Http\Controllers\BlogPostController;
use App\Http\Controllers\Dashboard\BlogPostController as DashboardBlogPostController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardBlogPostController::class, 'index'])
        ->name('dashboard');
    Route::get('dashboard/posts/create', [DashboardBlogPostController::class, 'create'])
        ->name('dashboard.posts.create');
    Route::post('dashboard/posts', [DashboardBlogPostController::class, 'store'])
        ->name('dashboard.posts.store');
    Route::get('dashboard/posts/{post}/edit', [DashboardBlogPostController::class, 'edit'])
        ->name('dashboard.posts.edit');
    Route::put('dashboard/posts/{post}', [DashboardBlogPostController::class, 'update'])
        ->name('dashboard.posts.update');
    Route::delete('dashboard/posts/{post}', [DashboardBlogPostController::class, 'destroy'])
        ->name('dashboard.posts.destroy');
});

Route::get('/blog', [BlogPostController::class, 'index'])->name('blog.index');
Route::get('/blog/{post:slug}', [BlogPostController::class, 'show'])->name('blog.show');

require __DIR__.'/settings.php';
