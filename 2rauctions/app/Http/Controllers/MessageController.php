<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    /** Inbox: satu baris per percakapan (lelang + lawan bicara) */
    public function index()
    {
        $me = (int) Auth::id();

        $conversations = Message::with(['auction:id,name', 'sender:id,username', 'receiver:id,username'])
            ->where(fn ($q) => $q->where('sender_id', $me)->orWhere('receiver_id', $me))
            ->latest()
            ->get()
            ->groupBy(fn ($m) => $m->auction_id . '-' . ((int) $m->sender_id === $me ? $m->receiver_id : $m->sender_id))
            ->map->first();   // pesan terbaru tiap percakapan

        return view('messages.index', compact('conversations', 'me'));
    }

    /** Ruang chat private untuk satu lelang dengan satu user lain */
    public function show(Auction $auction, User $user)
    {
        $this->guard($auction, $user);

        $me = (int) Auth::id();

        $thread = Message::where('auction_id', $auction->id)
            ->where(fn ($q) => $q
                ->where(fn ($w) => $w->where('sender_id', $me)->where('receiver_id', $user->id))
                ->orWhere(fn ($w) => $w->where('sender_id', $user->id)->where('receiver_id', $me)));

        // tandai pesan masuk sebagai sudah dibaca
        (clone $thread)->where('receiver_id', $me)->whereNull('read_at')->update(['read_at' => now()]);

        $messages = $thread->orderBy('created_at')->orderBy('id')->get();

        return view('messages.show', [
            'auction'  => $auction,
            'other'    => $user,
            'messages' => $messages,
            'me'       => $me,
        ]);
    }

    public function store(Request $request, Auction $auction, User $user)
    {
        $this->guard($auction, $user);

        $data = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        Message::forceCreate([
            'auction_id'  => $auction->id,
            'sender_id'   => Auth::id(),
            'receiver_id' => $user->id,
            'message'     => $data['message'],
        ]);

        return redirect()->route('messages.show', [$auction, $user]);
    }

    /**
     * Aturan chat: salah satu peserta harus penjual lelang tsb,
     * tidak boleh chat dengan diri sendiri, dan lelang pending/rejected tidak punya chat.
     */
    private function guard(Auction $auction, User $other): void
    {
        $me     = (int) Auth::id();
        $seller = (int) $auction->user_id;

        abort_if($other->id === $me, 404);
        abort_unless($seller === $me || $seller === (int) $other->id, 403, 'Chat hanya antara penjual dan peminat lelang.');
        abort_if(in_array($auction->status, ['pending', 'rejected']), 404);
    }
}
