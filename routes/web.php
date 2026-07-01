<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\LoginController;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/

Route::get('/', [HotelController::class, 'home'])->name('home');

Route::get('/hotel', [HotelController::class, 'index'])->name('hotel.index');

Route::get('/detail/{id}', [HotelController::class, 'detail'])->name('hotel.detail');

Route::view('/tentang', 'tentang')->name('tentang');

Route::view('/kontak', 'kontak')->name('kontak');
/*
|--------------------------------------------------------------------------
| Login
|--------------------------------------------------------------------------
*/

Route::get('/login', [LoginController::class, 'login'])->name('login');

Route::post('/login', [LoginController::class, 'proses'])->name('login.proses');

Route::get('/logout', [LoginController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| Halaman Admin (Harus Login)
|--------------------------------------------------------------------------
*/

Route::middleware('login')->group(function () {
    Route::get('/dashboard', [HotelController::class, 'dashboard'])
    ->middleware('login')
    ->name('dashboard');
    
    Route::get('/create', [HotelController::class, 'create'])->name('hotel.create');

    Route::post('/store', [HotelController::class, 'store'])->name('hotel.store');

    Route::get('/edit/{id}', [HotelController::class, 'edit'])->name('hotel.edit');

    Route::put('/update/{id}', [HotelController::class, 'update'])->name('hotel.update');

    Route::delete('/delete/{id}', [HotelController::class, 'destroy'])->name('hotel.destroy');

    Route::get('/export-pdf', [HotelController::class, 'exportPdf'])
    ->name('hotel.pdf');

});