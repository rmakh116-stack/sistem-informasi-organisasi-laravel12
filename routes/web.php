<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KasController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ManagementController;
use App\Http\Controllers\Admin\RbacController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman utama
Route::redirect('/', '/login');

// Tautan PDF sementara yang dibagikan melalui WhatsApp.
Route::get('/reports/kas/pdf', [KasController::class, 'exportPdf'])
    ->middleware('signed')
    ->name('kas.report.pdf');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Export PDF for dashboard summary
Route::get('/dashboard/export/pdf', [DashboardController::class, 'exportPdf'])
    ->middleware(['auth', 'verified', 'permission:export reports'])
    ->name('dashboard.export.pdf');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)->name('verification.notice');
    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])->name('password.confirm');
    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);
    Route::put('password', [PasswordController::class, 'update'])->name('password.update');
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Main Application Modules
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Kas (Finance)
    Route::prefix('kas')->name('kas.')->group(function () {
        Route::get('/', [KasController::class, 'index'])->name('index');
        Route::middleware(['permission:manage cash'])->group(function () {
            Route::get('/create', [KasController::class, 'create'])->name('create');
            Route::post('/', [KasController::class, 'store'])->name('store');
            Route::patch('/{transaction}', [KasController::class, 'update'])->name('update.patch');
            Route::put('/{transaction}', [KasController::class, 'update'])->name('update');
            Route::delete('/{transaction}', [KasController::class, 'destroy'])->name('destroy');
            Route::get('/export/pdf', [KasController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/export/excel', [KasController::class, 'exportExcel'])->name('export.excel');
            Route::post('/send-wa', [KasController::class, 'sendWaReport'])->name('send.wa');
            Route::get('/share-wa', [KasController::class, 'shareWaReport'])->name('share.wa');
            Route::get('/get-wa-groups', [KasController::class, 'getWaGroups'])->name('get.wa.groups');
        });
        Route::get('/suggest', [KasController::class, 'suggestCategory'])->name('suggest');
    });

    // Members (Anggota)
    Route::prefix('members')->name('members.')->group(function () {
        Route::get('/', [MemberController::class, 'index'])->name('index');
        Route::middleware(['permission:manage members'])->group(function () {
            Route::get('/create', [MemberController::class, 'create'])->name('create');
            Route::post('/', [MemberController::class, 'store'])->name('store');
            Route::put('/{member}', [MemberController::class, 'update'])->name('update');
            Route::delete('/{member}', [MemberController::class, 'destroy'])->name('destroy');
            Route::get('/export/pdf', [MemberController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/export/excel', [MemberController::class, 'exportExcel'])->name('export.excel');
        });
    });

    // Management (Kepengurusan)
    Route::prefix('management')->name('management.')->group(function () {
        Route::get('/', [ManagementController::class, 'index'])->name('index');
        Route::middleware(['permission:manage members'])->group(function () {
            Route::get('/create', [ManagementController::class, 'create'])->name('create');
            Route::post('/', [ManagementController::class, 'store'])->name('store');
            Route::put('/{management}', [ManagementController::class, 'update'])->name('update');
            Route::delete('/{management}', [ManagementController::class, 'destroy'])->name('destroy');
            Route::get('/export/pdf', [ManagementController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/export/excel', [ManagementController::class, 'exportExcel'])->name('export.excel');
        });
    });

    // Admin Only (RBAC & User Registration)
    Route::middleware(['role:Super Admin'])->group(function () {
        Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
        Route::post('register', [RegisteredUserController::class, 'store']);
        Route::get('/admin/rbac', [RbacController::class, 'index'])->name('admin.rbac.index');
        Route::post('/admin/rbac/users', [RbacController::class, 'storeUser'])->name('admin.rbac.users.store');
        Route::put('/admin/rbac/users/{user}', [RbacController::class, 'updateUser'])->name('admin.rbac.users.update');
        Route::delete('/admin/rbac/users/{user}', [RbacController::class, 'destroyUser'])->name('admin.rbac.users.destroy');
    });
});
