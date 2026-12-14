<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use Illuminate\Support\Facades\Auth;

class AuctionSettlementController extends Controller
{
    /** Lelang yang saya menangkan */
    public function wins()
    {
        Auction::settleExpired();

        $auctions = Auction::whereHas('winningBid', fn ($q) => $q->where('user_id', Auth::id()))
            ->with(['seller:id,username', 'winningBid'])
            ->latest('end_time')
            ->paginate(10);

        return view('settlement.wins', compact('auctions'));
    }

    /** Hasil lelang milik saya (terjual / tidak terjual) */
    public function sales()
    {
        Auction::settleExpired();

        $auctions = Auction::where('user_id', Auth::id())
            ->whereIn('status', ['sold', 'unsold'])
            ->with('winningBid.user:id,username')
            ->latest('end_time')
            ->paginate(10);

        return view('settlement.sales', compact('auctions'));
    }
}
