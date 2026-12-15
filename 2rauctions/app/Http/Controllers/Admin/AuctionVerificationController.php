<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auction;
use Illuminate\Http\Request;

class AuctionVerificationController extends Controller
{
    /** Daftar semua barang lelang (dengan filter status opsional) */
    public function index(Request $request)
    {
        $status = $request->query('status');
        $allowedStatuses = ['pending', 'approved', 'rejected', 'sold', 'cancelled'];

        $query = Auction::with(['seller:id,name,username', 'winningBid.user:id,username'])
            ->latest();

        if (in_array($status, $allowedStatuses, true)) {
            $query->where('status', $status);
        }

        $auctions = $query->paginate(15)->withQueryString();

        $counts = [
            'all'      => Auction::count(),
            'pending'  => Auction::where('status', 'pending')->count(),
            'approved' => Auction::where('status', 'approved')->count(),
            'sold'     => Auction::where('status', 'sold')->count(),
            'rejected' => Auction::where('status', 'rejected')->count(),
        ];

        $viewName = $request->routeIs('admin.barang.*')
            ? 'admin.barang.index'
            : 'admin.verifications.index';

        return view($viewName, compact('auctions', 'status', 'counts'));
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

        return back()->with('success', 'Lelang disetujui.');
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

        return back()->with('success', 'Lelang ditolak.');
    }
}