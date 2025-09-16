<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Client\AnnouncementController;
use App\Http\Controllers\Client\CoordinatorController;
use App\Http\Controllers\Client\GalleryController;
use App\Http\Controllers\Client\GraduateController;
use App\Http\Controllers\Client\InstrumentController;
use App\Http\Controllers\Client\MessageController;
use App\Http\Controllers\Client\NotificationController;
use App\Http\Controllers\Client\StudentController;
use App\Http\Controllers\Client\SurveyController;
use App\Http\Controllers\Client\UserController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect()->to('login');
});

Route::get('register/student', [RegisterController::class, 'student']);
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::prefix('client')->middleware('auth:web')->group(function () {

    Route::get('suggestions', [UserController::class, 'suggestions']);
    Route::get('settings/account', [UserController::class, 'account']);
    Route::get('settings/edit-account', [UserController::class, 'editAccount']);
    Route::resource('users', UserController::class);

    Route::get('survey/education/{id}', [SurveyController::class, 'deleteEducation']);
    Route::get('survey/exam/{id}', [SurveyController::class, 'deleteExam']);
    Route::get('survey/training/{id}', [SurveyController::class, 'deleteTraining']);
    Route::resource('survey', SurveyController::class);

    Route::get('grad-profile', [GraduateController::class, 'graduatesProfile']);
    Route::post('graduates/students', [GraduateController::class, 'students']);
    Route::post('grad-profile', [GraduateController::class, 'generateGradProfile']);
    Route::post('graduates/upload-csv', [GraduateController::class, 'uploadUser']);
    Route::resource('graduates', GraduateController::class);
    Route::resource('announcements', AnnouncementController::class);

    Route::post('students/bulk-update', [StudentController::class, 'updateStatusAll']);
    Route::get('students/update-status/{id}', [StudentController::class, 'updateStatus']);
    Route::resource('students', StudentController::class);

    Route::resource('coordinators', CoordinatorController::class);
    Route::resource('instrument', InstrumentController::class);
    Route::resource('gallery', GalleryController::class);
    Route::resource('messages', MessageController::class);
    Route::resource('notifications', NotificationController::class);

    Route::post('chart', [HomeController::class, 'generateChart']);

});