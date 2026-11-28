<?php

use App\Http\Controllers\Admin\PlatformController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\MfaController;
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
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/features', [HomeController::class, 'features'])->name('features');
Route::get('/pricing', [HomeController::class, 'pricing'])->name('pricing');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'contactSubmit'])->name('contact.submit');
Route::get('/legal', [HomeController::class, 'legal'])->name('legal');

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::get('/register', [LoginController::class, 'showRegister'])->name('register');
Route::post('/register', [LoginController::class, 'register'])->name('register.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/mfa/challenge', [MfaController::class, 'showChallenge'])->name('mfa.challenge');
Route::post('/mfa/challenge', [MfaController::class, 'verifyChallenge'])->name('mfa.verify');

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/settings/church', [DashboardController::class, 'settings'])->name('settings.church');
    Route::put('/settings/church', [DashboardController::class, 'updateSettings'])->name('settings.church.update');
    Route::get('/settings/tokens', [DashboardController::class, 'tokens'])->name('settings.tokens');
    Route::post('/settings/tokens', [DashboardController::class, 'createToken'])->name('settings.tokens.store');
    Route::delete('/settings/tokens/{token}', [DashboardController::class, 'revokeToken'])->name('settings.tokens.destroy');

    Route::get('/security/mfa', [MfaController::class, 'showSetup'])->name('mfa.setup');
    Route::post('/security/mfa/confirm', [MfaController::class, 'confirmSetup'])->name('mfa.confirm');
    Route::delete('/security/mfa', [MfaController::class, 'disable'])->name('mfa.disable');

    Route::get('/subscribe', [SubscriptionController::class, 'index'])->name('subscribe');
    Route::post('/subscribe', [SubscriptionController::class, 'store'])->name('subscribe.store');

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

    Route::middleware('subscription')->group(function (): void {
        Route::resource('members', MemberController::class);
        Route::get('members-import', [MemberController::class, 'importForm'])->name('members.import.form');
        Route::post('members-import', [MemberController::class, 'import'])->name('members.import');

        Route::get('giving', [GivingController::class, 'index'])->name('giving.index');
        Route::get('giving/create', [GivingController::class, 'create'])->name('giving.create');
        Route::post('giving', [GivingController::class, 'store'])->name('giving.store');
        Route::get('giving/{giving}/receipt', [GivingController::class, 'show'])->name('giving.receipt');
        Route::post('giving/estimate', [GivingController::class, 'estimate'])->name('giving.estimate');

        Route::resource('sermons', SermonController::class);
        Route::resource('events', EventController::class);
        Route::resource('projects', ProjectController::class);

        Route::get('bookstore', [BookstoreController::class, 'index'])->name('bookstore.index');
        Route::get('bookstore/{product}', [BookstoreController::class, 'show'])->name('bookstore.product');
        Route::post('bookstore/{product}/cart', [BookstoreController::class, 'addToCart'])->name('bookstore.cart.add');
        Route::get('bookstore-cart', [BookstoreController::class, 'cart'])->name('bookstore.cart');
        Route::post('bookstore-checkout', [BookstoreController::class, 'checkout'])->name('bookstore.checkout');
        Route::get('bookstore-order/{order}', [BookstoreController::class, 'order'])->name('bookstore.order');

        Route::get('announcements', [CommunicationController::class, 'announcements'])->name('announcements.index');
        Route::post('announcements', [CommunicationController::class, 'storeAnnouncement'])->name('announcements.store');
        Route::get('prayer-requests', [CommunicationController::class, 'prayerRequests'])->name('prayer-requests.index');
        Route::post('prayer-requests', [CommunicationController::class, 'storePrayerRequest'])->name('prayer-requests.store');
        Route::post('prayer-requests/{prayerRequest}/respond', [CommunicationController::class, 'respondPrayerRequest'])->name('prayer-requests.respond');
    });
});
