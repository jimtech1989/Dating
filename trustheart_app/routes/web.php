<?php

use App\Http\Controllers\Admin\ChartAdminController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EventAdminController;
use App\Http\Controllers\Admin\FraudConsoleController;
use App\Http\Controllers\Admin\GiftAdminController;
use App\Http\Controllers\Admin\HardeningController;
use App\Http\Controllers\Admin\LoyaltyAdminController;
use App\Http\Controllers\Admin\MediaAdminController;
use App\Http\Controllers\Admin\ModerationQueueController;
use App\Http\Controllers\Admin\PaymentsController as AdminPaymentsController;
use App\Http\Controllers\Admin\ReferralAdminController;
use App\Http\Controllers\Admin\SeoAdminController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\Admin\SupportDeskController;
use App\Http\Controllers\Admin\TenantAdminController;
use App\Http\Controllers\Admin\TriggerAdminController;
use App\Http\Controllers\Admin\UsersController as AdminUsersController;
use App\Http\Controllers\Admin\WalletOpsController;
use App\Http\Controllers\Admin\VerificationReviewController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DiscoveryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InstallController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TrustController;
use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| LoveConnect (TrustHeart) routes
|--------------------------------------------------------------------------
*/

// ---------------------------------------------------------------------------
// Installer wizard (locks itself after completion)
// ---------------------------------------------------------------------------
Route::prefix('install')->name('install.')->group(function () {
    Route::get('/', [InstallController::class, 'welcome'])->name('welcome');
    Route::get('/step/{step}', [InstallController::class, 'show'])->whereNumber('step')->name('step');
    Route::post('/step/{step}', [InstallController::class, 'store'])->whereNumber('step')->name('store');
    Route::post('/test/{type}', [InstallController::class, 'test'])->name('test');
    Route::post('/finish', [InstallController::class, 'finish'])->name('finish');
});

// ---------------------------------------------------------------------------
// Public marketing + CMS
// ---------------------------------------------------------------------------
Route::middleware('installed')->group(function () {
    Route::get('/', HomeController::class)->name('home');
    Route::get('/about', [TrustController::class, 'about'])->name('about');
    Route::get('/trust', [TrustController::class, 'center'])->name('trust.center');
    Route::get('/safety', [TrustController::class, 'safety'])->name('trust.safety');
    Route::get('/terms', [TrustController::class, 'terms'])->name('terms');
    Route::get('/privacy', [TrustController::class, 'privacy'])->name('privacy');
    Route::get('/page/{slug}', [TrustController::class, 'page'])->name('cms.page');
    Route::get('/success-stories', [TrustController::class, 'stories'])->name('stories');
    Route::get('/blog', [TrustController::class, 'blog'])->name('blog');
    Route::get('/contact', [TrustController::class, 'contact'])->name('contact');
    Route::post('/newsletter', [TrustController::class, 'newsletter'])->name('newsletter');

    // Search widget on the homepage
    Route::post('/search', [DiscoveryController::class, 'quickSearch'])->name('search.quick');
});

// ---------------------------------------------------------------------------
// Guest auth
// ---------------------------------------------------------------------------
Route::middleware(['installed', 'guest'])->group(function () {
    Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'create'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'store'])->middleware('throttle:login')->name('login.store');
    Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'create'])->name('register');
    Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'store'])->middleware('throttle:register')->name('register.store');

    Route::get('/forgot-password', [App\Http\Controllers\Auth\PasswordResetController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [App\Http\Controllers\Auth\PasswordResetController::class, 'store'])->middleware('throttle:reset')->name('password.email');
    Route::get('/reset-password/{token}', [App\Http\Controllers\Auth\PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [App\Http\Controllers\Auth\PasswordResetController::class, 'update'])->name('password.update');

    Route::get('/verify-email/{id}/{hash}', [App\Http\Controllers\Auth\OtpController::class, 'verifyEmail'])
        ->middleware(['signed'])->name('verification.verify');

    // Staff console login (distinct path: /admin/login).
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/login', [App\Http\Controllers\Auth\AdminLoginController::class, 'create'])->name('login');
        Route::post('/login', [App\Http\Controllers\Auth\AdminLoginController::class, 'store'])->middleware('throttle:login')->name('login.store');
    });
});

