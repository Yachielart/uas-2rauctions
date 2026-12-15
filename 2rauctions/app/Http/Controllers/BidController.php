<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BidController extends Controller
{
    public function store(Request $request, Auction $auction)
    {
        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:1'],
        ]);

        // transaksi + lock agar dua penawar bersamaan tidak saling menimpa
        return DB::transaction(function () use ($data, $auction) {
            $locked = Auction::lockForUpdate()->findOrFail($auction->id);
            $userId = (int) Auth::id();

            if ((int) $locked->user_id === $userId) {
                return back()->withErrors(['amount' => 'Anda tidak dapat menawar lelang milik sendiri.']);
            }

            if (! $locked->isOpen()) {
                return back()->withErrors(['amount' => 'Lelang ini tidak sedang berlangsung.']);
            }

            $top = $locked->highestBid();

            if ($top && (int) $top->user_id === $userId) {
                return back()->withErrors(['amount' => 'Anda sudah menjadi penawar tertinggi.']);
            }

            $minimum = $locked->minimumNextBid();   // aturan ada di model Auction

            if ($data['amount'] < $minimum) {
                return back()
                    ->withErrors(['amount' => 'Penawaran minimal Rp ' . number_format($minimum, 0, ',', '.') . '.'])
                    ->withInput();
            }

            $locked->bids()->forceCreate([
                'user_id' => $userId,
                'amount'  => $data['amount'],
            ]);

            return back()->with('success', 'Penawaran berhasil dikirim.');
        });
    }
}
