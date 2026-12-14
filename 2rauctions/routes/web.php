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
use App\Models\Auction;
use App\Models\Message;
use Illuminate\Support\Facades\Route;

/* ---------- Public ---------- */
Route::get('/', [AuctionController::class, 'index'])->name('home');
Route::get('/auctions', [AuctionController::class, 'index'])->name('auctions.index');
Route::get('/auctions/{auction}', [AuctionController::class, 'show'])->whereNumber('auction')->name('auctions.show');

Route::view('/about', 'frontend.about')->name('about');
Route::view('/how-it-works', 'frontend.caraikut')->name('panduan');
Route::view('/contact', 'frontend.contact')->name('contact');

Route::post('/contact', function (\Illuminate\Http\Request $request) {
    $data = $request->validate([
        'name'     => ['required', 'string', 'max:100'],
        'email'    => ['required', 'email', 'max:150'],
        'category' => ['required', 'string', 'max:100'],
        'subject'  => ['required', 'string', 'max:150'],
        'message'  => ['required', 'string', 'max:1000'],
    ]);

    $admin   = \App\Models\User::where('role', 'admin')->first();
    $auction = \App\Models\Auction::first();

    // Simpan ke tabel messages jika user sedang login dan ada data admin & auction
    if (auth()->check() && $admin && $auction && (int) auth()->id() !== (int) $admin->id) {
        \App\Models\Message::forceCreate([
            'auction_id'  => $auction->id,
            'sender_id'   => auth()->id(),
            'receiver_id' => $admin->id,
            'message'     => "[{$data['category']} - {$data['subject']}] {$data['message']}",
        ]);
    }

    return back()->with('success', 'Pesan Anda berhasil dikirim ke admin!');
})->name('contact.store');

/* ---------- Authentication ---------- */
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

/* ---------- Authenticated Users ---------- */
Route::middleware(['auth', 'not.blocked'])->group(function () {
    Route::prefix('my-auctions')->name('my-auctions.')->group(function () {
        Route::get('/', [MyAuctionController::class, 'index'])->name('index');
        Route::get('/create', [MyAuctionController::class, 'create'])->name('create');
        Route::post('/', [MyAuctionController::class, 'store'])->name('store');
        Route::get('/{auction}/edit', [MyAuctionController::class, 'edit'])->name('edit');
        Route::put('/{auction}', [MyAuctionController::class, 'update'])->name('update');
        Route::patch('/{auction}/cancel', [MyAuctionController::class, 'cancel'])->name('cancel');
    });

    Route::post('/auctions/{auction}/bids', [BidController::class, 'store'])->name('bids.store');

    Route::get('/my-wins', [AuctionSettlementController::class, 'wins'])->name('settlement.wins');
    Route::get('/my-sales', [AuctionSettlementController::class, 'sales'])->name('settlement.sales');

    Route::get('/auctions/{auction}/payment', [PaymentController::class, 'show'])->name('payments.show');
    Route::post('/auctions/{auction}/payment', [PaymentController::class, 'pay'])->name('payments.pay');

    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/auctions/{auction}/chat/{user}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/auctions/{auction}/chat/{user}', [MessageController::class, 'store'])->name('messages.store');
});

/* ---------- Admin ---------- */
Route::middleware(['auth', 'not.blocked', 'role:admin'])
    ->prefix('admin')->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // User Management (supports admin.users.* & sidebar admin.user.*)
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/user', [UserController::class, 'index'])->name('user.index');
        Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::post('/users/{user}/block', [UserController::class, 'block'])->name('users.block');

        // Auction Verification (supports admin.verifications.* & sidebar admin.barang.*)
        Route::get('/verifications', [AuctionVerificationController::class, 'index'])->name('verifications.index');
        Route::get('/barang', [AuctionVerificationController::class, 'index'])->name('barang.index');
        Route::get('/verifications/{auction}', [AuctionVerificationController::class, 'show'])->name('verifications.show');
        Route::post('/verifications/{auction}/approve', [AuctionVerificationController::class, 'approve'])->name('verifications.approve');
        Route::post('/verifications/{auction}/reject', [AuctionVerificationController::class, 'reject'])->name('verifications.reject');

        // Winners & Contact Messages (for sidebar links)
        Route::get('/pemenang', function () {
            $winners = Auction::with(['seller:id,name,username', 'winningBid.user:id,name,username,email'])
                ->where('status', 'sold')
                ->latest('end_time')
                ->paginate(15);
            return view('admin.pemenang.index', compact('winners'));
        })->name('pemenang.index');

        Route::get('/contact', function () {
            $messages = Message::with(['auction:id,name', 'sender:id,name,username', 'receiver:id,name,username'])
                ->latest()
                ->paginate(15);
            return view('admin.contact.index', compact('messages'));
        })->name('contact.index');
    });