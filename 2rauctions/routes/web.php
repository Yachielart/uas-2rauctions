<?php

use App\Http\Controllers\Admin\AuctionVerificationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuctionController;
use App\Http\Controllers\AuctionSettlementController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\MyAuctionController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ProfileController;

Route::redirect('/', '/auctions')->name('home');

/* ---------- Autentikasi ---------- */
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:5,1');;
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

/* ---------- Publik (katalog lelang) ---------- */
Route::get('/auctions', [AuctionController::class, 'index'])->name('auctions.index');
Route::get('/auctions/{auction}', [AuctionController::class, 'show'])->whereNumber('auction')->name('auctions.show');

/* ---------- User login & tidak diblokir ---------- */
Route::middleware(['auth', 'not.blocked', 'role:user'])->group(function () {

    // Auction Management (penjual)
    Route::prefix('my-auctions')->name('my-auctions.')->group(function () {
        Route::get('/', [MyAuctionController::class, 'index'])->name('index');
        Route::get('/create', [MyAuctionController::class, 'create'])->name('create');
        Route::post('/', [MyAuctionController::class, 'store'])->name('store');
        Route::get('/{auction}/edit', [MyAuctionController::class, 'edit'])->name('edit');
        Route::put('/{auction}', [MyAuctionController::class, 'update'])->name('update');
        Route::patch('/{auction}/cancel', [MyAuctionController::class, 'cancel'])->name('cancel');
    });

    // Bidding
    Route::post('/auctions/{auction}/bids', [BidController::class, 'store'])->name('bids.store');

    // Settlement (pemenang & hasil penjualan)
    Route::get('/my-wins', [AuctionSettlementController::class, 'wins'])->name('settlement.wins');
    Route::get('/my-sales', [AuctionSettlementController::class, 'sales'])->name('settlement.sales');

    // Simulasi pembayaran
    Route::get('/auctions/{auction}/payment', [PaymentController::class, 'show'])->name('payments.show');
    Route::post('/auctions/{auction}/payment', [PaymentController::class, 'pay'])->name('payments.pay');

    // Private chat
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/auctions/{auction}/chat/{user}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/auctions/{auction}/chat/{user}', [MessageController::class, 'store'])->name('messages.store');

    // Profil & password
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [PasswordController::class, 'update'])->name('profile.password');
});

/* ---------- Admin ---------- */
Route::middleware(['auth', 'not.blocked', 'role:admin'])
    ->prefix('admin')->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // User Management & Permanent Ban
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::post('/users/{user}/block', [UserController::class, 'block'])->name('users.block');

        // Auction Verification
        Route::get('/verifications', [AuctionVerificationController::class, 'index'])->name('verifications.index');
        Route::get('/verifications/{auction}', [AuctionVerificationController::class, 'show'])->name('verifications.show');
        Route::post('/verifications/{auction}/approve', [AuctionVerificationController::class, 'approve'])->name('verifications.approve');
        Route::post('/verifications/{auction}/reject', [AuctionVerificationController::class, 'reject'])->name('verifications.reject');
    });
