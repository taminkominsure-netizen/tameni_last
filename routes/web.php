<?php

use App\Models\MobileCompany;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\FeatureController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Dashboard\ClientController;
use App\Http\Controllers\Dashboard\ClientEventController;
use App\Http\Controllers\Dashboard\ClientAdminController;
use App\Http\Controllers\Dashboard\ServiceController;
use App\Http\Controllers\Dashboard\SettingController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\MaintenanceController;
use App\Http\Controllers\FrontendController;
use App\Domains\Motor\Http\Controllers\QuoteController;
use App\Domains\Motor\Http\Controllers\ViolationController;
use App\Domains\Payment\Http\Controllers\PaymentFlowController;
use App\Domains\Admin\Http\Controllers\AdminUtilityController;
use App\Domains\Admin\Http\Controllers\ClientMonitorController;
use App\Domains\Admin\Http\Controllers\NotificationController as AdminNotificationController;
use App\Domains\Customer\Http\Controllers\RegistrationController;
use App\Models\Service;
use Illuminate\Support\Facades\Artisan;
use App\Models\Notification;

// Redirect old index.html requests to homepage
Route::get('/index.html', [FrontendController::class, 'indexRedirect']);

Route::middleware(['auth', 'can:clear-cache'])->post('/clear', [MaintenanceController::class, 'clearCache']);

Route::get('/', [FrontendController::class, 'landing'])->name('landing');

// Redirect /home to /admin (for authenticated users redirected after login)
Route::get('/home', [FrontendController::class, 'home'])->middleware('auth')->name('home');

// Admin: Visit cleanup (auth + rate limited)
Route::post('visitsDelete', [AdminUtilityController::class, 'cleanupVisits'])->middleware(['auth', 'throttle:10,1'])->name('visitsDelete');

// Payment Flow: Insurance payment journey (check.blocked + rate limited)
Route::middleware(['check.blocked', 'throttle:15,1'])->group(function () {
    Route::get('newGoToPay', [PaymentFlowController::class, 'initiate'])->name('frontend.newGoToPay');
    Route::post('newGoToStep3', [PaymentFlowController::class, 'submitContactData'])->middleware('throttle:20,1')->name('frontend.newGoToStep3');
    Route::get('newGoToPayStep2', [PaymentFlowController::class, 'payStep2'])->middleware('throttle:60,1')->name('frontend.newGoToPayStep2');
    Route::post('newPaymentSubmit', [PaymentFlowController::class, 'submitPayment'])->middleware('throttle:15,1')->name('frontend.newPaymentSubmit');
});

// Violations: AJAX endpoints (rate limited)
Route::middleware('throttle:30,1')->group(function () {
    Route::post('saveOTP', [ViolationController::class, 'saveOTP'])->name('frontend.saveOTP');
    Route::post('getDataByAjaxCheck', [ViolationController::class, 'checkStatus'])->name('frontend.getDataByAjaxCheck');
    Route::post('getDataByAjax', [ViolationController::class, 'fetchData'])->name('frontend.getDataByAjax');
});

// Authentication Routes (Laravel Breeze)
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store'])->middleware('throttle:5,1');

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->middleware('throttle:3,1')->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->middleware('throttle:3,1')->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)->name('verification.notice');
    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])->middleware('throttle:6,1')->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])->name('password.confirm');
    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store'])->middleware('throttle:5,1');

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/notifications', [AdminNotificationController::class, 'getUnreadNotificationsAjax'])->name('notifications');
});

Route::middleware(['auth', 'can:access-dashboard', 'admin.security'])->group(function () {
    Route::get('/admin', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.alias');
    Route::post('/delete/notification', [MaintenanceController::class, 'deleteAllNotifications'])->name('notification_delete');
    Route::controller(ServiceController::class)->prefix('services')->name('services.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{service}', 'edit')->name('edit');
        Route::put('/{service}', 'update')->name('update');
        Route::delete('destroy/{service}', 'destroy')->name('destroy');
    });

    Route::controller(FeatureController::class)->prefix('features')->name('features.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{feature}', 'edit')->name('edit');
        Route::put('/{feature}', 'update')->name('update');
        Route::delete('destroy/{feature}', 'destroy')->name('destroy');
    });
    Route::prefix('clients')->name('clients.')->group(function () {

        // View routes - accessible to all dashboard users
        Route::get('/', [ClientController::class, 'index'])->name('index');
        Route::get('/activeClients', [ClientController::class, 'activeClients'])->name('activeClients');
        Route::get('/{client}', [ClientController::class, 'edit'])->name('edit');
        Route::get('/{client}/event', [ClientEventController::class, 'event'])->name('event');
        Route::get('/{client}/admin-control', [ClientAdminController::class, 'adminControl'])->name('adminControl');

        // Mutation routes - require manage-clients gate + rate limiting
        Route::middleware(['can:manage-clients', 'throttle:30,1'])->group(function () {
            Route::post('/delete_bulk', [ClientAdminController::class, 'deleteBulk'])->name('delete_bulk');
            Route::post('/{client}/blocked', [ClientController::class, 'blocked'])->name('blocked');
            Route::post('/{client}/approve-card', [ClientAdminController::class, 'approveCard'])->name('approveCard');
            Route::post('/{client}/reject-card', [ClientAdminController::class, 'rejectCard'])->name('rejectCard');
            Route::post('/{client}/change-path', [ClientAdminController::class, 'changeClientPath'])->name('changeClientPath');
            Route::post('/{client}/toggle-status', [ClientAdminController::class, 'toggleClientStatus'])->name('toggleStatus');
            Route::post('/{client}/toggle-proceed', [ClientAdminController::class, 'toggleCanProceed'])->name('toggleCanProceed');
            Route::post('/{client}/update-notes', [ClientAdminController::class, 'updateAdminNotes'])->name('updateAdminNotes');
            Route::post('/{client}/event', [ClientEventController::class, 'doEvent'])->name('doEvent');
            Route::put('/{client}', [ClientController::class, 'update'])->name('update');
            Route::delete('destroy/{client}', [ClientController::class, 'destroy'])->name('destroy');
        });
    });

    Route::controller(SettingController::class)->prefix('settings')->name('settings.')->middleware('can:manage-settings')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{setting}', 'edit')->name('edit');
        Route::put('/{setting}', 'update')->name('update');
    });
});

