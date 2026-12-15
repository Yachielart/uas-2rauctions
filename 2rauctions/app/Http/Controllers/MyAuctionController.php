<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MyAuctionController extends Controller
{
    /** Lelang milik saya */
    public function index()
    {
        Auction::settleExpired();

        $auctions = Auction::where('user_id', Auth::id())
            ->withCount('bids')
            ->latest()
            ->paginate(10);

        return view('my-auctions.index', compact('auctions'));
    }

    public function create()
    {
        return view('my-auctions.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, imageRequired: true);

        $data['image'] = $request->file('image')->store('auctions', 'public');

        $auction = new Auction($data);     // hanya kolom di #[Fillable]
        $auction->user_id = Auth::id();    // kolom sistem diisi manual
        $auction->status  = 'pending';     // menunggu verifikasi admin
        $auction->save();

        return redirect()->route('my-auctions.index')
            ->with('success', 'Lelang dikirim dan menunggu verifikasi admin.');
    }

    public function edit(Auction $auction)
    {
        $this->authorizeEditable($auction);

        return view('my-auctions.edit', compact('auction'));
    }

    public function update(Request $request, Auction $auction)
    {
        $this->authorizeEditable($auction);

        $data = $this->validated($request, imageRequired: false);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($auction->image);
            $data['image'] = $request->file('image')->store('auctions', 'public');
        }

        $auction->fill($data);

        // diedit ulang -> kembali ke antrian verifikasi (kolom sistem)
        $auction->forceFill([
            'status'      => 'pending',
            'admin_note'  => null,
            'verified_at' => null,
        ])->save();

        return redirect()->route('my-auctions.index')->with('success', 'Lelang diperbarui dan dikirim ulang untuk verifikasi.');
    }

    public function cancel(Auction $auction)
    {
        abort_unless((int) $auction->user_id === (int) Auth::id(), 403);
        abort_unless(in_array($auction->status, ['pending', 'approved']), 403, 'Lelang ini tidak dapat dibatalkan.');

        if ($auction->bids()->exists()) {
            return back()->withErrors(['cancel' => 'Lelang sudah memiliki penawaran, tidak dapat dibatalkan.']);
        }

        $auction->forceFill(['status' => 'cancelled'])->save();

        return redirect()->route('my-auctions.index')->with('success', 'Lelang dibatalkan.');
    }

    /* ---------- private ---------- */

    private function authorizeEditable(Auction $auction): void
    {
        abort_unless((int) $auction->user_id === (int) Auth::id(), 403);
        abort_unless(in_array($auction->status, ['pending', 'rejected']), 403, 'Lelang yang sudah disetujui tidak dapat diedit.');
    }

    private function validated(Request $request, bool $imageRequired): array
    {
        return $request->validate([
            'name'           => ['required', 'string', 'max:150'],
            'category'       => ['required', 'string', 'max:50'],
            'description'    => ['required', 'string'],
            'image'          => [$imageRequired ? 'required' : 'nullable', 'image', 'max:2048'],
            'starting_price' => ['required', 'integer', 'min:1000'],
            'start_time'     => ['required', 'date', 'after_or_equal:now'],
            'end_time'       => ['required', 'date', 'after:start_time'],
        ]);
    }
}
