<?php

use App\Http\Controllers\Admin\AdminBlogController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminNotificationController;
use App\Http\Controllers\BlogInteractionController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

Route::get('/health', function () {
    try {
        DB::select('select 1');

        return response()->json(['status' => 'ok'], 200);
    } catch (\Throwable $exception) {
        report($exception);

        return response()->json(['status' => 'error'], 503);
    }
});

Route::get('/', [WebsiteController::class, 'index'])->name('website.home');
Route::get('/blog', [WebsiteController::class, 'blog'])->name('blog.index');
Route::get('/blog/{blog:slug}', [WebsiteController::class, 'single'])->name('blog.single');
Route::get('/category/{category:slug}', [WebsiteController::class, 'category'])->name('blog.category');
Route::get('/about', [WebsiteController::class, 'about'])->name('about');
Route::get('/contact', [WebsiteController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter.store');
Route::get('/search', [WebsiteController::class, 'search'])->name('search');

Route::middleware('auth')->group(function () {
    Route::post('/blog/{blog:slug}/like', [BlogInteractionController::class, 'toggleLike'])->name('blog.likes.toggle');
    Route::post('/blog/{blog:slug}/comments', [BlogInteractionController::class, 'storeComment'])->name('blog.comments.store');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
});

Route::get('/dashboard', fn () => redirect()->route('admin.dashboard'))
    ->middleware(['auth', 'role:admin'])
    ->name('dashboard');

Route::get('/home', fn () => redirect()->route('admin.dashboard'))
    ->middleware('auth')
    ->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/dashboard')->name('home');
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('blogs', AdminBlogController::class)->names('blogs');
    Route::resource('categories', AdminCategoryController::class)->only(['index', 'store', 'update', 'destroy'])->names('categories');
    Route::get('notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
});

Auth::routes();
