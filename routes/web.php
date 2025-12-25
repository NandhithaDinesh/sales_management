<?php

use App\Http\Controllers\Authentication;
use App\Http\Controllers\Products;
use App\Http\Controllers\Roles;
use App\Http\Controllers\Sales;
use App\Http\Controllers\Units;
use App\Http\Controllers\Users;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/register', [Authentication::class, 'register'])->name('register');
Route::post('/register', [Authentication::class, 'registerPost'])->name('register.post');
Route::get('/', [Authentication::class, 'login'])->name('login');
Route::post('/login', [Authentication::class, 'loginPost'])->name('login.post');
Route::middleware('auth')->group(function () {

    Route::get('/logout', [Authentication::class, 'logout'])->name('logout');
    Route::prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/dashboard', [Authentication::class, 'adminDashboard'])->name('dashboard');
            Route::get('/profile', [Authentication::class, 'profile'])->name('profile');
            Route::post('/profile', [Authentication::class, 'update'])->name('profile.update');
            Route::resource('/roles', Roles::class);
            Route::resource('/users', Users::class);
            Route::resource('/units', Units::class);
            Route::resource('/products', Products::class);
            Route::resource('/sales', Sales::class);
            Route::get('/get-states/{country}', [Authentication::class, 'getStates'])->name('getStates');
            Route::get('/get-cities/{state}', [Authentication::class, 'getCities'])->name('getCities');
            Route::get('/get-units/{id}', [Sales::class, 'getUnits'])->name('sales.getUnits');
        });
});
