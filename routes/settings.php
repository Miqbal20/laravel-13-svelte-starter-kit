<?php

use App\Http\Controllers\Settings\ActivityController;
use App\Http\Controllers\Settings\BlockedIpController;
use App\Http\Controllers\Settings\GeneralController;
use App\Http\Controllers\Settings\ProfileController;
use App\Http\Controllers\Settings\SecurityController;
use Illuminate\Auth\Middleware\RequirePassword;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', '/settings/general');

    Route::get('settings/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('settings/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('settings/general', [GeneralController::class, 'edit'])->name('general.edit');
    // POST rather than PATCH, because the logo is a file upload.
    Route::post('settings/general', [GeneralController::class, 'update'])->name('general.update');

    Route::delete('settings/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('settings/security', [SecurityController::class, 'edit'])
        ->middleware(RequirePassword::class)
        ->name('security.edit');

    Route::put('settings/password', [SecurityController::class, 'update'])
        ->middleware('throttle:6,1')
        ->name('user-password.update');

    Route::middleware(RequirePassword::class)->group(function () {
        Route::get('settings/activity', [ActivityController::class, 'index'])->name('activity.index');
        Route::post('settings/blocked-ips', [BlockedIpController::class, 'store'])->name('blocked-ips.store');
        Route::delete('settings/blocked-ips/{blockedIp}', [BlockedIpController::class, 'destroy'])->name('blocked-ips.destroy');
    });

    Route::inertia('settings/appearance', 'settings/Appearance')->name('appearance.edit');
});
