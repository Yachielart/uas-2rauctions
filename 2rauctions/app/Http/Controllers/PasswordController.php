<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    public function update(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::min(8), 'different:current_password'],
        ]);

        // di-hash otomatis oleh cast 'hashed' di model User
        $request->user()->update(['password' => $data['password']]);

        return redirect()->route('profile.edit')->with('success', 'Password berhasil diubah.');
    }
}