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

    // Kenaikan minimum setiap penawaran (rupiah)
    public const BID_INCREMENT = 10000;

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

    /* ---------- Aturan harga & status ---------- */

    // Penawaran tertinggi saat ini
    public function highestBid(): ?Bid
    {
        return $this->bids()->orderByDesc('amount')->orderBy('id')->first();
    }

    // Harga saat ini (penawaran tertinggi, atau harga awal jika belum ada)
    public function currentPrice(): int
    {
        $top = $this->highestBid();

        return (int) ($top?->amount ?? $this->starting_price);
    }

    // Penawaran minimum berikutnya
    public function minimumNextBid(): int
    {
        $top = $this->highestBid();

        return $top
            ? (int) $top->amount + self::BID_INCREMENT
            : (int) $this->starting_price;
    }

    // Apakah lelang sedang berlangsung
    public function isOpen(): bool
    {
        $now  = now();

        return $this->status === 'approved'
            && $now->gte($this->start_time)
            && $now->lt($this->end_time);
    }

    /* ---------- Settlement (penentuan pemenang) ---------- */

    // Tutup semua lelang approved yang waktunya sudah habis
    public static function settleExpired(): void
    {
        static::where('status', 'approved')
            ->where('end_time', '<=', now())
            ->get()
            ->each->settle();
    }

    // Tentukan pemenang satu lelang (aman dipanggil berulang)
    public function settle(): void
    {
        DB::transaction(function () {
            $auction = static::lockForUpdate()->find($this->id);

            if (! $auction || $auction->status !== 'approved' || $auction->end_time->isFuture()) {
                return;
            }

            $top = $auction->highestBid();

            // kolom sistem tidak ada di #[Fillable], jadi memakai forceFill
            if ($top) {
                $auction->forceFill([
                    'status'         => 'sold',
                    'winning_bid_id' => $top->id,
                    'payment_status' => 'unpaid',
                ])->save();
            } else {
                $auction->forceFill(['status' => 'unsold'])->save();
            }
        });
    }
}