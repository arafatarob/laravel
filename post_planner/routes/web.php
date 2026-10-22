<?php

use App\Http\Controllers\AiCaptionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MediaUploadController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublishedMediaController;
use App\Http\Controllers\SocialAccountController;
use App\Http\Controllers\SocialOAuthController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(Auth::check() ? 'dashboard' : 'login'))->name('home');
Route::get('/media-publish/{media}/{schedule}', PublishedMediaController::class)
    ->middleware(['signed', 'throttle:120,1'])
    ->name('media.publish');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::post('/posts', [PostController::class, 'store'])->middleware('throttle:30,1')->name('posts.store');
    Route::post('/media', [MediaUploadController::class, 'store'])->middleware('throttle:20,1')->name('media.store');
    Route::post('/ai/captions', AiCaptionController::class)->middleware('throttle:10,1')->name('ai.captions');

    Route::get('/social-accounts', [SocialAccountController::class, 'index'])->name('social-accounts.index');
    Route::delete('/social-accounts/{socialAccount}', [SocialAccountController::class, 'disconnect'])
        ->name('social-accounts.disconnect');
    Route::get('/social-accounts/meta/redirect', [SocialOAuthController::class, 'redirectMeta'])
        ->name('social-accounts.meta.redirect');
    Route::get('/social-accounts/meta/callback', [SocialOAuthController::class, 'callbackMeta'])
        ->name('social-accounts.meta.callback');
    Route::get('/social-accounts/tiktok/redirect', [SocialOAuthController::class, 'redirectTikTok'])
        ->name('social-accounts.tiktok.redirect');
    Route::get('/social-accounts/tiktok/callback', [SocialOAuthController::class, 'callbackTikTok'])
        ->name('social-accounts.tiktok.callback');
    Route::get('/social-accounts/youtube/redirect', [SocialOAuthController::class, 'redirectYouTube'])
        ->name('social-accounts.youtube.redirect');
    Route::get('/social-accounts/youtube/callback', [SocialOAuthController::class, 'callbackYouTube'])
        ->name('social-accounts.youtube.callback');
    Route::get('/social-accounts/twitter/redirect', [SocialOAuthController::class, 'redirectTwitter'])
        ->name('social-accounts.twitter.redirect');
    Route::get('/social-accounts/twitter/callback', [SocialOAuthController::class, 'callbackTwitter'])
        ->name('social-accounts.twitter.callback');
    Route::get('/social-accounts/pinterest/redirect', [SocialOAuthController::class, 'redirectPinterest'])
        ->name('social-accounts.pinterest.redirect');
    Route::get('/social-accounts/pinterest/callback', [SocialOAuthController::class, 'callbackPinterest'])
        ->name('social-accounts.pinterest.callback');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
