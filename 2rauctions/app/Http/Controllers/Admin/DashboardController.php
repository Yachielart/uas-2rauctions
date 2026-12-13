<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auction;
use App\Models\Bid;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        Auction::settleExpired();

        return view('admin.dashboard', [
            'totalUsers'      => User::where('role', 'user')->count(),
            'blockedUsers'    => User::where('is_blocked', true)->count(),
            'pendingAuctions' => Auction::where('status', 'pending')->count(),
            'activeAuctions'  => Auction::where('status', 'approved')->where('end_time', '>', now())->count(),
            'soldAuctions'    => Auction::where('status', 'sold')->count(),
            'paidAuctions'    => Auction::where('payment_status', 'paid')->count(),
            'totalBids'       => Bid::count(),
            'latestPending'   => Auction::with('seller:id,username')->where('status', 'pending')->latest()->limit(5)->get(),
        ]);
    }
}
