<?php

use App\Http\Controllers\Admin\PlatformController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\MfaController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Tenant\BookstoreController;
use App\Http\Controllers\Tenant\CommunicationController;
use App\Http\Controllers\Tenant\EventController;
use App\Http\Controllers\Tenant\GivingController;
use App\Http\Controllers\Tenant\MemberController;
use App\Http\Controllers\Tenant\ProjectController;
use App\Http\Controllers\Tenant\SermonController;
use App\Http\Controllers\Tenant\SubscriptionController;
use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home')->middleware('throttle:60,1');
Route::get('/features', [HomeController::class, 'features'])->name('features');
Route::get('/pricing', [HomeController::class, 'pricing'])->name('pricing');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'contactSubmit'])->name('contact.submit')->middleware('throttle:contact');
Route::get('/legal', [HomeController::class, 'legal'])->name('legal');
Route::view('/app/{path?}', 'spa')->where('path', '.*')->name('spa');
Route::post('/webhooks/{provider}', [WebhookController::class, 'handle'])->name('webhooks.handle');

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit')->middleware('throttle:login');
Route::get('/register', [LoginController::class, 'showRegister'])->name('register');
Route::post('/register', [LoginController::class, 'register'])->name('register.submit')->middleware('throttle:6,1');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/forgot-password', [PasswordResetController::class, 'showRequest'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->name('password.email')->middleware('throttle:6,1');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update')->middleware('throttle:6,1');

