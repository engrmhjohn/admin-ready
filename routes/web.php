<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArtisanController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\Website\SettingController;

Route::redirect('/', '/login');

// Authenticated Admin / Dashboard Routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::controller(ArtisanController::class)->group(function () {
        Route::get('clear-cache', 'clearCache')->name('admin.clear-cache');
        Route::get('storage-link', 'linkStorage')->name('admin.link-storage');
        Route::post('maintenance-on', 'maintenanceOn')->name('maintenance.on');
        Route::post('maintenance-off', 'maintenanceOff')->name('maintenance.off');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });

    Route::prefix('/dashboard')->group(function () {
        // User Management
        Route::resource('/users', UserController::class)->except(['show']);
        Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::patch('/users/{user}/toggle-email-verification', [UserController::class, 'toggleEmailVerification'])->name('users.toggle-email-verification');
        Route::get('/users/trashed', [UserController::class, 'trashed'])->name('users.trashed');
        Route::put('/users/{user}/restore', [UserController::class, 'restore'])->name('users.restore');
        Route::get('/users/{user}/impersonate', [UserController::class, 'impersonate'])->name('users.impersonate');
        Route::get('/users/leave-impersonation', [UserController::class, 'leaveImpersonation'])->name('users.leave-impersonation');

        // Role & Permission Management
        Route::resource('/roles', RoleController::class);
        Route::get('/roles/{role}/permissions', [RoleController::class, 'showPermissionsForm'])->name('roles.permissions');
        Route::post('/roles/{role}/permissions', [RoleController::class, 'assignPermissions'])->name('roles.assign-permissions');
        Route::resource('/permissions', PermissionController::class);

        // Website Settings
        Route::resource('/settings', SettingController::class)->only(['index', 'update']);
    });
});

require __DIR__.'/auth.php';
