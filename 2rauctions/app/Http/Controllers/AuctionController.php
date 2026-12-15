<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuctionController extends Controller
{
    /** Katalog lelang yang sedang/akan berlangsung (publik) */
    public function index(Request $request)
    {
        Auction::settleExpired();

        $auctions = Auction::query()
            ->where('status', 'approved')
            ->where('end_time', '>', now())
            ->when($request->category, fn ($q, $c) => $q->where('category', $c))
            ->when($request->q, fn ($q, $t) => $q->where('name', 'like', "%{$t}%"))
            ->withMax('bids', 'amount')          // -> $auction->bids_max_amount
            ->orderBy('end_time')
            ->paginate(12)
            ->withQueryString();

        $categories = Auction::where('status', 'approved')->distinct()->orderBy('category')->pluck('category');

        return view('auctions.index', compact('auctions', 'categories'));
    }

    public function show(Auction $auction)
    {
        // tutup lelang ini kalau waktunya sudah habis
        if ($auction->status === 'approved' && $auction->end_time->isPast()) {
            $auction->settle();
            $auction->refresh();
        }

        $isOwner = (int) $auction->user_id === (int) Auth::id();
        $isAdmin = Auth::check() && Auth::user()->isAdmin();

        // lelang pending/rejected hanya boleh dilihat pemilik & admin
        abort_if(in_array($auction->status, ['pending', 'rejected']) && ! $isOwner && ! $isAdmin, 404);

        $auction->load(['seller:id,name,username', 'winningBid.user:id,username']);

        $bids = $auction->bids()->with('user:id,username')->orderByDesc('amount')->limit(10)->get();

        return view('auctions.show', [
            'auction'      => $auction,
            'bids'         => $bids,
            'currentPrice' => $auction->currentPrice(),
            'minimumBid'   => $auction->minimumNextBid(),
            'isOwner'      => $isOwner,
        ]);
    }
}
