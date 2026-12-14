<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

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

    // Simpan gambar
    $data['image'] = $request->file('image')
        ->store('auctions', 'public');

    abort_unless($data['image'], 500, 'Gagal menyimpan gambar.');

    try {
        // Simpan data lelang
        $auction = new Auction($data);
        $auction->user_id = Auth::id();
        $auction->status = 'pending';
        $auction->save();

    } catch (\Throwable $e) {

        // Hapus gambar jika penyimpanan database gagal
        Storage::disk('public')->delete($data['image']);

        throw $e;
    }

    return redirect()->route('my-auctions.index')
        ->with('success', 'Lelang dikirim dan menunggu verifikasi admin.');
}

    public function update(Request $request, Auction $auction)
{
    $this->authorizeEditable($auction);

    $data = $this->validated($request, imageRequired: false);

    $newImage = null;

    // Pertahankan gambar lama jika tidak ada upload baru
    unset($data['image']);

    try {
        // Simpan gambar baru terlebih dahulu
        if ($request->hasFile('image')) {
            $newImage = $request->file('image')
                ->store('auctions', 'public');

            abort_unless($newImage, 500, 'Gagal menyimpan gambar.');

            $data['image'] = $newImage;
        }

        $oldImage = DB::transaction(function () use ($auction, $data) {

            // Kunci dan ambil data lelang terbaru
            $auction = Auction::lockForUpdate()
                ->findOrFail($auction->id);

            $this->authorizeEditable($auction);

            $oldImage = $auction->image;

            $auction->fill($data);

            // Kembali ke antrian verifikasi
            $auction->forceFill([
                'status'      => 'pending',
                'admin_note'  => null,
                'verified_at' => null,
            ])->save();

            return $oldImage;
        });

    } catch (\Throwable $e) {

        // Hapus gambar baru jika update gagal
        if ($newImage) {
            Storage::disk('public')->delete($newImage);
        }

        throw $e;
    }

    // Hapus gambar lama setelah update database berhasil
    if ($newImage && $oldImage && $oldImage !== $newImage) {
        Storage::disk('public')->delete($oldImage);
    }

    return redirect()->route('my-auctions.index')
        ->with('success', 'Lelang diperbarui dan dikirim ulang untuk verifikasi.');
}

    public function cancel(Auction $auction)
{
    return DB::transaction(function () use ($auction) {

        // Kunci dan ambil data lelang terbaru
        $auction = Auction::lockForUpdate()
            ->findOrFail($auction->id);

        abort_unless(
            (int) $auction->user_id === (int) Auth::id(),
            403
        );

        abort_unless(
            in_array($auction->status, ['pending', 'approved']),
            403,
            'Lelang ini tidak dapat dibatalkan.'
        );

        if ($auction->bids()->exists()) {
            return back()->withErrors([
                'cancel' => 'Lelang sudah memiliki penawaran, tidak dapat dibatalkan.'
            ]);
        }

        $auction->forceFill([
            'status' => 'cancelled'
        ])->save();

        return redirect()->route('my-auctions.index')
            ->with('success', 'Lelang dibatalkan.');
    });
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
