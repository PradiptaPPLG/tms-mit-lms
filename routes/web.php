<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LmsController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Guest Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Authenticated LMS Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [LmsController::class, 'index'])->name('lms.index');
    Route::get('/courses/{slug}', [LmsController::class, 'showCourse'])->name('lms.course');
    Route::get('/courses/{slug}/materials/{material}', [LmsController::class, 'showMaterial'])->name('lms.material');
    Route::post('/materials/{material}/toggle-progress', [LmsController::class, 'toggleProgress'])->name('lms.material.toggle');

    Route::get('/profile', [ProfileController::class, 'index'])->name('lms.profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('lms.profile.update');

    Route::get('/manage', [LmsController::class, 'manage'])->name('lms.manage');
    Route::get('/manage/builder', [LmsController::class, 'builder'])->name('lms.builder');
    Route::post('/manage/builder', [LmsController::class, 'storeBuilderMaterial'])->name('lms.builder.store');
    Route::get('/manage/builder/{material}/edit', [LmsController::class, 'editBuilderMaterial'])->name('lms.builder.edit');
    Route::post('/manage/builder/{material}', [LmsController::class, 'updateBuilderMaterial'])->name('lms.builder.update');
    Route::post('/manage/builder/upload-image', [LmsController::class, 'uploadBuilderImage'])->name('lms.builder.upload-image');
    Route::post('/manage/courses', [LmsController::class, 'storeCourse'])->name('lms.courses.store');
    Route::post('/manage/topics', [LmsController::class, 'storeTopic'])->name('lms.topics.store');
    Route::post('/manage/materials', [LmsController::class, 'storeMaterial'])->name('lms.materials.store');
});
