<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\WorkoutMasterController;
use App\Http\Controllers\Admin\NotificationMasterController;
use App\Http\Controllers\Admin\NotificationMessageController;
use App\Http\Controllers\Admin\NotificationTypeController;
use App\Http\Controllers\Admin\GoalController;
use App\Http\Controllers\Admin\CoachController;
use App\Http\Controllers\Admin\SubscriptionPlanController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\TrainerController;
use App\Http\Controllers\Admin\AdminCoachAssignController;
use App\Http\Controllers\Admin\FoodPlanController;
use App\Http\Controllers\Admin\UserAssignedPlanController;



use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/password/reset/{token}', function ($token) {
    return response()->json(['token' => $token, 'message' => 'Password reset endpoint']);
})->name('password.reset');

Route::get('/', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('root.login');

Route::get('/ui/components', function () {
    return view('layouts.component-showcase');
})->name('ui.components');

Route::get('/ui/dashboard', function () {
    return view('layouts.dashboard-showcase');
})->name('ui.dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');

    Route::get('/admin/overview', [DashboardController::class, 'index'])
        ->middleware('role:1')
        ->name('admin.overview');

    Route::get('/trainer/overview', [DashboardController::class, 'index'])
        ->middleware('role:3')
        ->name('trainer.overview');

    Route::get('/customer/overview', [DashboardController::class, 'index'])
        ->middleware('role:2')
        ->name('customer.overview');
});

Route::prefix('admin')
    ->middleware(['auth', 'role:1'])
    ->name('admin.')
    ->group(function () {
        // Management
        Route::resource('users', UserController::class);
        Route::resource('trainers', TrainerController::class)->except(['edit', 'update']);
        Route::resource('payments', PaymentController::class);

        // Plans & Memberships
        Route::resource('subscription-plans', SubscriptionPlanController::class)->except(['show']);

        // Master Data
        Route::resource('workout-masters', WorkoutMasterController::class)->except(['show']);
        Route::resource('food-plans', FoodPlanController::class)->except(['show']);
        Route::resource('notification-types', NotificationTypeController::class)->except(['show']);
        Route::resource('notification-masters', NotificationMasterController::class)->except(['show']);
        Route::resource('notification-messages', NotificationMessageController::class)->except(['show']);
        Route::resource('goals', GoalController::class)->except(['show']);
        Route::resource('coaches', CoachController::class);
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::get('/assign-coach', [AdminCoachAssignController::class, 'index'])
        ->name('assign-coach');

        Route::post('/assign-coach', [AdminCoachAssignController::class, 'store'])
       ->name('assign-coach.store');
        Route::get('/user-plans', [UserAssignedPlanController::class, 'index'])
        ->name('user-plans.index');
        Route::get('/user-plans/{id}', [UserAssignedPlanController::class, 'show'])
            ->name('user-plans.show');
        // Admin profile (view + change password)
        Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile');
        Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.updatePassword');
        
    });

require __DIR__.'/auth.php';

