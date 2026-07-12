<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ChildController;
use App\Http\Controllers\Api\ProgramController;
use App\Http\Controllers\Api\ExerciseController;
use App\Http\Controllers\Api\ProgressController;
use App\Http\Controllers\Api\ChecklistController;
use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\BadgeController;
use App\Http\Controllers\Api\StickerController;
use App\Http\Controllers\Api\ReminderController;
use App\Http\Controllers\Api\DevelopmentPlanController;
use App\Http\Controllers\Api\ScheduleController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\CourseEnrollmentController;
use App\Http\Controllers\Api\Admin\ExerciseController as AdminExerciseController;
use App\Http\Controllers\Api\Admin\ProgramController as AdminProgramController;
use App\Http\Controllers\Api\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Api\Admin\ChecklistController as AdminChecklistController;
use App\Http\Controllers\Api\Admin\BadgeController as AdminBadgeController;
use App\Http\Controllers\Api\Admin\UserController as AdminUserController;

// Auth
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('/auth/me', [AuthController::class, 'me'])->middleware('auth:sanctum');

// Profile
Route::put('/profile', [ProfileController::class, 'update'])->middleware('auth:sanctum');

// Children (multiple)
Route::get('/children', [ChildController::class, 'index'])->middleware('auth:sanctum');
Route::post('/children', [ChildController::class, 'store'])->middleware('auth:sanctum');
Route::get('/children/{id}', [ChildController::class, 'show'])->middleware('auth:sanctum');
Route::put('/children/{id}', [ChildController::class, 'update'])->middleware('auth:sanctum');
Route::delete('/children/{id}', [ChildController::class, 'destroy'])->middleware('auth:sanctum');
Route::post('/children/{id}/activate', [ChildController::class, 'activate'])->middleware('auth:sanctum');

// Legacy child routes (backward compat — returns active child)
Route::get('/child', function () {
    $child = auth()->user()?->activeChild;
    return $child ? response()->json($child) : response()->json(['message' => 'No child profile found'], 404);
})->middleware('auth:sanctum');

// Development Plans
Route::get('/plans/templates', [DevelopmentPlanController::class, 'templates'])->middleware('auth:sanctum');
Route::get('/plans', [DevelopmentPlanController::class, 'index'])->middleware('auth:sanctum');
Route::post('/plans', [DevelopmentPlanController::class, 'store'])->middleware('auth:sanctum');
Route::get('/plans/{id}', [DevelopmentPlanController::class, 'show'])->middleware('auth:sanctum');
Route::put('/plans/{id}', [DevelopmentPlanController::class, 'update'])->middleware('auth:sanctum');
Route::delete('/plans/{id}', [DevelopmentPlanController::class, 'destroy'])->middleware('auth:sanctum');
Route::post('/plans/{id}/days/{dayId}/complete', [DevelopmentPlanController::class, 'markDayComplete'])->middleware('auth:sanctum');
Route::post('/plans/{id}/days/{dayId}/exercises/{exId}/complete', [DevelopmentPlanController::class, 'markExerciseComplete'])->middleware('auth:sanctum');
Route::get('/plans/{id}/progress', [DevelopmentPlanController::class, 'progress'])->middleware('auth:sanctum');

// Programs
Route::get('/programs', [ProgramController::class, 'index'])->middleware('auth:sanctum');
Route::get('/programs/{id}', [ProgramController::class, 'show'])->middleware('auth:sanctum');

// Exercises
Route::get('/exercises', [ExerciseController::class, 'index'])->middleware('auth:sanctum');
Route::get('/exercises/{id}', [ExerciseController::class, 'show'])->middleware('auth:sanctum');
Route::post('/exercises/{id}/log', [ExerciseController::class, 'log'])->middleware('auth:sanctum');

// Progress
Route::get('/progress', [ProgressController::class, 'index'])->middleware('auth:sanctum');
Route::get('/progress/calendar', [ProgressController::class, 'calendar'])->middleware('auth:sanctum');