Route::get('/mfa/challenge', [MfaController::class, 'showChallenge'])->name('mfa.challenge');
Route::post('/mfa/challenge', [MfaController::class, 'verifyChallenge'])->name('mfa.verify')->middleware('throttle:mfa');

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/settings/church', [DashboardController::class, 'settings'])->name('settings.church')->middleware('permission:settings.manage');
    Route::put('/settings/church', [DashboardController::class, 'updateSettings'])->name('settings.church.update')->middleware('permission:settings.manage');
    Route::get('/settings/tokens', [DashboardController::class, 'tokens'])->name('settings.tokens')->middleware('permission:settings.manage');
    Route::post('/settings/tokens', [DashboardController::class, 'createToken'])->name('settings.tokens.store')->middleware('permission:settings.manage');
    Route::delete('/settings/tokens/{token}', [DashboardController::class, 'revokeToken'])->name('settings.tokens.destroy')->middleware('permission:settings.manage');

    Route::get('/security/mfa', [MfaController::class, 'showSetup'])->name('mfa.setup');
    Route::post('/security/mfa/confirm', [MfaController::class, 'confirmSetup'])->name('mfa.confirm');
    Route::delete('/security/mfa', [MfaController::class, 'disable'])->name('mfa.disable');

    Route::get('/subscribe', [SubscriptionController::class, 'index'])->name('subscribe');
    Route::post('/subscribe', [SubscriptionController::class, 'store'])->name('subscribe.store')->middleware('permission:subscriptions.manage');

    Route::prefix('admin')->name('admin.')->middleware('role:super_admin')->group(function (): void {
        Route::get('/', [PlatformController::class, 'dashboard'])->name('dashboard');
        Route::get('/churches', [PlatformController::class, 'churches'])->name('churches');
        Route::post('/churches/{church}/approve', [PlatformController::class, 'approve'])->name('churches.approve');
        Route::post('/churches/{church}/suspend', [PlatformController::class, 'suspend'])->name('churches.suspend');
        Route::get('/plans', [PlatformController::class, 'plans'])->name('plans');
        Route::post('/plans', [PlatformController::class, 'storePlan'])->name('plans.store');
        Route::put('/plans/{plan}', [PlatformController::class, 'updatePlan'])->name('plans.update');
        Route::delete('/plans/{plan}', [PlatformController::class, 'destroyPlan'])->name('plans.destroy');
        Route::get('/subscriptions', [PlatformController::class, 'subscriptions'])->name('subscriptions');
    });

    Route::middleware(['tenant', 'subscription'])->group(function (): void {
        Route::get('members', [MemberController::class, 'index'])->name('members.index')->middleware('permission:members.view');
        Route::get('members/create', [MemberController::class, 'create'])->name('members.create')->middleware('permission:members.manage');
        Route::post('members', [MemberController::class, 'store'])->name('members.store')->middleware('permission:members.manage');
        Route::get('members/{member}', [MemberController::class, 'show'])->name('members.show')->middleware('permission:members.view');
        Route::get('members/{member}/edit', [MemberController::class, 'edit'])->name('members.edit')->middleware('permission:members.manage');
        Route::put('members/{member}', [MemberController::class, 'update'])->name('members.update')->middleware('permission:members.manage');
        Route::delete('members/{member}', [MemberController::class, 'destroy'])->name('members.destroy')->middleware('permission:members.manage');
        Route::get('members-import', [MemberController::class, 'importForm'])->name('members.import.form')->middleware('permission:members.manage');
        Route::post('members-import', [MemberController::class, 'import'])->name('members.import')->middleware('permission:members.manage');

        Route::get('giving', [GivingController::class, 'index'])->name('giving.index')->middleware('permission:giving.view');
        Route::get('giving/create', [GivingController::class, 'create'])->name('giving.create')->middleware('permission:giving.manage');
        Route::post('giving', [GivingController::class, 'store'])->name('giving.store')->middleware('permission:giving.manage');
        Route::get('giving/{giving}/receipt', [GivingController::class, 'show'])->name('giving.receipt')->middleware('permission:giving.view');
        Route::post('giving/estimate', [GivingController::class, 'estimate'])->name('giving.estimate');

        Route::get('sermons', [SermonController::class, 'index'])->name('sermons.index')->middleware('permission:sermons.view');
        Route::get('sermons/create', [SermonController::class, 'create'])->name('sermons.create')->middleware('permission:sermons.manage');
        Route::post('sermons', [SermonController::class, 'store'])->name('sermons.store')->middleware('permission:sermons.manage');
        Route::get('sermons/{sermon}', [SermonController::class, 'show'])->name('sermons.show')->middleware('permission:sermons.view');
        Route::get('sermons/{sermon}/edit', [SermonController::class, 'edit'])->name('sermons.edit')->middleware('permission:sermons.manage');
        Route::put('sermons/{sermon}', [SermonController::class, 'update'])->name('sermons.update')->middleware('permission:sermons.manage');
        Route::delete('sermons/{sermon}', [SermonController::class, 'destroy'])->name('sermons.destroy')->middleware('permission:sermons.manage');

        Route::get('events', [EventController::class, 'index'])->name('events.index')->middleware('permission:events.manage');
        Route::get('events/create', [EventController::class, 'create'])->name('events.create')->middleware('permission:events.manage');
        Route::post('events', [EventController::class, 'store'])->name('events.store')->middleware('permission:events.manage');
        Route::get('events/{event}', [EventController::class, 'show'])->name('events.show');
        Route::get('events/{event}/edit', [EventController::class, 'edit'])->name('events.edit')->middleware('permission:events.manage');
        Route::put('events/{event}', [EventController::class, 'update'])->name('events.update')->middleware('permission:events.manage');
        Route::delete('events/{event}', [EventController::class, 'destroy'])->name('events.destroy')->middleware('permission:events.manage');

        Route::get('projects', [ProjectController::class, 'index'])->name('projects.index');
        Route::get('projects/create', [ProjectController::class, 'create'])->name('projects.create')->middleware('permission:projects.manage');
        Route::post('projects', [ProjectController::class, 'store'])->name('projects.store')->middleware('permission:projects.manage');
        Route::get('projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
        Route::get('projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit')->middleware('permission:projects.manage');
        Route::put('projects/{project}', [ProjectController::class, 'update'])->name('projects.update')->middleware('permission:projects.manage');
        Route::delete('projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy')->middleware('permission:projects.manage');

        Route::get('bookstore', [BookstoreController::class, 'index'])->name('bookstore.index');
        Route::get('bookstore/{product}', [BookstoreController::class, 'show'])->name('bookstore.product');
        Route::post('bookstore/{product}/cart', [BookstoreController::class, 'addToCart'])->name('bookstore.cart.add');
        Route::get('bookstore-cart', [BookstoreController::class, 'cart'])->name('bookstore.cart');
        Route::post('bookstore-checkout', [BookstoreController::class, 'checkout'])->name('bookstore.checkout');
        Route::get('bookstore-order/{order}', [BookstoreController::class, 'order'])->name('bookstore.order');

        Route::get('announcements', [CommunicationController::class, 'announcements'])->name('announcements.index');
        Route::post('announcements', [CommunicationController::class, 'storeAnnouncement'])->name('announcements.store')->middleware('permission:notifications.manage');
        Route::get('prayer-requests', [CommunicationController::class, 'prayerRequests'])->name('prayer-requests.index');
        Route::post('prayer-requests', [CommunicationController::class, 'storePrayerRequest'])->name('prayer-requests.store');
        Route::post('prayer-requests/{prayerRequest}/respond', [CommunicationController::class, 'respondPrayerRequest'])->name('prayer-requests.respond')->middleware('permission:pastoral.manage');
    });
});
