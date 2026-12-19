<?php

use App\Http\Controllers\PostDashboardController;
use App\Http\Controllers\ProfileController;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// Home Page
Route::get('/', function () {
    return view('home', [
        'title' => 'Home Page',
        'latestPosts' => Post::latest()->take(3)->get(),
        'categories' => Category::withCount('posts')->orderBy('name')->get(),
        'postCount' => Post::count(),
        'authorCount' => User::count(),
    ]);
});

// About Page
Route::get('/about', function () {
    return view('about', [
        'title' => 'About',
        'postCount' => Post::count(),
        'categoryCount' => Category::count(),
        'authorCount' => User::count(),
    ]);
});

// Blog Page
Route::get('/posts', function () {
    $posts = Post::latest()->filter(request(['search', 'category', 'author']))->paginate(6)->withQueryString();

    return view('posts', [
        'title' => 'Home Page',
        'posts' => $posts,
    ]);
});

// Single Post Page
Route::get('/posts/{post:slug}', function (Post $post) {
    return view('post', [
        'title' => $post->title,
        'post' => $post,
    ]);
});

// Contact Page
Route::get('/contact', function () {
    return view('contact', ['title' => 'Contact']);
});

// Dashboard Routes
Route::middleware(['auth', 'verified'])
    ->prefix('dashboard')
    ->controller(PostDashboardController::class)
    ->group(function () {
        Route::get('/', 'index')->name('dashboard');
        Route::post('/', 'store')->name('dashboard.posts.store');
        Route::get('/posts/create', 'create')->name('dashboard.posts.create');
        Route::get('/{post:slug}', 'show')->name('dashboard.posts.show');
        Route::get('/{post:slug}/edit', 'edit')->name('dashboard.posts.edit');
        Route::patch('/{post:slug}', 'update')->name('dashboard.posts.update');
        Route::delete('/{post:slug}', 'destroy')->name('dashboard.posts.destroy');
    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/upload', [ProfileController::class, 'upload'])->name('profile.upload');
    Route::delete('/upload', [ProfileController::class, 'revert'])->name('profile.upload.revert');
});

require __DIR__.'/auth.php';
