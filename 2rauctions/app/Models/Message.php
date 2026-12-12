<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {

            // Identitas pesan
            $table->id();

            // Relasi dengan barang lelang
            $table->foreignId('auction_id')
                  ->constrained('auctions')
                  ->restrictOnDelete();

            // Relasi dengan pengirim
            $table->foreignId('sender_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            // Relasi dengan penerima
            $table->foreignId('receiver_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            // Isi dan status pesan
            $table->text('message');
            $table->dateTime('read_at')->nullable();

            // Timestamp
            $table->timestamps();

            // Index untuk pencarian percakapan
            $table->index([
                'auction_id',
                'sender_id',
                'receiver_id',
                'created_at'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};