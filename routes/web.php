<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TokoController as AdminTokoController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\ProdukController as AdminProdukController;

// Member Controllers
use App\Http\Controllers\Member\MemberController;
use App\Http\Controllers\Member\TokoController as MemberTokoController;
use App\Http\Controllers\Member\ProdukController as MemberProdukController;

// Auth Controllers
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\RegisterController;

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| DETAIL PRODUK
|--------------------------------------------------------------------------
*/
Route::get('/produk/{produk}', [HomeController::class, 'show'])->name('produk.show');

/*
|--------------------------------------------------------------------------
| AUTH (LOGIN, LOGOUT, REGISTER)
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'create'])->name('register.create');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

/*
|--------------------------------------------------------------------------
| ADMIN SECTION
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Users CRUD
    Route::resource('users', UserController::class);

    // Pending approval
    Route::get('/users/pending', [UserController::class, 'pending'])->name('users.pending');
    Route::post('/users/approve/{id}', [UserController::class, 'approve'])->name('users.approve');

    // TOKO
    Route::resource('tokos', AdminTokoController::class);

    // KATEGORI
    Route::resource('kategori', KategoriController::class);

    // PRODUK
    Route::resource('produk', AdminProdukController::class);
});

/*
|--------------------------------------------------------------------------
| MEMBER SECTION
|--------------------------------------------------------------------------
*/
Route::prefix('member')->name('member.')->middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [MemberController::class, 'dashboard'])->name('dashboard');

    // TOKO
    Route::get('/toko', [MemberTokoController::class, 'index'])->name('toko');
    Route::get('/toko/create', [MemberTokoController::class, 'create'])->name('toko.create');
    Route::post('/toko/store', [MemberTokoController::class, 'store'])->name('toko.store');
    Route::get('/toko/edit/{id}', [MemberTokoController::class, 'edit'])->name('toko.edit');
    Route::put('/toko/update/{id}', [MemberTokoController::class, 'update'])->name('toko.update');

    // PRODUK
    Route::get('/produk', [MemberProdukController::class, 'index'])->name('produk');
    Route::get('/produk/create', [MemberProdukController::class, 'create'])->name('produk.create');
    Route::post('/produk/store', [MemberProdukController::class, 'store'])->name('produk.store');
    Route::get('/produk/edit/{id}', [MemberProdukController::class, 'edit'])->name('produk.edit');
    Route::put('/produk/update/{id}', [MemberProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/hapus/{id}', [MemberProdukController::class, 'destroy'])->name('produk.hapus');
});
