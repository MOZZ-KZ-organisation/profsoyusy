<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AppealController;
use App\Http\Controllers\ArrivalScheduleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ChildVacationApplicationController;
use App\Http\Controllers\DiscountController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PushNotificationController;
use App\Http\Controllers\SanatoriumController;
use App\Http\Controllers\SportController;
use App\Http\Controllers\SportTypeController;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\SubdivisionController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\TouristSpotController;
use App\Http\Controllers\UserApplicationController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AdminMiddleware;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::post('/forgot-password', [AuthController::class, 'sendCode']);
Route::post('/verify-otp', [AuthController::class, 'verifyCode']);
Route::post('/device-token', [AuthController::class, 'saveDeviceToken'])
    ->middleware('auth:sanctum');

Route::post('/admin/login', [AdminController::class, 'login']);
Route::get('/stories', [StoryController::class, 'index']);
Route::get('/stories/{story}', [StoryController::class, 'show']);
Route::get('subdivisions', [SubdivisionController::class, 'index']);
Route::get('/documents/{document}/download', [DocumentController::class, 'download']); 
Route::get('/discounts/{discount}/download', [DiscountController::class, 'download']); 
Route::get('/appeals/targets', [AppealController::class, 'targets']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);
    Route::get('/user/profile', [UserController::class, 'profile']);
    Route::put('/user/profile', [UserController::class, 'updateProfile']);
	Route::delete('/user/account', [AuthController::class, 'deleteMyAccount']);

    Route::get('sport-types', [SportTypeController::class, 'index']);
    Route::get('/sports', [SportController::class, 'index']);
    // Route::get('/sports/unread-count', [SportController::class, 'unreadCount']);
    Route::get('/sports/{id}', [SportController::class, 'show'])->name('sports.show');
    Route::post('sports/{id}/like', [SportController::class, 'like'])->name('sports.like');
    Route::post('sports/{id}/unlike', [SportController::class, 'unlike'])->name('sports.unlike');
    Route::post('/sports/apply', [SportController::class, 'apply']);

    Route::get('/sanatoriums', [SanatoriumController::class, 'index']);
    Route::get('/sanatoriums/{id}', [SanatoriumController::class, 'show']);
    Route::post('/sanatoriums/apply', [SanatoriumController::class, 'apply']);

    Route::get('/tourist-spots', [TouristSpotController::class, 'index']);
    Route::get('/tourist-spots/{id}', [TouristSpotController::class, 'show']);
    Route::post('/tourist-spots/apply', [TouristSpotController::class, 'apply']);
    Route::post('/tourist-spots/apply-bayanaul', [TouristSpotController::class, 'applyBayananul']);
    Route::get('/tour-bases-bayanaul', [TouristSpotController::class, 'getBayanulBases']);

    Route::get('/tourist-spot-applications', [TouristSpotController::class, 'applications'])->name('tour.applications');
    Route::get('/tourist-spot-applications/{application}', [TouristSpotController::class, 'showApplication']);
    Route::delete('/tourist-spot-applications/{id}', [TouristSpotController::class, 'destroyApplication']);

    Route::get('/news', [NewsController::class, 'getNews']);
    Route::get('/unread-summary', [NewsController::class, 'unreadSummary']);
    Route::get('/news/{id}', [NewsController::class, 'show'])->name('news.show');
    Route::post('news/{id}/like', [NewsController::class, 'like'])->name('news.like');
    Route::post('news/{id}/unlike', [NewsController::class, 'unlike'])->name('news.unlike');
    Route::get('tags', [NewsController::class, 'getTags']);

    Route::get('/chats', [ChatController::class, 'index']);
    Route::post('/chats/start', [ChatController::class, 'startChat']);
    Route::post('/chats/{chat}/messages', [ChatController::class, 'sendMessage']);
    Route::get('/chats/{chat}/messages', [ChatController::class, 'getMessages']);

    Route::get('/user/applications', [UserController::class, 'applications']);

    Route::get('/appeals', [AppealController::class, 'index']); 
    Route::post('/appeals', [AppealController::class, 'store']);
    Route::get('/appeals/{appeal}', [AppealController::class, 'show']);

    // Route::get('/notifications', [NotificationController::class, 'index']);
    // Route::get('/notifications/appeal-responses', [NotificationController::class, 'appealResponses']);
    // Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::get('/notifications', [PushNotificationController::class, 'index']);

    Route::get('/arrival-schedules', [ArrivalScheduleController::class, 'index']);
    Route::get('/arrival-schedules/{arrivalSchedule}', [ArrivalScheduleController::class, 'show']);

    Route::post('/child-vacation-applications', [ChildVacationApplicationController::class, 'store']);
    Route::get('/surveys', [SurveyController::class, 'index']);
    Route::get('/surveys/{survey}', [SurveyController::class, 'show']);
    Route::post('/survey-results', [SurveyController::class, 'storeResult']);
    Route::get('/documents', [DocumentController::class, 'index']); 
    Route::get('/discounts', [DiscountController::class, 'index']); 
    Route::get('applications', [UserApplicationController::class, 'index']);
    Route::get('applications/{type}/{id}', [UserApplicationController::class, 'show']);
    
    Route::middleware([AdminMiddleware::class])->group(function() {
        Route::post('/stories', [StoryController::class, 'store']);
        Route::delete('/stories/{story}', [StoryController::class, 'destroy']); 

        Route::post('sport-types', [SportTypeController::class, 'store']);
        Route::delete('sport-types/{sportType}', [SportTypeController::class, 'destroy']);
        Route::post('/sports', [SportController::class, 'store']);
        Route::post('/sports/{id}/update', [SportController::class, 'update']);
        Route::delete('/sports/{id}', [SportController::class, 'destroy']);
        Route::get('/sport-applications', [SportController::class, 'applications'])->name('applications');
        Route::get('/sport-applications/{application}', [SportController::class, 'showApplication']);
        Route::delete('/sport-applications/{id}', [SportController::class, 'destroyApplication']);

        Route::post('/sanatoriums', [SanatoriumController::class, 'store']);
        Route::put('/sanatoriums/{id}', [SanatoriumController::class, 'update']);
        Route::delete('/sanatoriums/{id}', [SanatoriumController::class, 'destroy']);
        Route::get('/sanatorium-applications', [SanatoriumController::class, 'applications'])->name('san.applications');
        Route::get('/sanatorium-applications/{application}', [SanatoriumController::class, 'showApplication']);
        Route::delete('/sanatorium-applications/{id}', [SanatoriumController::class, 'destroyApplication']);

        Route::post('/tourist-spots', [TouristSpotController::class, 'store']);
        Route::put('/tourist-spots/{id}', [TouristSpotController::class, 'update']);
        Route::delete('/tourist-spots/{id}', [TouristSpotController::class, 'destroy']);

        Route::get('/admin/news', [NewsController::class, 'index']);
        Route::post('/news', [NewsController::class, 'store']);
        Route::put('/news/{id}', [NewsController::class, 'update']);
        Route::delete('/news/{id}', [NewsController::class, 'destroy']);

        Route::post('subdivisions', [SubdivisionController::class, 'store']);
        Route::put('subdivisions/{subdivision}', [SubdivisionController::class, 'update']);
        Route::delete('subdivisions/{subdivision}', [SubdivisionController::class, 'destroy']);
        
        Route::prefix('appeals')->group(function () {
            Route::post('/{appeal}/respond', [AppealController::class, 'respond']);
        });
        // Route::post('/notifications', [NotificationController::class, 'store']);
        Route::post('/arrival-schedules', [ArrivalScheduleController::class, 'store']);
        Route::put('/arrival-schedules/{arrivalSchedule}', [ArrivalScheduleController::class, 'update']);
        Route::get('/child-vacation-applications', [ChildVacationApplicationController::class, 'index']);
        Route::get('/child-vacation-applications/{application}', [ChildVacationApplicationController::class, 'showApplication']);
        
        Route::post('/surveys', [SurveyController::class, 'store']);
        Route::get('/surveys/{survey}/results', [SurveyController::class, 'indexResults']);
        Route::get('/survey-results/{result}', [SurveyController::class, 'showResults']);
        Route::post('/documents', [DocumentController::class, 'store']);
        Route::delete('/documents/{document}', [DocumentController::class, 'destroy']);
        Route::post('/discounts', [DiscountController::class, 'store']);
        Route::delete('/discounts/{discount}', [DiscountController::class, 'destroy']);
    });    
});