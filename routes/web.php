<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\KegiatanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::group(['prefix' => 'auth', 'as' => 'auth.'], function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/signin', [AuthController::class, 'signin'])->name('signin');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::group(['prefix' => 'berita', 'as' => 'berita.'], function () {
    Route::get('create', [BeritaController::class, 'create'])->name('create');
    Route::get('get', [BeritaController::class, 'index'])->name('get');
    Route::post('store', [BeritaController::class, 'store'])->name('store');
    Route::put('update{berita}', [BeritaController::class, 'update'])->name('update');
    Route::delete('delete{berita}', [BeritaController::class, 'delete'])->name('delete');
});

Route::group(['prefix' => 'kegiatan', 'as' => 'kegiatan.'], function () {
    Route::get('page', [KegiatanController::class, 'view'])->name('page');
    Route::get('get', [KegiatanController::class, 'index'])->name('get');
    Route::post('store', [KegiatanController::class, 'store'])->name('store');
    Route::put('update{kegiatan}', [KegiatanController::class, 'update'])->name('update');
    Route::delete('delete{kegiatan}', [KegiatanController::class, 'delete'])->name('delete');
});

Route::group(['prefix' => 'kontak', 'as' => 'kontak.'], function () {
    Route::get('page', [KontakController::class, 'view'])->name('page');
    Route::get('get', [KontakController::class, 'index'])->name('get');
    Route::post('store', [KontakController::class, 'store'])->name('store');
    Route::post('update{kegiatan}', [KontakController::class, 'update'])->name('update');
    Route::get('delete{kegiatan}', [KontakController::class, 'delete'])->name('delete');
});

Route::get('/', function () {
    return view('home');
})->name('home');


