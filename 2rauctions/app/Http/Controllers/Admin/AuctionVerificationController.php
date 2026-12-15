<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auction;
use Illuminate\Http\Request;

class AuctionVerificationController extends Controller
{
    /** Daftar lelang yang menunggu verifikasi */
    public function index()
    {
        $auctions = Auction::with('seller:id,username')
            ->where('status', 'pending')
            ->oldest()
            ->paginate(15);

        return view('admin.verifications.index', compact('auctions'));
    }

    public function show(Auction $auction)
    {
        $auction->load('seller:id,name,username,email');

        return view('admin.verifications.show', compact('auction'));
    }

    public function approve(Auction $auction)
    {
        abort_unless($auction->status === 'pending', 403, 'Lelang ini sudah diverifikasi.');

        if ($auction->end_time->isPast()) {
            return back()->withErrors(['status' => 'Waktu berakhir lelang sudah lewat, tidak bisa disetujui.']);
        }

        $auction->forceFill([
            'status'      => 'approved',
            'verified_at' => now(),
            'admin_note'  => null,
        ])->save();

        return redirect()->route('admin.verifications.index')->with('success', 'Lelang disetujui.');
    }

    public function reject(Request $request, Auction $auction)
    {
        abort_unless($auction->status === 'pending', 403, 'Lelang ini sudah diverifikasi.');

        $data = $request->validate([
            'admin_note' => ['required', 'string', 'max:1000'],
        ]);

        $auction->forceFill([
            'status'      => 'rejected',
            'verified_at' => now(),
            'admin_note'  => $data['admin_note'],
        ])->save();

        return redirect()->route('admin.verifications.index')->with('success', 'Lelang ditolak.');
    }
}
