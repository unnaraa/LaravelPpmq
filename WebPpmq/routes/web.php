<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminArticleController;
use App\Http\Controllers\Admin\PengurusController;
use App\Http\Controllers\BaseController;
use App\Http\Controllers\UserArticleController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\GalleryPublicController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\HomeLandingController;
use App\Http\Controllers\Admin\HomeSlideController;
use App\Http\Controllers\Admin\ProfileLandingController;
use App\Http\Controllers\Site\HomeController as SiteHome;

Auth::routes();

// ========================
// Admin Routes
// ========================
Route::prefix('A')
    ->middleware(['auth', 'isAdmin'])
    ->as('admin.')
    ->group(function () {
        Route::get('/dashboard', [BaseController::class, 'index'])->name('dashboard');
        
        // Users
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        // Pengurus
        Route::get('/pengurus', [PengurusController::class, 'index'])->name('pengurus.index');
        Route::get('/pengurus/create', [PengurusController::class, 'create'])->name('pengurus.create');
        Route::post('/pengurus', [PengurusController::class, 'store'])->name('pengurus.store');
        Route::get('/pengurus/{pengurus}', [PengurusController::class, 'show'])->name('pengurus.show');
        Route::delete('/pengurus/{pengurus}', [PengurusController::class, 'destroy'])->name('pengurus.delete');
        
        // Artikel (Admin)
        Route::get('/artikel', [AdminArticleController::class, 'index'])->name('artikel.index');
        Route::get('/artikel/create', [AdminArticleController::class, 'create'])->name('artikel.create');
        Route::post('/artikel', [AdminArticleController::class, 'store'])->name('artikel.store');
        Route::get('/artikel/{id}', [AdminArticleController::class, 'show'])->name('artikel.show');
        Route::get('/artikel/{id}/edit', [AdminArticleController::class, 'edit'])->name('artikel.edit');
        Route::put('/artikel/{id}', [AdminArticleController::class, 'update'])->name('artikel.update');
        Route::delete('/artikel/{id}', [AdminArticleController::class, 'destroy'])->name('artikel.delete');
        Route::post('/artikel/{id}/restore', [AdminArticleController::class, 'restore'])->name('artikel.restore');
        Route::delete('/artikel/{id}/force', [AdminArticleController::class, 'forceDelete'])->name('artikel.force');

        // Gallery (Admin)
        Route::get('/gallery', [AdminGalleryController::class, 'index'])->name('gallery.index');
        Route::get('/gallery/create', [AdminGalleryController::class, 'create'])->name('gallery.create');
        Route::post('/gallery', [AdminGalleryController::class, 'store'])->name('gallery.store');
        Route::delete('/gallery/{gallery}', [AdminGalleryController::class, 'destroy'])->name('gallery.destroy');
        Route::get('/gallery/{gallery}', [GalleryPublicController::class, 'show'])->name('gallery.public.show');

        // Home Landing Pages
        Route::resource('home-landing', HomeLandingController::class); // admin.home-landing.*

        // Home Slides
        Route::resource('home-slides', HomeSlideController::class); // admin.home-slides.*

        // Profile Landing Pages
        Route::resource('profile-landing', ProfileLandingController::class); // admin.profile-landing.*
    });

// ========================
// User tanpa slug
// ========================
Route::prefix('U')
    ->middleware(['auth', 'isPublisher'])
    ->as('user.')
    ->group(function () {
        Route::get('/articles', function () {
            $user = User::find(Auth::id());
            if ($user && empty($user->publisher_slug)) {
                $user->publisher_slug = User::uniquePublisherSlug($user->name ?: strstr($user->email, '@', true), $user->id ?? null);
                if (method_exists($user, 'save')) {
                    $user->save();
                }
            }
            return redirect()->route('user.articles.index.slug', ['slug' => $user->publisher_slug]);
        })->name('articles.index.shortcut');

        Route::get('/articles/create', function () {
            $user = User::find(Auth::id());
            if ($user && empty($user->publisher_slug)) {
                $user->publisher_slug = User::uniquePublisherSlug($user->name ?: strstr($user->email, '@', true), $user->id ?? null);
                $user->save();
            }
            return redirect()->route('user.articles.create.slug', ['slug' => $user->publisher_slug]);
        })->name('articles.create.shortcut');

        Route::get('/{slug}/dashboard', [UserController::class, 'dashboard'])->name('dashboard.slug');
        Route::get('/dashboard', [UserController::class, 'index'])->name('dashboard');
    });

// ========================
// User dengan slug
// ========================
Route::prefix('U/{slug}')
    ->middleware(['auth', 'isPublisher'])
    ->as('user.')
    ->group(function () {
        Route::get('/articles', [UserArticleController::class, 'index'])->name('articles.index.slug');
        Route::get('/articles/create', [UserArticleController::class, 'create'])->name('articles.create.slug');
        Route::post('/articles', [UserArticleController::class, 'store'])->name('articles.store');
        Route::get('/articles/{id}/edit', [UserArticleController::class, 'edit'])->name('articles.edit.slug');
        Route::put('/articles/{id}', [UserArticleController::class, 'update'])->name('articles.update.slug');
        Route::delete('/articles/{id}', [UserArticleController::class, 'destroy'])->name('articles.delete.slug');
    });

// ========================
// Public Gallery
// ========================
Route::get('/gallery', [GalleryPublicController::class, 'index'])->name('gallery.public.index');

// ========================
// User Profile (akun user)
// ========================
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// ========================
// Frontend Routes for Landing Pages
// ========================
// Frontend
Route::get('/', [SiteHome::class, 'index'])->name('site.home');      // Home landing page
Route::get('/profil', [SiteHome::class, 'profile'])->name('site.profile'); // Profil PPMQ

