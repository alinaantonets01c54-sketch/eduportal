<?php

use App\Http\Controllers\Admin\AboutController as AdminAboutController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\StatisticsController;
use App\Http\Controllers\AppealController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskDataController;
use Illuminate\Support\Facades\Route;

// Публічна частина EduPortal
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/resources', [HomeController::class, 'resources'])->name('resources');
Route::get('/contacts', [ContactController::class, 'show'])->name('contacts');
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');

// Автентифікація
Route::middleware('guest')->group(function () {
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1');
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
});
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')->name('logout');

// Слухач: заявки, кабінет, звернення
Route::middleware('auth')->group(function () {
    Route::post('/courses/{course}/enrollment', [EnrollmentController::class, 'store'])
        ->name('enrollments.store');
    Route::delete('/courses/{course}/enrollment', [EnrollmentController::class, 'destroy'])
        ->name('enrollments.destroy');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/contacts', [ContactController::class, 'store'])
        ->middleware('throttle:10,1')->name('contacts.store');
    Route::get('/appeals/{appeal}', [AppealController::class, 'show'])->name('appeals.show');
});

// Адміністративна панель
Route::middleware(['auth', 'can:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [StatisticsController::class, 'dashboard'])->name('index');
    Route::resource('courses', AdminCourseController::class);
    Route::get('/statistics', [StatisticsController::class, 'index'])->name('statistics');
    Route::get('/courses/{course}/enrollments', [StatisticsController::class, 'courseEnrollments'])
        ->name('courses.enrollments');
    Route::get('/about', [AdminAboutController::class, 'edit'])->name('about.edit');
    Route::put('/about', [AdminAboutController::class, 'update'])->name('about.update');
});

// ПР 3-10, 3-11: план підготовки кураторки (асинхронна взаємодія)
Route::middleware(['auth', 'can:admin'])->group(function () {
    Route::view('/planner', 'tasks')->name('planner');
    Route::get('/tasks', [TaskController::class, 'index']);
    Route::post('/tasks', [TaskController::class, 'store']);

    Route::view('/planner/data', 'tasks-data')->name('planner.data');
    Route::get('/tasks/data', [TaskDataController::class, 'index']);
    Route::post('/tasks/data', [TaskDataController::class, 'store']);
});

// ПР 3-17: навчальний полігон OWASP (лише локально)
if (app()->environment(['local', 'testing'])) {
    require __DIR__.'/lab.php';
}
