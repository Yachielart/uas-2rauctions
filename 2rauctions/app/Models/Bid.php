<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Bid extends Model
{
    use HasFactory;

    protected $fillable = [
        'auction_id',
        'user_id',
        'amount',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
        ];
    }

    // ---------- Relationships ----------

    public function auction(): BelongsTo
    {
        return $this->belongsTo(Auction::class);
    }

    /** Bidder */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Lelang yang dimenangkan bid ini (null jika bukan pemenang) */
    public function wonAuction(): HasOne
    {
        return $this->hasOne(Auction::class, 'winning_bid_id');
    }

    // Relasi dengan lelang yang dimenangkan
    public function winningAuction(): HasOne
    {
        return $this->hasOne(Auction::class, 'winning_bid_id');
    }
}
