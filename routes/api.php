<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\CoachController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\SubscriptionPlanController;
use App\Http\Controllers\Api\UserDetailController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\FoodPlanController;
use App\Http\Controllers\Api\WorkoutMasterController;
use App\Http\Controllers\Api\UserAssignedPlanController;
use App\Http\Controllers\Api\GoalController;
use App\Http\Controllers\Api\DashboardController;









Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::apiResource('coaches', CoachController::class);
Route::get('/subscription-plans/active', [SubscriptionPlanController::class, 'activePlans']);


Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [UserController::class, 'profile']);
    Route::put('/user/update', [UserController::class, 'update']);
    Route::post('/client/profile/update', [ProfileController::class, 'updateClient']);
    Route::post('/coach/profile/update', [ProfileController::class, 'updateCoach']);
    Route::get('/profile', [ProfileController::class, 'getProfile']); 
    Route::post('/assign-plan', [SubscriptionPlanController::class, 'assignPlan']);
    Route::post('/user-details', [UserDetailController::class, 'storeOrUpdate']);
    Route::get('/user-details', [UserDetailController::class, 'show']);
    Route::post('/payment/create', [PaymentController::class, 'makePayment']);
    Route::post('/payment/update-status', [PaymentController::class, 'updatePaymentStatus']);
    Route::get('/my-payments', [PaymentController::class, 'myPayments']);
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead']);
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::get('/food-plans', [FoodPlanController::class, 'index']);
    Route::get('/food-plans/{id}', [FoodPlanController::class, 'show']);
    Route::get('/workouts', [WorkoutMasterController::class, 'index']);
    Route::get('/workouts/{id}', [WorkoutMasterController::class, 'show']);
    Route::get('/coach/users', [CoachController::class, 'getCoachUsers']);
    Route::get('/coach/clients', [CoachController::class, 'clients']);
    Route::post('/assign-masterplan', [UserAssignedPlanController::class, 'assignMasterPlan']);
    Route::get('/user-plans ', [UserAssignedPlanController::class, 'userPlans']);
    Route::get('/coach-plans', [UserAssignedPlanController::class, 'coachPlans']);
    Route::post('/plan-complete/{id}', [UserAssignedPlanController::class, 'markCompleted']);
    Route::get('/goals', [GoalController::class, 'index']);
    Route::post('/assign-goal', [GoalController::class, 'assignGoal']);
    Route::get('/dashboard', [DashboardController::class, 'index']);


    
    });
    
    
