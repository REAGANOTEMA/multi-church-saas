<?php

use App\Http\Controllers\Admin\PlatformController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\MfaController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Fellowship\DevotionalController;
use App\Http\Controllers\Fellowship\FellowshipController;
use App\Http\Controllers\Fellowship\PostCommentController;
use App\Http\Controllers\Fellowship\ReactionController;
use App\Http\Controllers\Fellowship\SermonDiscussionController;
use App\Http\Controllers\Fellowship\TestimonyController;
use App\Http\Controllers\Finance\FinanceController;
use App\Http\Controllers\Finance\NotificationController as FinanceNotificationController;
use App\Http\Controllers\Finance\ReportController;
use App\Http\Controllers\Finance\SubscriptionController as FinanceSubscriptionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Ministry\AppointmentController;
use App\Http\Controllers\Ministry\AttendanceController;
use App\Http\Controllers\Ministry\EventRegistrationController as MinistryEventRegistrationController;
use App\Http\Controllers\Ministry\MessageController;
use App\Http\Controllers\Ministry\PastoralController;
use App\Http\Controllers\Ministry\ServiceRoleController;
use App\Http\Controllers\Ministry\VolunteerController;
use App\Http\Controllers\PublicSite\PublicContactController;
use App\Http\Controllers\PublicSite\PublicSiteController;
use App\Http\Controllers\Tenant\BookstoreController;
use App\Http\Controllers\Tenant\CommunicationController;
use App\Http\Controllers\Tenant\EventController;
use App\Http\Controllers\Tenant\GivingController;
use App\Http\Controllers\Tenant\MemberController;
use App\Http\Controllers\Tenant\ProjectController;
use App\Http\Controllers\Tenant\SermonController;
use App\Http\Controllers\Tenant\SubscriptionController;
use App\Http\Controllers\WebhookController;
use App\Http\Controllers\Admin\PlatformOperationsController;
use App\Http\Controllers\Tenant\SupportController;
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

Route::get('/sites', [PublicSiteController::class, 'index'])->name('public-site.index')->middleware('throttle:60,1');
Route::get('/sites/{church}', [PublicSiteController::class, 'show'])->name('public-site.church')->middleware('throttle:60,1');
Route::get('/sites/{church}/sermons/{sermon}', [PublicSiteController::class, 'sermon'])->name('public-site.sermon')->middleware('throttle:60,1');
Route::get('/sites/{church}/events/{event}', [PublicSiteController::class, 'event'])->name('public-site.event')->middleware('throttle:60,1');
Route::post('/sites/{church}/prayer', [PublicContactController::class, 'storePrayer'])->name('public-site.prayer.store')->middleware('throttle:contact');
Route::post('/sites/{church}/contact', [PublicContactController::class, 'storeContact'])->name('public-site.contact.store')->middleware('throttle:contact');

Route::prefix('embed')->name('embed.')->middleware('throttle:60,1')->group(function () {
    Route::get('/{church}/giving', [\App\Http\Controllers\Embed\EmbedController::class, 'giving'])->name('giving');
    Route::get('/{church}/events', [\App\Http\Controllers\Embed\EmbedController::class, 'events'])->name('events');
    Route::get('/{church}/sermons', [\App\Http\Controllers\Embed\EmbedController::class, 'sermons'])->name('sermons');
    Route::get('/{church}/prayer', [\App\Http\Controllers\Embed\EmbedController::class, 'prayer'])->name('prayer');
    Route::get('/{church}/contact', [\App\Http\Controllers\Embed\EmbedController::class, 'contact'])->name('contact');
    Route::post('/{church}/submit/giving', [\App\Http\Controllers\Embed\EmbedController::class, 'storeGiving'])->name('giving.store')->middleware('throttle:20,1');
    Route::post('/{church}/submit/event-registration', [\App\Http\Controllers\Embed\EmbedController::class, 'storeEventRegistration'])->name('event.register')->middleware('throttle:20,1');
    Route::post('/{church}/submit/prayer', [\App\Http\Controllers\Embed\EmbedController::class, 'storePrayer'])->name('prayer.store')->middleware('throttle:contact');
    Route::post('/{church}/submit/contact', [\App\Http\Controllers\Embed\EmbedController::class, 'storeContact'])->name('contact.store')->middleware('throttle:contact');
    Route::get('/{church}/script.js', [\App\Http\Controllers\Embed\EmbedController::class, 'script'])->name('script');
});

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
    Route::get('/settings/password', [DashboardController::class, 'password'])->name('settings.password');
    Route::put('/settings/password', [DashboardController::class, 'updatePassword'])->name('settings.password.update');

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
        Route::get('/users', [PlatformController::class, 'users'])->name('users');
        Route::put('/users/{user}/password', [PlatformController::class, 'updateUserPassword'])->name('users.password.update');
        Route::get('/announcements', [PlatformOperationsController::class, 'announcements'])->name('announcements');
        Route::post('/announcements', [PlatformOperationsController::class, 'storeAnnouncement'])->name('announcements.store');
        Route::get('/support', [PlatformOperationsController::class, 'support'])->name('support');
        Route::post('/support/{ticket}/reply', [PlatformOperationsController::class, 'replySupport'])->name('support.reply');
        Route::get('/audit-logs', [PlatformOperationsController::class, 'auditLogs'])->name('audit-logs');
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

