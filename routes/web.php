<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\LecturerController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ProfileController;

Route::get('/', [HomeController::class, 'index']);
Route::get('/students', [StudentController::class, 'index']);
Route::get('/lecturers', [LecturerController::class, 'index']);
Route::get('/courses', [CourseController::class, 'index']);
Route::get('/course/{id}', [CourseController::class, 'show'])->name('course.detail');
Route::get('/student/{name?}', fn($name='Guest') => "Hello ".$name);
Route::get('/profile', [ProfileController::class, 'index']);
Route::get('/articles', [ArticleController::class, 'index']);
Route::get('/articles/{slug}', [ArticleController::class, 'show']);

Route::prefix('admin')->group(function () {
    Route::get('/dashboard', fn() => view('admin.dashboard'));
});

Route::fallback(fn() => response()->view('errors.404',[],404));