// Checklists
Route::get('/checklists', [ChecklistController::class, 'index'])->middleware('auth:sanctum');
Route::post('/checklists/{itemId}/toggle', [ChecklistController::class, 'toggle'])->middleware('auth:sanctum');

// Articles
Route::get('/articles', [ArticleController::class, 'index'])->middleware('auth:sanctum');
Route::get('/articles/{id}', [ArticleController::class, 'show'])->middleware('auth:sanctum');

// Badges & Stickers
Route::get('/badges', [BadgeController::class, 'index'])->middleware('auth:sanctum');
Route::get('/stickers', [StickerController::class, 'index'])->middleware('auth:sanctum');

// Reminders
Route::get('/reminders', [ReminderController::class, 'index'])->middleware('auth:sanctum');
Route::post('/reminders', [ReminderController::class, 'store'])->middleware('auth:sanctum');
Route::put('/reminders/{id}', [ReminderController::class, 'update'])->middleware('auth:sanctum');
Route::delete('/reminders/{id}', [ReminderController::class, 'destroy'])->middleware('auth:sanctum');
Route::post('/reminders/{id}/toggle', [ReminderController::class, 'toggle'])->middleware('auth:sanctum');

// Schedule (Calendar)
Route::get('/schedule', [ScheduleController::class, 'index'])->middleware('auth:sanctum');
Route::post('/schedule', [ScheduleController::class, 'store'])->middleware('auth:sanctum');
Route::put('/schedule/{id}', [ScheduleController::class, 'update'])->middleware('auth:sanctum');
Route::delete('/schedule/{id}', [ScheduleController::class, 'destroy'])->middleware('auth:sanctum');
Route::post('/schedule/{id}/complete', [ScheduleController::class, 'complete'])->middleware('auth:sanctum');

// Courses
Route::get('/courses', [CourseController::class, 'index'])->middleware('auth:sanctum');
Route::get('/courses/my', [CourseController::class, 'myCourses'])->middleware('auth:sanctum');
Route::get('/courses/{id}', [CourseController::class, 'show'])->middleware('auth:sanctum');
Route::post('/courses', [CourseController::class, 'store'])->middleware('auth:sanctum');
Route::put('/courses/{id}', [CourseController::class, 'update'])->middleware('auth:sanctum');
Route::delete('/courses/{id}', [CourseController::class, 'destroy'])->middleware('auth:sanctum');
Route::post('/courses/{courseId}/modules', [CourseController::class, 'addModule'])->middleware('auth:sanctum');
Route::delete('/courses/{courseId}/modules/{moduleId}', [CourseController::class, 'destroyModule'])->middleware('auth:sanctum');

// Course Enrollments
Route::get('/enrollments', [CourseEnrollmentController::class, 'index'])->middleware('auth:sanctum');
Route::post('/enrollments', [CourseEnrollmentController::class, 'enroll'])->middleware('auth:sanctum');
Route::get('/enrollments/{id}', [CourseEnrollmentController::class, 'show'])->middleware('auth:sanctum');
Route::put('/enrollments/{id}/status', [CourseEnrollmentController::class, 'updateStatus'])->middleware('auth:sanctum');
Route::post('/enrollments/{enrollmentId}/modules/{moduleId}/start', [CourseEnrollmentController::class, 'startModule'])->middleware('auth:sanctum');
Route::post('/enrollments/{enrollmentId}/modules/{moduleId}/complete', [CourseEnrollmentController::class, 'completeModule'])->middleware('auth:sanctum');

// Admin
Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {
    Route::apiResource('exercises', AdminExerciseController::class);
    Route::apiResource('programs', AdminProgramController::class);
    Route::apiResource('articles', AdminArticleController::class);
    Route::apiResource('checklists', AdminChecklistController::class);
    Route::apiResource('badges', AdminBadgeController::class);
    Route::get('users', [AdminUserController::class, 'index']);
    Route::post('users/{id}/toggle-admin', [AdminUserController::class, 'toggleAdmin']);
});
