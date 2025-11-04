<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KaryawanAuthController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\ProjectController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::view('/', 'public.home')->name('home');
Route::view('/tentang', 'public.about')->name('about');
Route::view('/layanan', 'public.services')->name('services');
Route::view('/produk', 'public.products')->name('products');
Route::view('/galeri', 'public.gallery')->name('gallery');
Route::view('/kontak', 'public.contact')->name('contact');


/*
|--------------------------------------------------------------------------
| ADMIN LOGIN (SIMPLE MODE)
|--------------------------------------------------------------------------
*/

// ✅ Halaman login admin
Route::get('/admin/login', [AdminAuthController::class, 'loginPage'])
    ->name('admin.login');

// ✅ Proses login admin
Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');

// ✅ Logout admin
Route::get('/admin/logout', [AdminAuthController::class, 'logout'])
    ->name('admin.logout');


/*
|--------------------------------------------------------------------------
| ADMIN PANEL (CHECK LOGIN MANUAL DI CONTROLLER)
|--------------------------------------------------------------------------
*/

// ✅ Dashboard admin
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
    ->name('admin.dashboard');

// ✅ Menu admin lainnya
Route::view('/admin/produk', 'admin.produk.index')->name('admin.produk');
Route::view('/admin/layanan', 'admin.layanan.index')->name('admin.layanan');
Route::view('/admin/berita', 'admin.berita.index')->name('admin.berita');
Route::view('/admin/karyawan', 'admin.karyawan.index')->name('admin.karyawan');
Route::view('/admin/pesan', 'admin.pesan.index')->name('admin.pesan');

// ✅ Project Management
Route::get('/admin/projects', [ProjectController::class, 'index']);
Route::post('/admin/projects', [ProjectController::class, 'store']);
Route::get('/admin/projects/{id}', [ProjectController::class, 'detail']);
Route::post('/admin/projects/{id}/assign', [ProjectController::class, 'assign']);


/*
|--------------------------------------------------------------------------
| KARYAWAN AUTH
|--------------------------------------------------------------------------
*/
Route::get('/karyawan/login', [KaryawanAuthController::class, 'loginPage']);
Route::post('/karyawan/login', [KaryawanAuthController::class, 'login']);
Route::get('/karyawan/logout', [KaryawanAuthController::class, 'logout']);

Route::view('/karyawan/dashboard', 'karyawan.dashboard');
Route::post('/karyawan/checkin', [AbsensiController::class, 'checkIn']);
Route::post('/karyawan/checkout', [AbsensiController::class, 'checkOut']);
Route::post('/karyawan/status', [StatusController::class, 'updateStatus']);