Route::middleware(['auth', 'tenant'])->group(function (): void {
    Route::get('notifications', [FinanceNotificationController::class, 'index'])->name('notifications.index');
    Route::get('support', [SupportController::class, 'index'])->name('support.index');
    Route::post('support', [SupportController::class, 'store'])->name('support.store');
    Route::post('notifications/mark-all-read', [FinanceNotificationController::class, 'markAllRead'])->name('notifications.mark-all-read');
    Route::put('notifications/{notification}/read', [FinanceNotificationController::class, 'markRead'])->name('notifications.mark-read');
});

Route::middleware(['auth', 'tenant', 'subscription'])->group(function (): void {
    Route::get('fellowship', [FellowshipController::class, 'index'])->name('fellowship.index')->middleware('permission:fellowship.manage');
    Route::post('fellowship/posts', [FellowshipController::class, 'store'])->name('fellowship.posts.store')->middleware('permission:fellowship.manage');
    Route::get('fellowship/posts/{post}', [FellowshipController::class, 'show'])->name('fellowship.posts.show')->middleware('permission:fellowship.manage');
    Route::post('fellowship/posts/{post}/status', [FellowshipController::class, 'updateStatus'])->name('fellowship.posts.status')->middleware('permission:fellowship.manage');
    Route::delete('fellowship/posts/{post}', [FellowshipController::class, 'destroy'])->name('fellowship.posts.destroy')->middleware('permission:fellowship.manage');
    Route::post('fellowship/posts/{post}/bookmark', [FellowshipController::class, 'bookmark'])->name('fellowship.posts.bookmark')->middleware('permission:fellowship.manage');
    Route::post('fellowship/posts/{post}/report', [FellowshipController::class, 'report'])->name('fellowship.posts.report')->middleware('permission:fellowship.manage');
    Route::post('fellowship/posts/{post}/reactions', [ReactionController::class, 'toggle'])->name('fellowship.reactions.toggle')->middleware('permission:fellowship.manage');
    Route::post('fellowship/posts/{post}/comments', [PostCommentController::class, 'store'])->name('fellowship.comments.store')->middleware('permission:fellowship.manage');
    Route::delete('fellowship/comments/{comment}', [PostCommentController::class, 'destroy'])->name('fellowship.comments.destroy')->middleware('permission:fellowship.manage');

    Route::get('testimonies', [TestimonyController::class, 'index'])->name('testimonies.index')->middleware('permission:fellowship.manage');
    Route::get('testimonies/create', [TestimonyController::class, 'create'])->name('testimonies.create')->middleware('permission:fellowship.manage');
    Route::post('testimonies', [TestimonyController::class, 'store'])->name('testimonies.store')->middleware('permission:fellowship.manage');
    Route::post('testimonies/{testimony}/approve', [TestimonyController::class, 'approve'])->name('testimonies.approve')->middleware('permission:fellowship.manage');
    Route::post('testimonies/{testimony}/reject', [TestimonyController::class, 'reject'])->name('testimonies.reject')->middleware('permission:fellowship.manage');

    Route::get('devotionals', [DevotionalController::class, 'index'])->name('devotionals.index')->middleware('permission:fellowship.manage');
    Route::post('devotionals/{plan}/{day}/complete', [DevotionalController::class, 'complete'])->name('devotionals.complete')->middleware('permission:fellowship.manage');
    Route::post('sermons/{sermon}/discussion', [SermonDiscussionController::class, 'store'])->name('sermon-discussions.store')->middleware('permission:sermons.view');

    Route::get('messages', [MessageController::class, 'index'])->name('messages.index')->middleware('permission:messages.view');
    Route::get('messages/create', [MessageController::class, 'create'])->name('messages.create')->middleware('permission:messages.view');
    Route::post('messages', [MessageController::class, 'store'])->name('messages.store')->middleware('permission:messages.view');
    Route::post('messages/{conversation}/reply', [MessageController::class, 'reply'])->name('messages.reply')->middleware('permission:messages.view');

    Route::get('appointments', [AppointmentController::class, 'index'])->name('appointments.index')->middleware('permission:pastoral.manage');
    Route::get('appointments/create', [AppointmentController::class, 'create'])->name('appointments.create')->middleware('permission:pastoral.manage');
    Route::post('appointments', [AppointmentController::class, 'store'])->name('appointments.store')->middleware('permission:pastoral.manage');
    Route::put('appointments/{appointment}', [AppointmentController::class, 'update'])->name('appointments.update')->middleware('permission:pastoral.manage');

    Route::get('pastoral', [PastoralController::class, 'index'])->name('pastoral.index')->middleware('permission:pastoral.manage');
    Route::post('pastoral/follow-ups', [PastoralController::class, 'storeFollowUp'])->name('pastoral.follow-ups.store')->middleware('permission:pastoral.manage');
    Route::put('pastoral/follow-ups/{followUp}', [PastoralController::class, 'updateFollowUp'])->name('pastoral.follow-ups.update')->middleware('permission:pastoral.manage');

    Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index')->middleware('permission:events.manage');
    Route::post('attendance', [AttendanceController::class, 'store'])->name('attendance.store')->middleware('permission:events.manage');

    Route::get('ministry/volunteers', [VolunteerController::class, 'index'])->name('ministry.volunteers.index')->middleware('permission:ministries.manage');
    Route::post('ministry/volunteers', [VolunteerController::class, 'store'])->name('ministry.volunteers.store')->middleware('permission:ministries.manage');
    Route::put('ministry/volunteers/{assignment}', [VolunteerController::class, 'update'])->name('ministry.volunteers.update')->middleware('permission:ministries.manage');
    Route::delete('ministry/volunteers/{assignment}', [VolunteerController::class, 'destroy'])->name('ministry.volunteers.destroy')->middleware('permission:ministries.manage');

    Route::get('ministry/service-roles', [ServiceRoleController::class, 'index'])->name('ministry.service-roles.index')->middleware('permission:ministries.manage');
    Route::post('ministry/service-roles', [ServiceRoleController::class, 'store'])->name('ministry.service-roles.store')->middleware('permission:ministries.manage');
    Route::put('ministry/service-roles/{role}', [ServiceRoleController::class, 'update'])->name('ministry.service-roles.update')->middleware('permission:ministries.manage');
    Route::delete('ministry/service-roles/{role}', [ServiceRoleController::class, 'destroy'])->name('ministry.service-roles.destroy')->middleware('permission:ministries.manage');

    Route::get('ministry/registrations', [MinistryEventRegistrationController::class, 'index'])->name('ministry.registrations.index')->middleware('permission:ministries.manage');
    Route::post('ministry/registrations', [MinistryEventRegistrationController::class, 'store'])->name('ministry.registrations.store')->middleware('permission:ministries.manage');
    Route::put('ministry/registrations/{registration}', [MinistryEventRegistrationController::class, 'update'])->name('ministry.registrations.update')->middleware('permission:ministries.manage');

    Route::get('finance', [FinanceController::class, 'index'])->name('finance.index')->middleware('permission:finance.view');
    Route::get('finance/accounts', [FinanceController::class, 'accounts'])->name('finance.accounts')->middleware('permission:finance.view');
    Route::get('finance/journals', [FinanceController::class, 'journals'])->name('finance.journals')->middleware('permission:finance.view');
    Route::get('finance/bank', [FinanceController::class, 'bank'])->name('finance.bank')->middleware('permission:finance.view');
    Route::get('finance/refunds', [FinanceController::class, 'refunds'])->name('finance.refunds')->middleware('permission:finance.manage');
    Route::get('finance/pledges', [FinanceController::class, 'pledges'])->name('finance.pledges')->middleware('permission:giving.view');

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index')->middleware('permission:reports.view');
    Route::get('reports/finance', [ReportController::class, 'finance'])->name('reports.finance')->middleware('permission:reports.view');
    Route::get('reports/membership', [ReportController::class, 'membership'])->name('reports.membership')->middleware('permission:reports.view');
    Route::get('reports/giving-trends', [ReportController::class, 'givingTrends'])->name('reports.giving-trends')->middleware('permission:reports.view');
    Route::get('reports/membership-growth', [ReportController::class, 'membershipGrowth'])->name('reports.membership-growth')->middleware('permission:reports.view');
    Route::get('reports/attendance', [ReportController::class, 'attendance'])->name('reports.attendance')->middleware('permission:reports.view');
    Route::get('reports/event-participation', [ReportController::class, 'eventParticipation'])->name('reports.event-participation')->middleware('permission:reports.view');
    Route::get('reports/project-funding', [ReportController::class, 'projectFunding'])->name('reports.project-funding')->middleware('permission:reports.view');
    Route::get('reports/subscription-health', [ReportController::class, 'subscriptionHealth'])->name('reports.subscription-health')->middleware('permission:reports.view');

    Route::get('subscriptions', [FinanceSubscriptionController::class, 'index'])->name('subscriptions.index')->middleware('permission:subscriptions.manage');
    Route::post('subscriptions/plan', [FinanceSubscriptionController::class, 'selectPlan'])->name('subscriptions.plan')->middleware('permission:subscriptions.manage');
    Route::post('subscriptions/invoices/{invoice}/pay', [FinanceSubscriptionController::class, 'payInvoice'])->name('subscriptions.invoices.pay')->middleware('permission:subscriptions.manage');
});



