<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->q, fn ($q, $term) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$term}%")
                ->orWhere('username', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")))
            ->when($request->filled('status'), fn ($q) => $q->where('is_blocked', $request->status === 'blocked'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->loadCount(['auctions', 'bids']);

        return view('admin.users.show', compact('user'));
    }

    /** Permanent ban */
    public function block(Request $request, User $user)
    {
        $data = $request->validate([
            'block_reason' => ['required', 'string', 'max:500'],
        ]);

        if ($user->isAdmin() || $user->id === Auth::id()) {
            return back()->withErrors(['block_reason' => 'Akun admin tidak dapat diblokir.']);
        }

        $user->forceFill([
            'is_blocked'   => true,
            'blocked_at'   => now(),
            'block_reason' => $data['block_reason'],
        ])->save();

        return redirect()->route('admin.users.show', $user)->with('success', 'User berhasil diblokir permanen.');
    }
}
