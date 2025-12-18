<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// =======================
// ROUTE UNTUK HALAMAN UTAMA
// =======================
Route::get('/', [HomeController::class, 'index'])->name('home');

// =======================
// ROUTE UNTUK USER MANUAL
// =======================
Route::get('/user-manual', function () {
    return view('user-manual');
})->name('user.manual');

// =======================
// ROUTE UNTUK GUEST
// =======================
Route::middleware('isGuest')->group(function () {
    Route::get('/login', fn() => view('login'))->name('login');
    Route::post('login', [UserController::class, 'loginAuth'])->name('loginAuth');
    Route::get('/sign-up', fn() => view('signup'))->name('sign_up');
    Route::post('/sign-up', [UserController::class, 'signUp'])->name('sign_up.add');
});

Route::get('/logout', [UserController::class, 'logout'])->name('logout');

// =======================
// ROUTE USER (CUSTOMER)
// =======================
Route::middleware('isUser')->prefix('user')->name('user.')->group(function () {
    Route::get('/home', [HomeController::class, 'userHome'])->name('home');
    Route::get('/menu', [HomeController::class, 'menu'])->name('menu');
    Route::get('/menu/{menu}', [HomeController::class, 'menuDetail'])->name('menu.detail');
    Route::post('/transaction', [TransactionController::class, 'store'])->name('transaction.store');
    Route::get('/transaction/{transaction}', [TransactionController::class, 'show'])->name('transaction.show');
    Route::get('/reservation', [ReservationController::class, 'create'])->name('reservation');
    Route::post('/reservation', [ReservationController::class, 'store'])->name('reservation.store');
    Route::get('/reservations', [ReservationController::class, 'userReservations'])->name('reservations');
});

// =======================
// ROUTE ADMIN
// =======================
Route::middleware('isAdmin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'adminDashboard'])->name('dashboard');
    Route::get('/chart-data', [MenuController::class, 'chartData'])->name('chart.data');

    // ---- MENU
    Route::prefix('menu')->name('menus.')->group(function () {
        Route::get('/', [MenuController::class, 'index'])->name('index');
        Route::get('create', [MenuController::class, 'create'])->name('create');
        Route::post('store', [MenuController::class, 'store'])->name('store');
        Route::get('edit/{menu}', [MenuController::class, 'edit'])->name('edit');
        Route::put('update/{menu}', [MenuController::class, 'update'])->name('update');
        Route::delete('{menu}', [MenuController::class, 'destroy'])->name('delete');
        Route::get('/export-excel', [MenuController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export-pdf', [MenuController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/export', [MenuController::class, 'export'])->name('export');
        Route::get('/trash', [MenuController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [MenuController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [MenuController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/datatables', [MenuController::class, 'datatables'])->name('datatables');
    });

    // ---- CATEGORY
    Route::prefix('category')->name('category.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::get('create', [CategoryController::class, 'create'])->name('create');
        Route::post('store', [CategoryController::class, 'store'])->name('store');
        Route::get('edit/{category}', [CategoryController::class, 'edit'])->name('edit');
        Route::put('update/{category}', [CategoryController::class, 'update'])->name('update');
        Route::delete('{category}', [CategoryController::class, 'destroy'])->name('delete');
        Route::get('/export-excel', [CategoryController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export-pdf', [CategoryController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/trash', [CategoryController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [CategoryController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [CategoryController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/datatables', [CategoryController::class, 'datatables'])->name('datatables');
    });

    // ---- USER
    Route::prefix('pengguna')->name('pengguna.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/{id}', [UserController::class, 'destroy'])->name('delete');
        Route::get('/export', [UserController::class, 'export'])->name('export');
        Route::get('/trash', [UserController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [UserController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [UserController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/datatables', [UserController::class, 'datatables'])->name('datatables');
    });
});

// =======================
// ROUTE STAFF
// =======================
Route::middleware('isStaff')->prefix('staff')->name('staff.')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'staffDashboard'])->name('dashboard');

    // ---- PROMO
    Route::prefix('promo')->name('promo.')->group(function () {
        Route::get('/', [PromoController::class, 'index'])->name('index');
        Route::get('/create', [PromoController::class, 'create'])->name('create');
        Route::post('store', [PromoController::class, 'store'])->name('store');
        Route::get('/{promo}/edit', [PromoController::class, 'edit'])->name('edit');
        Route::put('/{promo}', [PromoController::class, 'update'])->name('update');
        Route::delete('/{promo}', [PromoController::class, 'destroy'])->name('delete');
        Route::put('/{promo}/toggle', [PromoController::class, 'toggle'])->name('toggle');
        Route::get('/export', [PromoController::class, 'export'])->name('export');
        Route::get('/trash', [PromoController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [PromoController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [PromoController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/datatables', [PromoController::class, 'datatables'])->name('datatables');
    });

    // ---- RESERVATIONS
    Route::prefix('reservations')->name('reservations.')->group(function () {
        Route::get('/', [ReservationController::class, 'index'])->name('index');
        Route::get('/{reservation}/edit', [ReservationController::class, 'edit'])->name('edit');
        Route::put('/{reservation}', [ReservationController::class, 'update'])->name('update');
    });
});
