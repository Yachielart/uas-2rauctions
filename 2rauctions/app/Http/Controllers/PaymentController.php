<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function show(Auction $auction)
    {
        $this->authorizeWinner($auction);

        return view('payments.show', [
            'auction' => $auction,
            'total'   => (int) $auction->winningBid->amount,
        ]);
    }

    /** Simulasi pembayaran: tidak ada payment gateway, hanya menandai status paid. */
    public function pay(Auction $auction)
    {
        $this->authorizeWinner($auction);

        if ($auction->payment_status === 'paid') {
            return redirect()->route('settlement.wins')->with('success', 'Lelang ini sudah dibayar.');
        }

        $auction->forceFill([
            'payment_status' => 'paid',
            'paid_at'        => now(),
        ])->save();

        return redirect()->route('settlement.wins')->with('success', 'Pembayaran (simulasi) berhasil.');
    }

    private function authorizeWinner(Auction $auction): void
    {
        $auction->loadMissing('winningBid');

        abort_unless(
            $auction->status === 'sold'
            && $auction->winningBid
            && (int) $auction->winningBid->user_id === (int) Auth::id(),
            403,
            'Hanya pemenang lelang yang dapat membayar.'
        );
    }
}
