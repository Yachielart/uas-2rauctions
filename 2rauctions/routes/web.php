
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
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ProfileController;
use App\Models\Auction;
use Illuminate\Support\Facades\Route;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

/* ---------- Public ---------- */

Route::redirect('/', '/auctions')->name('home');

Route::get('/auctions', [AuctionController::class, 'index'])
    ->name('auctions.index');

Route::get('/auctions/{auction}', [AuctionController::class, 'show'])
    ->whereNumber('auction')
    ->name('auctions.show');

// Halaman tambahan frontend Ali
Route::view('/about', 'frontend.about')->name('about');

Route::view('/how-it-works', 'frontend.caraikut')->name('panduan');

Route::view('/contact', 'frontend.contact')->name('contact');

// Pengiriman contact dinonaktifkan sementara
Route::post('/contact', function (Request $request) {
    $data = $request->validate([
        'name'     => ['required', 'string', 'max:100'],
        'email'    => ['required', 'email', 'max:150'],
        'category' => ['required', 'string', 'max:100'],
        'subject'  => ['required', 'string', 'max:150'],
        'message'  => ['required', 'string', 'max:1000'],
    ]);

    $admin = User::where('role', 'admin')->first();
    $auction = Auction::first();
    $sender = auth()->user();

    if (!$admin || !$auction) {
        return back()->withErrors([
            'message' => 'Pesan belum dapat dikirim.'
        ])->withInput();
    }

    Message::forceCreate([
        'auction_id'  => $auction->id,
        'sender_id'   => $sender->id,
        'receiver_id' => $admin->id,
        'message'     => "[{$data['category']} - {$data['subject']}] ({$data['name']} <{$data['email']}>) {$data['message']}",
    ]);

    return back()->with('success', 'Pesan Anda berhasil dikirim ke admin!');
})->middleware(['auth', 'not.blocked', 'role:user', 'throttle:5,1'])
    ->name('contact.store');

/* ---------- Authentication ---------- */

Route::middleware('guest')->group(function () {

    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'store'])
        ->middleware('throttle:5,1');

    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:10,1');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/* ---------- Authenticated Users ---------- */

Route::middleware(['auth', 'not.blocked', 'role:user'])->group(function () {

    // Auction Management
    Route::prefix('my-auctions')->name('my-auctions.')->group(function () {

        Route::get('/', [MyAuctionController::class, 'index'])
            ->name('index');

        Route::get('/create', [MyAuctionController::class, 'create'])
            ->name('create');

        Route::post('/', [MyAuctionController::class, 'store'])
            ->name('store');

        Route::get('/{auction}/edit', [MyAuctionController::class, 'edit'])
            ->name('edit');

        Route::put('/{auction}', [MyAuctionController::class, 'update'])
            ->name('update');

        Route::patch('/{auction}/cancel', [MyAuctionController::class, 'cancel'])
            ->name('cancel');
    });

    // Bidding
    Route::post('/auctions/{auction}/bids', [BidController::class, 'store'])
        ->name('bids.store');

    // Settlement
    Route::get('/my-wins', [AuctionSettlementController::class, 'wins'])
        ->name('settlement.wins');

    Route::get('/my-sales', [AuctionSettlementController::class, 'sales'])
        ->name('settlement.sales');

    // Payment
    Route::get('/auctions/{auction}/payment', [PaymentController::class, 'show'])
        ->name('payments.show');

    Route::post('/auctions/{auction}/payment', [PaymentController::class, 'pay'])
        ->name('payments.pay');

       // Private Chat
    Route::get('/messages', [MessageController::class, 'index'])
        ->name('messages.index');

    Route::get('/auctions/{auction}/chat/{user}', [MessageController::class, 'show'])
        ->name('messages.show');

    Route::post('/auctions/{auction}/chat/{user}', [MessageController::class, 'store'])
        ->name('messages.store');

});

/* ---------- Profile & Password ---------- */

Route::middleware(['auth', 'not.blocked'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::put('/profile/password', [PasswordController::class, 'update'])
        ->name('profile.password');

});

/* ---------- Admin ---------- */

Route::middleware(['auth', 'not.blocked', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

       // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // User Management
        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        // User Management
        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::get('/user', [UserController::class, 'index'])
            ->name('user.index');

        Route::get('/users/{user}', [UserController::class, 'show'])
            ->name('users.show');

        Route::post('/users/{user}/block', [UserController::class, 'block'])
            ->name('users.block');

        // Auction Verification
        Route::get('/verifications', [AuctionVerificationController::class, 'index'])
            ->name('verifications.index');

        Route::get('/barang', [AuctionVerificationController::class, 'index'])
            ->name('barang.index');

        Route::get('/verifications/{auction}', [AuctionVerificationController::class, 'show'])
            ->name('verifications.show');

        Route::post('/verifications/{auction}/approve', [AuctionVerificationController::class, 'approve'])
            ->name('verifications.approve');

        Route::post('/verifications/{auction}/reject', [AuctionVerificationController::class, 'reject'])
            ->name('verifications.reject');

        // Daftar Pemenang Lelang
        Route::get('/pemenang', function () {

            $winners = Auction::with([
                'seller:id,name,username',
                'winningBid.user:id,name,username,email',
            ])
                ->where('status', 'sold')
                ->latest('end_time')
                ->paginate(15);

            return view('admin.pemenang.index', compact('winners'));

        })->name('pemenang.index');

        // Contact admin dinonaktifkan sementara
        Route::get('/contact', function () {
    $messages = Message::with([
        'auction:id,name',
        'sender:id,name,username',
        'receiver:id,name,username'
    ])
        ->where('receiver_id', auth()->id())
        ->latest()
        ->paginate(15);

    return view('admin.contact.index', compact('messages'));
})->name('contact.index');
    });
