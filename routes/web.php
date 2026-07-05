<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CrawlerController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Response;

// Public Blog Routes
Route::get('/', [BlogController::class, 'index'])->name('blog.home');
Route::get('/posts/{slug}', [BlogController::class, 'post'])->name('blog.post');
Route::post('/posts/{slug}/comment', [BlogController::class, 'submitComment'])->name('blog.comment.submit');

Route::get('/categories', [BlogController::class, 'categories'])->name('blog.categories');
Route::get('/categories/{slug}', [BlogController::class, 'category'])->name('blog.category');

Route::get('/tags/{slug}', [BlogController::class, 'tag'])->name('blog.tag');

Route::get('/search', [BlogController::class, 'search'])->name('blog.search');

Route::get('/contact', [BlogController::class, 'contact'])->name('blog.contact');
Route::post('/contact', [BlogController::class, 'submitContact'])->name('blog.contact.submit');

// SEO XML Routes
Route::get('/sitemap.xml', [BlogController::class, 'sitemap'])->name('blog.sitemap');
Route::get('/feed', [BlogController::class, 'feed'])->name('blog.feed');

// robots.txt route
Route::get('/robots.txt', function () {
    $robots = "User-agent: *\nAllow: /\n\nSitemap: " . url('/sitemap.xml');
    return Response::make($robots, 200, ['Content-Type' => 'text/plain']);
})->name('blog.robots');

// Guest Auth Routes (Login / Register)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

// Authenticated Admin Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/dashboard', [AdminController::class, 'dashboard']);

        // Posts CRUD
        Route::get('/posts', [AdminController::class, 'postsIndex'])->name('posts.index');
        Route::get('/posts/create', [AdminController::class, 'postsCreate'])->name('posts.create');
        Route::post('/posts', [AdminController::class, 'postsStore'])->name('posts.store');
        Route::get('/posts/{id}/edit', [AdminController::class, 'postsEdit'])->name('posts.edit');
        Route::post('/posts/{id}', [AdminController::class, 'postsUpdate'])->name('posts.update');
        Route::post('/posts/{id}/delete', [AdminController::class, 'postsDestroy'])->name('posts.destroy');

        // Categories CRUD
        Route::get('/categories', [AdminController::class, 'categoriesIndex'])->name('categories.index');
        Route::post('/categories', [AdminController::class, 'categoriesStore'])->name('categories.store');
        Route::post('/categories/{id}/delete', [AdminController::class, 'categoriesDestroy'])->name('categories.destroy');

        // Tags CRUD
        Route::get('/tags', [AdminController::class, 'tagsIndex'])->name('tags.index');
        Route::post('/tags', [AdminController::class, 'tagsStore'])->name('tags.store');
        Route::post('/tags/{id}/delete', [AdminController::class, 'tagsDestroy'])->name('tags.destroy');

        // Comments Moderation
        Route::get('/comments', [AdminController::class, 'commentsIndex'])->name('comments.index');
        Route::post('/comments/{id}/approve', [AdminController::class, 'commentsApprove'])->name('comments.approve');
        Route::post('/comments/{id}/delete', [AdminController::class, 'commentsDestroy'])->name('comments.destroy');

        // Contacts Viewer
        Route::get('/contacts', [AdminController::class, 'contactsIndex'])->name('contacts.index');
        Route::post('/contacts/{id}/delete', [AdminController::class, 'contactsDestroy'])->name('contacts.destroy');

        // Website Settings
        Route::get('/settings', [AdminController::class, 'settingsIndex'])->name('settings.index');
        Route::post('/settings', [AdminController::class, 'settingsUpdate'])->name('settings.update');

        // Article Crawler
        Route::get('/crawler', [CrawlerController::class, 'index'])->name('crawler.index');
        Route::post('/crawler/fetch', [CrawlerController::class, 'fetch'])->name('crawler.fetch');
        Route::post('/crawler/import', [CrawlerController::class, 'import'])->name('crawler.import');

        // Analytics
        Route::get('/analytics', [AdminController::class, 'analytics'])->name('analytics');
    });
});
