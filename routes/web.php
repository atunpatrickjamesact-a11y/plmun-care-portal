<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/student/dashboard', function () {
        abort_unless(auth()->user()->role === 'student', 403);
        return view('student.dashboard');
    })->name('student.dashboard');

    Route::get('/reports/create', [ReportController::class, 'create'])
        ->name('reports.create');

    Route::post('/reports', [ReportController::class, 'store'])
        ->name('reports.store');

    Route::get('/my-reports', [ReportController::class, 'mine'])
        ->name('reports.mine');

    Route::get('/reports/{report}', [ReportController::class, 'show'])
        ->name('reports.show');

    Route::middleware('admin')->group(function () {

        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        Route::get('/admin/reports', [ReportController::class, 'index'])
            ->name('admin.reports');

        Route::patch('/admin/reports/{report}', [ReportController::class, 'update'])
            ->name('admin.reports.update');

    });
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports');

    Route::get('/reports/{id}/edit', [ReportController::class, 'edit'])
        ->name('reports.edit');

    Route::put('/reports/{id}', [ReportController::class, 'update'])
        ->name('reports.update');

    Route::delete('/reports/{id}', [ReportController::class, 'destroy'])
        ->name('reports.destroy');

});

});