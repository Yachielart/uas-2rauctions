<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Atribut yang boleh diisi melalui mass assignment
#[Fillable(['name', 'username', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // Konversi tipe data atribut
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_blocked' => 'boolean',
            'blocked_at' => 'datetime',
        ];
    }

    // Memeriksa role pengguna
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Memeriksa status blokir pengguna
    public function isBlocked(): bool
    {
        return $this->is_blocked;
    }

    // Relasi dengan barang lelang milik user
    public function auctions(): HasMany
    {
        return $this->hasMany(Auction::class, 'user_id');
    }

    // Relasi dengan riwayat penawaran user
    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class, 'user_id');
    }

    // Relasi dengan pesan yang dikirim
    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    // Relasi dengan pesan yang diterima
    public function receivedMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }
}
