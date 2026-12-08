<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LmsController;
use App\Http\Controllers\PembimbingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Guest Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Home / Peserta Program
    Route::get('/', [LmsController::class, 'index'])->name('lms.index');
    Route::get('/courses/{slug}', [LmsController::class, 'showCourse'])->name('lms.course');
    Route::get('/courses/{slug}/topics/{topic}', [LmsController::class, 'showTopic'])->name('lms.topic');
    Route::post('/courses/{slug}/topics/{topic}/submit', [LmsController::class, 'submitTopicTask'])->name('lms.topic.submit');

    // Profil Biodata Dasar (Semua Role)
    Route::get('/profile', [ProfileController::class, 'index'])->name('lms.profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('lms.profile.update');

    // Admin Data Master (Peserta & Pembimbing)
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/peserta', [AdminController::class, 'peserta'])->name('peserta');
        Route::get('/pembimbing', [AdminController::class, 'pembimbing'])->name('pembimbing');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    });

    // Pembimbing (Kurikulum, Topik, Peserta, Canvas Builder)
    Route::prefix('pembimbing')->name('pembimbing.')->group(function () {
        Route::get('/kurikulum', [PembimbingController::class, 'index'])->name('kurikulum');
        Route::post('/kurikulum', [PembimbingController::class, 'storeCourse'])->name('courses.store');
        Route::get('/kurikulum/{course}', [PembimbingController::class, 'showCourse'])->name('course.show');
        Route::post('/kurikulum/{course}/topics', [PembimbingController::class, 'storeTopic'])->name('topics.store');
        Route::post('/kurikulum/{course}/students', [PembimbingController::class, 'enrollStudent'])->name('students.enroll');
        Route::delete('/kurikulum/{course}/students/{user}', [PembimbingController::class, 'removeStudent'])->name('students.remove');

        Route::get('/topik/{topic}/canvas', [PembimbingController::class, 'editTopicCanvas'])->name('topic.canvas');
        Route::post('/topik/{topic}/canvas', [PembimbingController::class, 'updateTopicCanvas'])->name('topic.canvas.update');
        Route::post('/upload-file', [PembimbingController::class, 'uploadFile'])->name('upload-file');
    });
});
