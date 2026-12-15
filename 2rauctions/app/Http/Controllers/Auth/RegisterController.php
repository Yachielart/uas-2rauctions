<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'username' => ['required', 'alpha_dash', 'max:30', 'unique:users,username'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        // role otomatis 'user' (default di database); password di-hash oleh cast di model User
        $user = User::create($data);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('auctions.index')->with('success', 'Registrasi berhasil. Selamat datang!');
    }
}
