<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QrController;
use App\Http\Middleware\CheckUserType;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ScanQrController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AttendantController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardStudentController;
use App\Http\Controllers\ConfigurationController;
use App\Http\Controllers\AttendantDetailController;
use App\Http\Controllers\ProfileController;

Route::middleware(['auth', CheckUserType::class . ':1'])->group(function () {
  Route::get('/', [DashboardController::class, 'list'])->name('dashboard');

  Route::get('/configuration', [ConfigurationController::class, 'index'])->name('configuration.index');

  Route::post('/configuration/class', [ConfigurationController::class, 'storeClass'])->name('configuration.storeClass');
  Route::post('/configuration/group', [ConfigurationController::class, 'storeGroup'])->name('configuration.storeGroup');
  Route::post('/configuration/session', [ConfigurationController::class, 'storeSession'])->name('configuration.storeSession');
  Route::post('/configuration/subject', [ConfigurationController::class, 'storeSubject'])->name('configuration.storeSubject');

  Route::delete('/configuration/delete-class/{id}', [ConfigurationController::class, 'deleteClass'])->name('configuration.deleteClass');
  Route::delete('/configuration/delete-group/{id}', [ConfigurationController::class, 'deleteGroup'])->name('configuration.deleteGroup');
  Route::delete('/configuration/delete-session/{id}', [ConfigurationController::class, 'deleteSession'])->name('configuration.deleteSession');
  Route::delete('/configuration/delete-subject/{id}', [ConfigurationController::class, 'deleteSubject'])->name('configuration.deleteSubject');

  Route::put('/configuration/update-class/{id}', [ConfigurationController::class, 'updateClass'])->name('configuration.updateClass');
  Route::put('/configuration/update-group/{id}', [ConfigurationController::class, 'updateGroup'])->name('configuration.updateGroup');
  Route::put('/configuration/update-session/{id}', [ConfigurationController::class, 'updateSession'])->name('configuration.updateSession');
  Route::put('/configuration/update-subject/{id}', [ConfigurationController::class, 'updateSubject'])->name('configuration.updateSubject');

  Route::get('/students', [StudentController::class, 'index'])->name('students.index');
  Route::get('/addStudent', [StudentController::class, 'addStudent'])->name('students.add');
  Route::post('/students/store', [StudentController::class, 'storeStudent'])->name('students.store');

  Route::get('/students', [StudentController::class, 'index'])->name('students.index');
  Route::get('/students/{id}/edit', [StudentController::class, 'edit'])->name('students.edit');
  Route::put('/students/{id}', [StudentController::class, 'update'])->name('students.update');
  Route::delete('/students/{id}', [StudentController::class, 'destroy'])->name('students.destroy');

  Route::get('/qr', [QrController::class, 'index'])->name('qr.index');
  Route::post('/qr/generate', [QrController::class, 'generate'])->name('qr.generate');
  Route::post('/qr/close', [QrController::class, 'closeSession'])->name('qr.close');

  Route::get('/attendants', [AttendantController::class, 'list'])->name('attendant.list');
  Route::put('/attendant/{id}', [AttendantController::class, 'update'])->name('attendant.update');
  Route::delete('/attendant/{id}', [AttendantController::class, 'destroy'])->name('attendant.destroy');

  Route::get('/attendant-detail/{id}', [AttendantDetailController::class, 'show'])->name('attendant.detail');
  Route::put('/attendance-detail/{profileId}', [AttendantDetailController::class, 'update'])
    ->name('attendanceUserProfile.update');
});

Route::middleware(['auth', CheckUserType::class . ':2'])->group(function () {
  Route::get('/dashboardStudent', [DashboardStudentController::class, 'index'])->name('studentDashboard');
  Route::get('/scanQR', [ScanQrController::class, 'index'])->name('scanQR');

  Route::post('/scan-qr/check', [ScanQrController::class, 'check'])
    ->name('scanQr.check')
    ->middleware(['auth']);

  Route::get('/scanQR/{qr_key}', [ScanQrController::class, 'checkByRoute'])->name('scanQR.checkByRoute');
});

Route::middleware(['auth', CheckUserType::class . ':1,2'])->group(function () {
  Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
  Route::post('/profile/reset-password', [ProfileController::class, 'resetPassword'])->name('profile.resetPassword')->middleware('auth');
  Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});

Route::middleware('guest')->group(function () {
  Route::get('/login', [UserController::class, 'loginForm'])->name('login');
  Route::post('/login', [UserController::class, 'login']);
});

Route::post('/logout', function () {
  Auth::logout();
  request()->session()->invalidate();
  request()->session()->regenerateToken();
  return redirect('/login');
})->middleware('auth')->name('logout');
