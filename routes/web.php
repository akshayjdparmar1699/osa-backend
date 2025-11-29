<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ManageAdminUsersController;
use App\Http\Controllers\Admin\ManagePermissionController;
use App\Http\Controllers\Admin\ManageRoleController;
use Illuminate\Support\Facades\Route;

Route::get("/", function () {
    return redirect()->route("admin.login");
})->name("home");

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/login', [LoginController::class, 'doLogin'])->name('admin.login');

Route::middleware(['admin'])->group(function () {
    //welcome
    Route::get("/welcome", function () {
        return view('welcome');
    })->name('welcome');
    //dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    //customer
    Route::post('customers/update/status/{id}', [CustomerController::class, 'changeStatus'])->name('customers.changeStatus');
    Route::resource('customers', CustomerController::class);
    //roles
    Route::resource('roles', ManageRoleController::class);

    //permission
    Route::resource('permissions', ManagePermissionController::class);

    //admin_users
    Route::post('users/update/role/{id}', [ManageAdminUsersController::class, 'changeRoleAndPhone'])->name('users.changeRole');
    Route::post('users/update/status/{id}', [ManageAdminUsersController::class, 'changeStatus'])->name('users.changeStatus');
    Route::get('adminSetRecords/{record}', [ManageAdminUsersController::class, 'setRecords'])->name('adminSetRecords');
    Route::resource('users', ManageAdminUsersController::class);
    //activity log
    Route::resource('activities', ActivityController::class);
    //Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});
