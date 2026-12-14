<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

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

    // ---------- Helper & Aturan Lelang (Dipanggil oleh Controller) ----------

    public function isOpen(): bool
    {
        return $this->status === 'approved'
            && now()->gte($this->start_time)
            && now()->lt($this->end_time);
    }

    public function highestBid(): ?Bid
    {
        return $this->bids()
            ->orderByDesc('amount')
            ->orderBy('created_at')
            ->first();
    }

    public function currentPrice(): int
    {
        return (int) ($this->bids()->max('amount') ?? $this->starting_price);
    }

    public function minimumNextBid(): int
    {
        $top = $this->bids()->max('amount');

        return $top !== null ? ((int) $top + 1000) : (int) $this->starting_price;
    }

    public function settle(): void
    {
        DB::transaction(function () {
            $locked = static::whereKey($this->id)->lockForUpdate()->first();
            if (! $locked || $locked->status !== 'approved') {
                return;
            }

            $top = $locked->highestBid();

            if ($top) {
                $locked->forceFill([
                    'status'         => 'sold',
                    'winning_bid_id' => $top->id,
                    'payment_status' => 'unpaid',
                ])->save();
            } else {
                $locked->forceFill([
                    'status' => 'unsold',
                ])->save();
            }
        });
    }

    public static function settleExpired(): void
    {
        static::where('status', 'approved')
            ->where('end_time', '<=', now())
            ->get()
            ->each(fn (Auction $auction) => $auction->settle());
    }
}