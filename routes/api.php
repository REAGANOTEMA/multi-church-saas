<?php

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\EventRegistrationController;
use App\Http\Controllers\Api\V1\FellowshipController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\PrayerController;
use App\Http\Middleware\ApiTokenAuth;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function (): void {
    Route::post('/auth/login', [AuthController::class, 'login'])
        ->name('auth.login')
        ->withoutMiddleware(ApiTokenAuth::class);

    Route::middleware(['tenant', 'subscription'])->group(function (): void {
        Route::get('/me', [ApiController::class, 'me'])->name('me');
        Route::get('/dashboard', [ApiController::class, 'dashboard'])->name('dashboard');
        Route::get('/members', [ApiController::class, 'members'])->name('members');
        Route::get('/sermons', [ApiController::class, 'sermons'])->name('sermons');
        Route::get('/events', [ApiController::class, 'events'])->name('events');
        Route::get('/giving', [ApiController::class, 'giving'])->name('giving');
        Route::post('/giving', [ApiController::class, 'storeGiving'])->name('giving.store');

        Route::prefix('fellowship')->name('fellowship.')->group(function (): void {
            Route::get('/posts', [FellowshipController::class, 'index'])->name('posts.index');
            Route::post('/posts', [FellowshipController::class, 'store'])->name('posts.store');
            Route::get('/posts/{post}', [FellowshipController::class, 'show'])->name('posts.show');
            Route::post('/posts/{post}/comments', [FellowshipController::class, 'storeComment'])->name('comments.store');
            Route::patch('/posts/{post}/comments/{comment}', [FellowshipController::class, 'updateComment'])->name('comments.update');
            Route::delete('/posts/{post}/comments/{comment}', [FellowshipController::class, 'destroyComment'])->name('comments.destroy');
            Route::post('/posts/{post}/reactions', [FellowshipController::class, 'toggleReaction'])->name('reactions.toggle');
            Route::post('/posts/{post}/bookmarks', [FellowshipController::class, 'toggleBookmark'])->name('bookmarks.toggle');
            Route::post('/reports', [FellowshipController::class, 'report'])->name('reports.store');
        });

        Route::get('/prayer-requests', [PrayerController::class, 'index'])->name('prayer.requests.index');
        Route::post('/prayer-requests', [PrayerController::class, 'store'])->name('prayer.requests.store');
        Route::post('/prayer-requests/{prayer}/participate', [PrayerController::class, 'participate'])->name('prayer.requests.participate');
        Route::get('/testimonies', [PrayerController::class, 'testimonies'])->name('prayer.testimonies.index');
        Route::post('/testimonies', [PrayerController::class, 'storeTestimony'])->name('prayer.testimonies.store');

        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
        Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.markRead');

        Route::prefix('events/{event}/registrations')->name('events.registrations.')->group(function (): void {
            Route::get('/', [EventRegistrationController::class, 'index'])->name('index');
            Route::post('/', [EventRegistrationController::class, 'store'])->name('store');
            Route::delete('/{registration}', [EventRegistrationController::class, 'destroy'])->name('destroy');
        });
    });
});