// ---------------------------------------------------------------------------
// Members
// ---------------------------------------------------------------------------
Route::middleware(['installed', 'auth'])->group(function () {
    Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'destroy'])->name('logout');

    // Phone OTP verification
    Route::get('/verify-phone', [App\Http\Controllers\Auth\OtpController::class, 'show'])->name('otp.show');
    Route::post('/verify-phone', [App\Http\Controllers\Auth\OtpController::class, 'verify'])->middleware('throttle:otp')->name('otp.verify');
    Route::post('/verify-phone/resend', [App\Http\Controllers\Auth\OtpController::class, 'resend'])->middleware('throttle:otp')->name('otp.resend');

    // 2FA
    Route::get('/2fa/setup', [App\Http\Controllers\Auth\TwoFactorController::class, 'setup'])->name('2fa.setup');
    Route::post('/2fa/enable', [App\Http\Controllers\Auth\TwoFactorController::class, 'enable'])->name('2fa.enable');
    Route::get('/2fa/challenge', [App\Http\Controllers\Auth\TwoFactorController::class, 'challenge'])->name('2fa.challenge');
    Route::post('/2fa/challenge', [App\Http\Controllers\Auth\TwoFactorController::class, 'confirm'])->name('2fa.confirm');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/{user}', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile/photos', [ProfileController::class, 'uploadPhoto'])->name('profile.photos.upload');
    Route::delete('/profile/photos/{photo}', [ProfileController::class, 'deletePhoto'])->name('profile.photos.delete');
    Route::post('/profile/photos/reorder', [ProfileController::class, 'reorderPhotos'])->name('profile.photos.reorder');

    // Verification (live head-motion)
    Route::get('/verification', [App\Http\Controllers\VerificationController::class, 'show'])->name('verification.show');
    Route::post('/verification/attempt', [App\Http\Controllers\VerificationController::class, 'attempt'])->name('verification.attempt');

    // Discovery & matching
    Route::get('/discover', [DiscoveryController::class, 'index'])->name('discover');
    Route::post('/like/{user}', [DiscoveryController::class, 'like'])->name('like');
    Route::post('/super-like/{user}', [DiscoveryController::class, 'superLike'])->name('super-like');
    Route::post('/pass/{user}', [DiscoveryController::class, 'pass'])->name('pass');
    Route::get('/matches', [DiscoveryController::class, 'matches'])->name('matches');
    Route::delete('/matches/{user}', [DiscoveryController::class, 'unmatch'])->name('unmatch');
    Route::get('/likes-you', [DiscoveryController::class, 'likesYou'])->name('likes-you');

    // Chat
    Route::get('/chat', [ChatController::class, 'index'])->name('chat');
    Route::get('/chat/{conversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{conversation}/messages', [ChatController::class, 'send'])->name('chat.send');
    Route::get('/chat/{conversation}/messages', [ChatController::class, 'messages'])->name('chat.messages');
    Route::post('/chat/{conversation}/read', [ChatController::class, 'markRead'])->name('chat.read');
    Route::post('/chat/start/{user}', [ChatController::class, 'start'])->name('chat.start');
    Route::post('/chat/{conversation}/typing', [ChatController::class, 'typing'])->name('chat.typing');

    // Payments & packages
    Route::get('/packages', [PaymentController::class, 'packages'])->name('packages');
    Route::post('/packages/{package}/buy', [PaymentController::class, 'checkout'])->name('packages.checkout');
    Route::get('/payments/return', [PaymentController::class, 'return'])->name('payments.return');
    Route::get('/payments/cancel', [PaymentController::class, 'cancel'])->name('payments.cancel');
    Route::get('/payments/invoice/{purchase}', [PaymentController::class, 'invoice'])->name('payments.invoice');
    Route::post('/coupons/validate', [PaymentController::class, 'validateCoupon'])->name('coupons.validate');

    // Safety actions
    Route::post('/block/{user}', [SettingsController::class, 'block'])->name('block');
    Route::post('/report/{user}', [SettingsController::class, 'report'])->name('report');

    // Settings / privacy
    Route::get('/settings', [SettingsController::class, 'edit'])->name('settings');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/data-export', [SettingsController::class, 'export'])->name('settings.export');
    Route::delete('/settings/account', [SettingsController::class, 'destroy'])->name('settings.destroy');
    Route::get('/notifications', [SettingsController::class, 'notifications'])->name('notifications');
});

// ---------------------------------------------------------------------------
// Webhooks (signature-verified per gateway)
// ---------------------------------------------------------------------------
Route::prefix('webhooks')->name('webhooks.')->group(function () {
    Route::post('/stripe', [WebhookController::class, 'stripe'])->name('stripe');
    Route::post('/paypal', [WebhookController::class, 'paypal'])->name('paypal');
    Route::post('/mpesa/callback', [WebhookController::class, 'mpesa'])->name('mpesa.callback');
    Route::post('/pesapal/ipn', [WebhookController::class, 'pesapal'])->name('pesapal');
    Route::post('/paystack', [WebhookController::class, 'paystack'])->name('paystack');
    Route::post('/snapcashpay', [WebhookController::class, 'snapcashpay'])->name('snapcashpay');
    Route::post('/sms/dlr', [WebhookController::class, 'smsDlr'])->name('sms.dlr');
    Route::post('/email/events', [WebhookController::class, 'emailEvents'])->name('email.events');
});