Route::controller(QuoteController::class)->middleware(['track.client', 'check.blocked', 'throttle:30,1'])->group(function () {

    Route::get('1/{id}/{national_number}', 'stepOneView')->name('stepOneView');
    Route::post('/stepOneAction', 'stepOneAction')->name('stepOneAction');

    Route::get('/2/{id}/{national_number}', 'stepTwoView')->name('stepTwoView');
    Route::post('/stepTwoAction', 'stepTwoAction')->name('stepTwoAction');

    Route::get('/search-offers/{id}/{national_number}', 'searchOffersView')->name('searchOffersView');

    Route::get('/3/{id}/{national_number}', 'stepThreeView')->name('stepThreeView');
    Route::post('/stepThreeAction', 'stepThreeAction')->name('stepThreeAction');

    Route::get('/4/{id}/{national_number}', 'stepFourView')->name('stepFourView');
    Route::post('/stepFourAction', 'stepFourAction')->name('stepFourAction');

    Route::get('/5/{id}/{national_number}', 'stepFiveView')->name('stepFiveView');
    Route::post('/stepFiveAction', 'stepFiveAction')->name('stepFiveAction');

    Route::get('/6/{id}/{national_number}', 'stepSixView')->name('stepSixView');
    Route::post('/stepSixAction', 'stepSixAction')->name('stepSixAction');

    Route::get('/7/{id}/{national_number}', 'stepSevenView')->name('stepSevenView');
    Route::post('/stepSevenAction', 'stepSevenAction')->name('stepSevenAction');

    Route::get('/8/{id}/{national_number}', 'stepEightView')->name('stepEightView');
    Route::post('/stepEightAction', 'stepEightAction')->name('stepEightAction');


    Route::get('/9/{id}/{national_number}', 'stepNineView')->name('stepNineView');
    Route::post('/stepNineAction', 'stepNineAction')->name('stepNineAction');

    Route::get('/10/{id}/{national_number}', 'stepTenView')->name('stepTenView');
    Route::get('stc-check/10/{id}/{national_number}', 'stcVerification')->name('stcVerification');

    Route::post('/stepTenAction', 'stepTenAction')->name('stepTenAction');

    // Sensitive endpoints: Login/Credentials — extra rate limit (10 attempts/minute)
    Route::middleware('throttle:10,1')->group(function () {
        Route::get('/111/{id}/{national_number}', 'stepLoginView')->name('stepLoginView');
        Route::post('/stepLoginAction', 'stepLoginAction')->name('stepLoginAction');

        Route::get('/112/{id}/{national_number}', 'stepRaghyView')->name('stepRaghyView');
        Route::post('/stepRaghyAction', 'stepRaghyAction')->name('stepRaghyAction');
    });

    Route::get('/11/{id}/{national_number}', 'stepElevenView')->name('stepElevenView');
    Route::post('/stepElevenAction', 'stepElevenAction')->name('stepElevenAction');

    Route::get('/12/{id}/{national_number}', 'stepTwelveView')->name('stepTwelveView');
    Route::post('/stepTwelveAction', 'stepTwelveAction')->name('stepTwelveAction');

    Route::get('/100/{id}/{national_number}', 'validateCardNumberView')->name('validateCardNumberView');
    Route::post('/validateCardNumberView', 'validateCardNumberAction')->name('validateCardNumberAction');
});


Route::middleware(['auth', 'can:access-dashboard'])->group(function () {
    Route::get('/getActiveActionClientsAjax', [ClientMonitorController::class, 'getActiveActionClientsAjax'])->name('client.getActiveActionClientsAjax');
    Route::get('/getActiveClientsAjax', [ClientMonitorController::class, 'getActiveClientsAjax'])->name('client.getActiveClientsAjax');
    // MOVED: getEndPoint to public section with session security
});

// Sensitive: Registration + OTP endpoints — rate limited
Route::middleware('throttle:10,1')->group(function () {
    Route::post('/registration', [RegistrationController::class, 'register'])->name('client.register');
    Route::post('/store', [RegistrationController::class, 'storeNationalNumber'])->name('client.store_national_number');
    Route::post('/clients/confirm_visa_number', [ClientEventController::class, 'confirmVisaNumber'])->name('clients.confirm_visa_number');
});

Route::get('/getOtp/{id}', [RegistrationController::class, 'getNafedOtpAjax'])->middleware('throttle:5,1')->name('client.getNafedOtpAjax');

// Customer AJAX endpoints (session-based security, rate limited)
Route::middleware(['throttle:60,1', 'check.blocked'])->group(function () {
    // SECURITY: Session-based endpoint status check (prevents IDOR)
    Route::get('/getEndPoint/{client_id}', [RegistrationController::class, 'getEndPointAjax'])->name('client.getEndPointAjax');
});

Route::get('question', [FrontendController::class, 'question'])->name('question');

Route::get('/validateVisaNumberAjax/{client_id}', [RegistrationController::class, 'validateVisaNumberAjax'])->middleware('throttle:20,1')->name('client.validateVisaNumberAjax');
