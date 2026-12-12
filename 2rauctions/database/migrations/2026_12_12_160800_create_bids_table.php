<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bids', function (Blueprint $table) {

            // Identitas penawaran
            $table->id();

            // Relasi dengan barang lelang
            $table->foreignId('auction_id')
                  ->constrained('auctions')
                  ->restrictOnDelete();

            // Relasi dengan bidder
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            // Nominal penawaran
            $table->unsignedBigInteger('amount');

            // Timestamp
            $table->timestamps();

            // Index untuk pencarian penawaran
            $table->index(['auction_id', 'amount']);
            $table->index(['user_id', 'auction_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bids');
    }
};