<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\RolesAndPermissionsController;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/home', function () {
//     return view('authenticated.home');
// })->middleware(['auth'])->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::get('/users', [UsersController::class, 'index'])->name('users');
    Route::get('/users/create', [UsersController::class, 'create'])->name('users.create');
    Route::post('/users/store', [UsersController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/show', [UsersController::class, 'show'])->name('users.show');
    Route::get('/users/{id}/edit', [UsersController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UsersController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UsersController::class, 'destroy'])->name('users.destroy');

    Route::get('/rolesandpermissions', [RolesAndPermissionsController::class, 'index'])->name('rolesandpermissions');
    Route::get('/rolesandpermissions/create', [RolesAndPermissionsController::class, 'create'])->name('rolesandpermissions.create');
    Route::post('/rolesandpermissions/store', [RolesAndPermissionsController::class, 'store'])->name('rolesandpermissions.store');
    Route::get('/rolesandpermissions/{id}/show', [RolesAndPermissionsController::class, 'show'])->name('rolesandpermissions.show');
    Route::get('/rolesandpermissions/{id}/edit', [RolesAndPermissionsController::class, 'edit'])->name('rolesandpermissions.edit');
    Route::put('/rolesandpermissions/{id}', [RolesAndPermissionsController::class, 'update'])->name('rolesandpermissions.update');
    Route::delete('/rolesandpermissions/{id}', [RolesAndPermissionsController::class, 'destroy'])->name('rolesandpermissions.destroy');
});

