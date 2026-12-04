<?php

use App\Http\Controllers\LmsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LmsController::class, 'index'])->name('lms.index');
Route::post('/switch-role', [LmsController::class, 'switchRole'])->name('lms.switch-role');
Route::get('/courses/{slug}', [LmsController::class, 'showCourse'])->name('lms.course');
Route::get('/courses/{slug}/materials/{material}', [LmsController::class, 'showMaterial'])->name('lms.material');
Route::post('/materials/{material}/toggle-progress', [LmsController::class, 'toggleProgress'])->name('lms.material.toggle');

Route::get('/manage', [LmsController::class, 'manage'])->name('lms.manage');
Route::post('/manage/courses', [LmsController::class, 'storeCourse'])->name('lms.courses.store');
Route::post('/manage/topics', [LmsController::class, 'storeTopic'])->name('lms.topics.store');
Route::post('/manage/materials', [LmsController::class, 'storeMaterial'])->name('lms.materials.store');
