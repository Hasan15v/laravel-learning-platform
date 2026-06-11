<?php

use App\Http\Controllers\Admin\AddUser;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\UserRequest;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Admin\UserProfileController;
use App\Http\Controllers\ResetPassword;
use App\Http\Middleware\owner;

use App\Http\Controllers\ChangePassword;
use App\Http\Controllers\UserProfileController as ControllersUserProfileController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/register', [RegisterController::class, 'create'])->middleware('guest')->name('register');
Route::post('/register', [RegisterController::class, 'store'])->middleware('guest')->name('register.perform');
Route::get('/login', [LoginController::class, 'show'])->middleware('guest')->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest')->name('login.perform');
Route::get('/reset-password', [ResetPassword::class, 'show'])->middleware('guest')->name('reset-password');
Route::post('/reset-password', [ResetPassword::class, 'send'])->middleware('guest')->name('reset.perform');
Route::get('/change-password', [ChangePassword::class, 'show'])->middleware('guest')->name('change-password');
Route::post('/change-password', [ChangePassword::class, 'update'])->middleware('guest')->name('change.perform');

Route::get('/dashboard', [HomeController::class, 'index'])->name('home')->middleware('auth');

Route::group(['middleware' => 'auth'], function () {

    Route::get('/virtual-reality', [PageController::class, 'vr'])->name('virtual-reality');
    Route::get('/rtl', [PageController::class, 'rtl'])->name('rtl');
    Route::get('/profile', [UserProfileController::class, 'show'])->name('profile');
    Route::post('/profile', [UserProfileController::class, 'update'])->name('profile.update');
    Route::get('/user-management', [UserProfileController::class, 'showusermanagement'])->name('profile2');
    Route::get('/profile-static', [PageController::class, 'profile'])->name('profile-static');
    Route::get('/sign-in-static', [PageController::class, 'signin'])->name('sign-in-static');
    Route::get('/sign-up-static', [PageController::class, 'signup'])->name('sign-up-static');



    //admins
    Route::middleware('owner')->group(function(){
    Route::get('/admin/create', [AddUser::class, 'createadmin'])->name('admin.create');
	Route::get('/admin/index',[AddUser::class,'index'])->name('admin.index');
    Route::post('/admins', [AddUser::class, 'store'])->name('admin.store');
    Route::get('/admins/{id}/edit', [AddUser::class, 'FindId'])->name('admin.edit');
    Route::put('/admins/{id}', [AddUser::class, 'update'])->name('admin.update');
    Route::delete('/admins/{id}', [AddUser::class, 'destroy'])->name('admin.destroy');



    // ✅ المستخدمين — قبل /{page}
    Route::get('/users/create', [UserProfileController::class, 'createuser'])->name('users.create');
	Route::get('/users/index',[UserProfileController::class,'index'])->name('users.index');
    Route::post('/users', [UserProfileController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [UserProfileController::class, 'FindId'])->name('users.edit');
    Route::put('/users/{id}', [UserProfileController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserProfileController::class, 'destroy'])->name('delete-user');
});




    // ✅ /{page} دايماً آخر شي
    Route::get('/{page}', [PageController::class, 'index'])->name('page');

    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

});