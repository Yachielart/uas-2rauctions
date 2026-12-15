
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auctions', function (Blueprint $table) {

            // Identitas lelang
            $table->id();
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            // Informasi barang
            $table->string('name', 150);
            $table->string('category', 50);
            $table->text('description');
            $table->string('image');

            // Pengaturan lelang
            $table->unsignedBigInteger('starting_price');
            $table->dateTime('start_time');
            $table->dateTime('end_time');

            // Status dan verifikasi
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'cancelled',
                'sold',
                'unsold'
            ])->default('pending');

            $table->dateTime('verified_at')->nullable();
            $table->text('admin_note')->nullable();

            // Hasil lelang
            $table->unsignedBigInteger('winning_bid_id')
                  ->nullable()
                  ->unique();

            // Simulasi pembayaran
            $table->enum('payment_status', [
                'unpaid',
                'paid'
            ])->nullable();

            $table->dateTime('paid_at')->nullable();

            // Timestamp
            $table->timestamps();

            // Index untuk pencarian dan filter
            $table->index('category');
            $table->index(['status', 'start_time']);
            $table->index(['status', 'end_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auctions');
    }
};
