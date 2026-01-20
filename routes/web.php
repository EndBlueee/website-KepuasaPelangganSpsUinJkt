<?php


use App\Http\Controllers\SurveyController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KuesionerController;
use App\Http\Controllers\Admin\RespondenController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

// Survey Routes //
Route::get('/', [SurveyController::class, 'index'])->name('welcome');
Route::post('/survey/start', [SurveyController::class, 'store'])->name('survey.store');

Route::get('/kuesioner', [SurveyController::class, 'kuesioner'])->name('survey.kuesioner');
Route::get('/survey/back', [SurveyController::class, 'backToForm'])->name('survey.back');

Route::post('/survey/submit', [SurveyController::class, 'storeQuesioner'])->name('survey.submit');
Route::get('/selesai', [SurveyController::class, 'save'])->name('save');

// Authentication Routes //
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');


Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::middleware('role:super_admin,admin_kategori')->group(function () {
        // Admin Routes //
        Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

        // Quesioner Management Routes /
        Route::get('/admin/kuesioner', [KuesionerController::class, 'index'])->name('admin.kuesioner');
        Route::get('/admin/kuesioner/create', [KuesionerController::class, 'create'])->name('admin.kuesioner.create');
        Route::post('/admin/kuesioner', [KuesionerController::class, 'store'])->name('admin.kuesioner.store');
        Route::delete('/admin/kuesioner/{kuesioner}', [KuesionerController::class, 'destroy'])->name('admin.kuesioner.destroy');
        Route::get('/admin/kuesioner/{kuesioner}/edit', [KuesionerController::class, 'edit'])->name('admin.kuesioner.edit');
        Route::put('/admin/kuesioner/{kuesioner}', [KuesionerController::class, 'update'])->name('admin.kuesioner.update');

        // Responden Management Routes //
        Route::get('/admin/responden', [RespondenController::class, 'index'])->name('admin.responden');
        Route::delete('/admin/responden/{responden}', [RespondenController::class, 'destroy'])->name('admin.responden.destroy');
        Route::get('/admin/responden/{responden}', [RespondenController::class, 'show'])->name('admin.responden.show');

        // Laporan Management Routes //
        Route::get('/admin/laporan', [LaporanController::class, 'index'])->name('admin.laporan.index');
        Route::get('/admin/laporan/export', [LaporanController::class, 'export'])->name('admin.laporan.export');

        // ManajemenUser //
        Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
        Route::get('/admin/users/{id}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
        Route::put('/admin/users/{id}', [UserController::class, 'update'])->name('admin.users.update');
    });
    Route::middleware('role:super_admin')->group(function () {

        Route::get('/admin/users/create', [UserController::class, 'create'])->name('admin.users.create');
        Route::post('/admin/users', [UserController::class, 'store'])->name('admin.users.store');

        Route::delete('/admin/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');
    });
});
