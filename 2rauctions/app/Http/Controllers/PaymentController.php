<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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
    return DB::transaction(function () use ($auction) {

        // Kunci dan ambil data lelang terbaru
        $auction = Auction::lockForUpdate()
            ->findOrFail($auction->id);

        // Pastikan pengguna merupakan pemenang lelang
        $this->authorizeWinner($auction);

        // Mencegah pembayaran berulang
        if ($auction->payment_status === 'paid') {
            return redirect()->route('settlement.wins')
                ->with('success', 'Lelang ini sudah dibayar.');
        }

        // Pastikan status pembayaran valid
        abort_unless(
            $auction->payment_status === 'unpaid',
            403,
            'Status pembayaran tidak valid.'
        );

        // Simulasi pembayaran
        $auction->forceFill([
            'payment_status' => 'paid',
            'paid_at'        => now(),
        ])->save();

        return redirect()->route('settlement.wins')
            ->with('success', 'Pembayaran (simulasi) berhasil.');
    });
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
