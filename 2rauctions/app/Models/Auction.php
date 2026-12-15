<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Atribut yang dapat diisi oleh seller
#[Fillable([
    'name',
    'category',
    'description',
    'image',
    'starting_price',
    'start_time',
    'end_time'
])]

class Auction extends Model
{
    use HasFactory;

    // Konversi tipe data atribut
    protected function casts(): array
    {
        return [
            'starting_price' => 'integer',
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'verified_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    // Relasi dengan seller
    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi dengan seluruh penawaran
    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class, 'auction_id');
    }

    // Relasi dengan seluruh pesan
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'auction_id');
    }

    // Relasi dengan penawaran pemenang
    public function winningBid(): BelongsTo
    {
        return $this->belongsTo(Bid::class, 'winning_bid_id');
    }
}