// ---------------------------------------------------------------------------
// Admin console
// ---------------------------------------------------------------------------
Route::prefix('admin')->name('admin.')->middleware(['installed', 'admin.access'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::post('/appearance/theme', [\App\Http\Controllers\Admin\ThemeController::class, 'update'])->name('theme');
    Route::get('/users', [AdminUsersController::class, 'index'])->name('users');
    Route::get('/users/{user}', [AdminUsersController::class, 'show'])->name('users.show');
    Route::post('/users/{user}/ban', [AdminUsersController::class, 'ban'])->name('users.ban');
    Route::post('/users/{user}/unban', [AdminUsersController::class, 'unban'])->name('users.unban');
    Route::get('/verification-queue', [VerificationReviewController::class, 'index'])->name('verification.queue');
    Route::post('/verification/{verification}/approve', [VerificationReviewController::class, 'approve'])->name('verification.approve');
    Route::post('/verification/{verification}/reject', [VerificationReviewController::class, 'reject'])->name('verification.reject');
    Route::get('/fraud', [FraudConsoleController::class, 'index'])->name('fraud');
    Route::post('/fraud/{user}/shadow-ban', [FraudConsoleController::class, 'shadowBan'])->name('fraud.shadow-ban');
    Route::get('/payments', [AdminPaymentsController::class, 'index'])->name('payments');
    Route::post('/transactions/{transaction}/refund', [AdminPaymentsController::class, 'refund'])->name('payments.refund');
    Route::get('/reports', [AdminPaymentsController::class, 'reports'])->name('reports');

    // Part 12 — AMOUR.COM console (§154 menu surfaces)
    Route::get('/settings', [AdminSettingsController::class, 'index'])->name('settings');
    Route::put('/settings/{setting}', [AdminSettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/translations', [AdminSettingsController::class, 'storeTranslation'])->name('settings.translations');

    Route::get('/tenants', [TenantAdminController::class, 'index'])->name('tenants');
    Route::post('/tenants', [TenantAdminController::class, 'store'])->name('tenants.store');
    Route::put('/tenants/{tenant}', [TenantAdminController::class, 'update'])->name('tenants.update');
    Route::get('/tenants/{tenant}/audit', [TenantAdminController::class, 'auditLog'])->name('tenants.audit');

    Route::get('/triggers', [TriggerAdminController::class, 'index'])->name('triggers');
    Route::put('/triggers/{trigger}', [TriggerAdminController::class, 'update'])->name('triggers.update');
    Route::post('/triggers/bulk', [TriggerAdminController::class, 'bulkToggle'])->name('triggers.bulk');

    Route::get('/seo', [SeoAdminController::class, 'index'])->name('seo');
    Route::put('/seo/global/{seoGlobal}', [SeoAdminController::class, 'updateGlobal'])->name('seo.global.update');
    Route::post('/seo/pages', [SeoAdminController::class, 'storePage'])->name('seo.pages.store');
    Route::put('/seo/pages/{page}', [SeoAdminController::class, 'updatePage'])->name('seo.pages.update');

    Route::get('/media', [MediaAdminController::class, 'index'])->name('media');
    Route::post('/media', [MediaAdminController::class, 'store'])->name('media.store');
    Route::put('/media/{media}', [MediaAdminController::class, 'update'])->name('media.update');
    Route::delete('/media/{media}', [MediaAdminController::class, 'destroy'])->name('media.destroy');
    Route::get('/media/audit', [MediaAdminController::class, 'audit'])->name('media.audit');

    Route::get('/charts', [ChartAdminController::class, 'index'])->name('charts');
    Route::get('/charts/export/{metric}', [ChartAdminController::class, 'export'])->name('charts.export');

    Route::get('/hardening', [HardeningController::class, 'index'])->name('hardening');
    Route::post('/hardening/block', [HardeningController::class, 'blockIp'])->name('hardening.block');
    Route::post('/hardening/unblock/{block}', [HardeningController::class, 'unblockIp'])->name('hardening.unblock');

    // Part 14 — F-WC family consoles
    Route::get('/support', [SupportDeskController::class, 'index'])->name('support');
    Route::post('/support/{ticket}/reply', [SupportDeskController::class, 'reply'])->name('support.reply');
    Route::post('/support/{ticket}/resolve', [SupportDeskController::class, 'resolve'])->name('support.resolve');

    Route::get('/moderation', [ModerationQueueController::class, 'index'])->name('moderation');
    Route::post('/moderation/{case}/claim', [ModerationQueueController::class, 'claim'])->name('moderation.claim');
    Route::post('/moderation/{case}/act', [ModerationQueueController::class, 'act'])->name('moderation.act');

    Route::get('/wallets', [WalletOpsController::class, 'index'])->name('wallets');
    Route::post('/wallets/{wallet}/adjust', [WalletOpsController::class, 'adjust'])->name('wallets.adjust');

    Route::get('/referrals', [ReferralAdminController::class, 'index'])->name('referrals');

    Route::get('/events', [EventAdminController::class, 'index'])->name('events');
    Route::post('/events/{event}/publish', [EventAdminController::class, 'publish'])->name('events.publish');

    Route::get('/gifts', [GiftAdminController::class, 'index'])->name('gifts');

    Route::get('/loyalty', [LoyaltyAdminController::class, 'index'])->name('loyalty');
});
