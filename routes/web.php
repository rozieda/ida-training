<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;

use App\Http\Controllers\admin\users\AdminUserController;

use App\Http\Controllers\admin\reports\AdminReportController;

Route::get('/', [LoginController::class , 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class , 'login'])->name('login.post');
Route::post('/logout', [LogoutController::class , 'logout'])->name('logout');

Route::middleware(['jwt.verify'])->group(function () {
    Route::get('/dashboard/admin', function () {
            return view('dashboard.admin.admin-dashboard');
        }
        )->name('dashboard.admin');

        Route::get('/dashboard/admin/users', [AdminUserController::class , 'index'])->name('admin.users.index');
        Route::post('/dashboard/admin/users', [AdminUserController::class , 'store'])->name('admin.users.store');
        Route::put('/dashboard/admin/users/{user}', [AdminUserController::class , 'update'])->name('admin.users.update');
        Route::delete('/dashboard/admin/users/{user}', [AdminUserController::class , 'destroy'])->name('admin.users.destroy');

        Route::get('/dashboard/admin/reports', [AdminReportController::class , 'index'])->name('admin.reports.index');
        Route::get('/dashboard/admin/reports/download', [AdminReportController::class , 'download'])->name('admin.reports.download');

        Route::get('/dashboard/hr', function () {
            return view('dashboard.hr.hr-js.hr-dashboard');
        }
        )->name('dashboard.hr');

        Route::get('/dashboard/employees', function () {
            return view('dashboard.employees.employess-dashboard');
        }
        )->name('dashboard.employees');
    });
