<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\FriendCategoryController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminUserController;

Route::get('/login', [AuthController::class,'showLogin'])->name('login');
Route::get('/register', [AuthController::class,'showRegister'])->name('register');

Route::post('/register', [AuthController::class,'register'])->name('register.post');
Route::post('/login', [AuthController::class,'login'])->name('login.post');
Route::post('/logout', [AuthController::class,'logout'])->name('logout');







#Auth::routes();
Route::middleware('auth:admin')->group(function () {
       Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index']);
});



Route::middleware('auth:admin')->prefix('admin')->group(function () {
    Route::get('/users', [UserController::class,'index'])->name('admin.users');
    Route::get('/users/toggle/{id}', [UserController::class,'toggle'])->name('admin.users.toggle');
    Route::get('/categories',[FriendCategoryController::class,'index']);
    Route::post('/categories',[FriendCategoryController::class,'store']);
    Route::post('/categories/delete/{id}',[FriendCategoryController::class,'destroy'])->name('admin.categories.delete');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::prefix('admin')->group(function () {
    Route::get('/admin-users-list', [AdminUserController::class,'index'])->name('admin.admin_users.index');
    Route::post('/admin-users', [AdminUserController::class,'store'])->name('admin.admin_users.store');
    Route::get('/admin-users', [AdminUserController::class,'create'])->name('admin.admin_users.create');
    Route::get('/admin-users/toggle/{id}', [AdminUserController::class,'toggle'])->name('admin.admin_users.toggle');
    Route::get('/admin-users/edit/{id}', [AdminUserController::class,'edit'])->name('admin.admin_user.edit');
    Route::PUT('/admin-users/{id}', [AdminUserController::class,'update'])->name('admin.admin_user.update');
    Route::get('/admin-users/delete/{id}', [AdminUserController::class,'destroy'])->name('admin.users.delete');
    Route::resource('forms', App\Http\Controllers\Admin\FormController::class);
    Route::post('forms/{form}/toggle',[App\Http\Controllers\Admin\FormController::class, 'toggle'])->name('forms.toggle');
    Route::resource('friend-categories', App\Http\Controllers\Admin\FriendCategoryController::class);
    Route::get('friend-categories/{id}/toggle',
        [FriendCategoryController::class, 'toggle'])
        ->name('friend-categories.toggle');
    Route::resource('friend-characters', App\Http\Controllers\Admin\FriendCharactersController::class);
    Route::get('friend-characters/{id}/toggle',
        [App\Http\Controllers\Admin\FriendCharactersController::class, 'toggle'])
        ->name('friend-characters.toggle');
    Route::resource('configurations', App\Http\Controllers\Admin\ConfigurationController::class);
    Route::get('configurations/{id}/toggle',
        [App\Http\Controllers\Admin\ConfigurationController::class, 'toggle'])
        ->name('configurations.toggle');
    Route::resource('app-users', App\Http\Controllers\Admin\UserController::class);
    Route::get('app-users/{id}/toggle',
        [App\Http\Controllers\Admin\UserController::class, 'toggle'])
        ->name('app-users.toggle');
    
});
});



?>


