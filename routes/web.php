<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\SubadminController;
use App\Http\Controllers\Admin\ManagerController;
use App\Http\Controllers\Admin\EmployeeController;

// Route::get('', function () {
//     return view('welcome');
// });

Route::get('/', [UserAuthController::class, 'showLoginForm'])->name('user.login');


Route::prefix('admin')->group(function () {
    Route::get('login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
});
// Superadmin + Subadmin Panel (Admin Guard)
Route::middleware(['auth:admin'])->prefix('admin')->group(function () {

    // Dashboard
    Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');


    Route::prefix('leaderboard')->group(function () {
        // Employees Leaderboard
        Route::get('employees', [\App\Http\Controllers\Admin\LeaderboardController::class, 'employees'])
            ->name('admin.leaderboard.employees');
        // Managers Leaderboard
        Route::get('managers', [\App\Http\Controllers\Admin\LeaderboardController::class, 'managers'])
            ->name('admin.leaderboard.managers');
    });

    // Logout
    Route::post('logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    // Subadmin-specific routes with permission checks
    Route::middleware('check.permission:manage_managers')->group(function () {
        Route::get('managers', [ManagerController::class, 'index'])->name('admin.managers.index');
        Route::get('managers/create', [ManagerController::class, 'create'])->name('admin.managers.create');
        Route::post('managers/store', [ManagerController::class, 'store'])->name('admin.managers.store');
        Route::get('managers/{id}/edit', [ManagerController::class, 'edit'])->name('admin.managers.edit');
        Route::put('managers/{id}', [ManagerController::class, 'update'])->name('admin.managers.update');
        Route::delete('managers/{id}', [ManagerController::class, 'destroy'])->name('admin.managers.destroy');


        Route::put('managers/{id}/toggle-status', [ManagerController::class, 'toggleStatus'])->name('admin.managers.toggleStatus');

        Route::get('managers/export', [ManagerController::class, 'export'])->name('admin.managers.export');

        Route::get('managers/{id}', [ManagerController::class, 'show'])
    ->name('admin.managers.show');
    });

    Route::middleware('check.permission:manage_employees')->group(function () {
        Route::get('employees', [EmployeeController::class, 'index'])->name('admin.employees.index');
        Route::get('employees/create', [EmployeeController::class, 'create'])->name('admin.employees.create');
        Route::post('employees', [EmployeeController::class, 'store'])->name('admin.employees.store');
        Route::get('employees/{id}/edit', [EmployeeController::class, 'edit'])->name('admin.employees.edit');
        Route::put('employees/{id}', [EmployeeController::class, 'update'])->name('admin.employees.update');
        Route::delete('employees/{id}', [EmployeeController::class, 'destroy'])->name('admin.employees.destroy');

        Route::get('employees/export', [EmployeeController::class, 'export'])->name('admin.employees.export');
        Route::put('employees/{id}/toggle-status', [EmployeeController::class, 'toggleStatus'])->name('admin.employees.toggleStatus');

        Route::get('employees/{id}', [EmployeeController::class, 'show'])
    ->name('admin.employees.show');
    });

    // Only superadmins can manage subadmins
    Route::middleware('check.permission:manage_subadmins')->group(function () {
        Route::get('subadmins', [SubadminController::class, 'index'])->name('admin.subadmins.index');
        Route::get('subadmins/create', [SubadminController::class, 'create'])->name('admin.subadmins.create');
        Route::post('subadmins', [SubadminController::class, 'store'])->name('admin.subadmins.store');
        Route::get('subadmins/{id}/edit', [SubadminController::class, 'edit'])->name('admin.subadmins.edit');
        Route::put('subadmins/{id}', [SubadminController::class, 'update'])->name('admin.subadmins.update');
        Route::delete('subadmins/{id}', [SubadminController::class, 'destroy'])->name('admin.subadmins.destroy');
    });

    Route::middleware(['check.role_or_permission:manager,manage_tasks'])
        ->get('/tasks', [TaskController::class, 'index'])
        ->name('tasks.index.admin');


});

// User Login (Manager/Employee)
Route::prefix('user')->group(function () {

    Route::post('login', [UserAuthController::class, 'login'])->name('user.login.submit');
    Route::post('logout', [UserAuthController::class, 'logout'])->name('user.logout');


    // OTP Flow
    Route::get('verify-phone', [UserAuthController::class, 'showPhoneForm'])->name('verify.phone');
    Route::post('send-otp', [UserAuthController::class, 'sendOtp'])->name('send.otp');
    Route::get('verify-otp/{id}', [UserAuthController::class, 'showOtpForm'])->name('otp.form');
    Route::post('verify-otp', [UserAuthController::class, 'verifyOtp'])->name('otp.verify');

    // Forgot Password (only for user, not admin)
    Route::get('forgot-password', [UserAuthController::class, 'showForgotForm'])->name('user.forgot');
    Route::post('forgot-password', [UserAuthController::class, 'sendResetLink'])->name('user.forgot.send');
    Route::get('reset-password/{id}', [UserAuthController::class, 'showResetForm'])->name('user.password.reset');
    Route::post('reset-password', [UserAuthController::class, 'resetPassword'])->name('user.password.update');

    // Signup
    Route::get('register', [UserAuthController::class, 'showRegisterForm'])->name('user.register');
    Route::post('register', [UserAuthController::class, 'register'])->name('user.register.submit');
});






Route::middleware(['auth'])->group(function () {


    Route::get('/manager/dashboard', [\App\Http\Controllers\Manager\DashboardController::class, 'index'])
        ->name('manager.dashboard');

    Route::middleware(['check.role_or_permission:manager,manage_tasks,can:isManager'])->get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    // ========== Manager Routes ==========
    Route::middleware('can:isManager')->group(function () {

        Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');      // Show form
        Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');              // Create task
        Route::post('/tasks/{id}/verify', [TaskController::class, 'verifyTask'])->name('tasks.verify'); // Verify 'done' task
        Route::get('/tasks/{id}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
        Route::put('/tasks/{id}', [TaskController::class, 'update'])->name('tasks.update');
        Route::delete('/tasks/{id}', [TaskController::class, 'destroy'])->name('tasks.destroy');


        Route::get('/manager/profile', [\App\Http\Controllers\Manager\ProfileController::class, 'edit'])->name('manager.profile.edit');
        Route::post('/manager/profile', [\App\Http\Controllers\Manager\ProfileController::class, 'update'])->name('manager.profile.update');
        Route::post('/manager/change-password', [\App\Http\Controllers\Manager\ProfileController::class, 'changePassword'])->name('manager.profile.changePassword');
    });

    // ========== Employee Routes ==========
    Route::middleware('can:isEmployee')->group(function () {
        Route::get('/my-tasks', [TaskController::class, 'myTasks'])->name('tasks.my');            // Employee's own tasks
        Route::post('/tasks/{id}/update-status', [TaskController::class, 'updateStatus'])->name('tasks.updateStatus'); // Mark as done or reject
        Route::get('/employee/dashboard', [\App\Http\Controllers\Employee\DashboardController::class, 'index'])
            ->name('employee.dashboard');

        Route::get('/employee/profile', [\App\Http\Controllers\Employee\ProfileController::class, 'edit'])->name('employee.profile.edit');
        Route::post('/employee/profile', [\App\Http\Controllers\Employee\ProfileController::class, 'update'])->name('employee.profile.update');
        Route::post('/employee/change-password', [\App\Http\Controllers\Employee\ProfileController::class, 'changePassword'])->name('employee.profile.changePassword');
    });
    Route::post('/comments', [CommentController::class, 'store'])->name('comments.store');

});
