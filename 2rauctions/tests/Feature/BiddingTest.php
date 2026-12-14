<?php

namespace Tests\Feature;

use App\Models\Auction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BiddingTest extends TestCase
{
    use RefreshDatabase;

    // Penawaran pertama berhasil
    public function test_user_can_place_first_bid(): void
    {
        $auction = $this->createAuction();
        $bidder = $this->createUser();

        $response = $this->actingAs($bidder)->post(
            route('bids.store', $auction),
            ['amount' => 500000]
        );

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('bids', [
            'auction_id' => $auction->id,
            'user_id' => $bidder->id,
            'amount' => 500000,
        ]);
    }

    // Penawaran di bawah harga awal ditolak
    public function test_bid_below_starting_price_is_rejected(): void
    {
        $auction = $this->createAuction();
        $bidder = $this->createUser();

        $response = $this->actingAs($bidder)->post(
            route('bids.store', $auction),
            ['amount' => 490000]
        );

        $response->assertSessionHasErrors('amount');

        $this->assertSame(0, $auction->bids()->count());
    }

    // Seller tidak dapat menawar barang sendiri
    public function test_seller_cannot_bid_on_own_auction(): void
    {
        $auction = $this->createAuction();

        $response = $this->actingAs($auction->seller)->post(
            route('bids.store', $auction),
            ['amount' => 500000]
        );

        $response->assertSessionHasErrors('amount');

        $this->assertSame(0, $auction->bids()->count());
    }

    // Penawar tertinggi tidak dapat menawar kembali
    public function test_highest_bidder_cannot_bid_again(): void
    {
        $auction = $this->createAuction();
        $bidder = $this->createUser();

        $auction->bids()->create([
            'user_id' => $bidder->id,
            'amount' => 500000,
        ]);

        $response = $this->actingAs($bidder)->post(
            route('bids.store', $auction),
            ['amount' => 520000]
        );

        $response->assertSessionHasErrors('amount');

        $this->assertSame(1, $auction->bids()->count());
    }

    // Kenaikan kurang dari Rp10.000 ditolak
    public function test_bid_below_minimum_increment_is_rejected(): void
    {
        $auction = $this->createAuction();
        $bidder1 = $this->createUser();
        $bidder2 = $this->createUser();

        $auction->bids()->create([
            'user_id' => $bidder1->id,
            'amount' => 500000,
        ]);

        $response = $this->actingAs($bidder2)->post(
            route('bids.store', $auction),
            ['amount' => 505000]
        );

        $response->assertSessionHasErrors('amount');

        $this->assertSame(1, $auction->bids()->count());
        $this->assertSame(500000, $auction->currentPrice());
    }

    // Penawaran berikutnya memenuhi minimum
    public function test_user_can_outbid_highest_bidder(): void
    {
        $auction = $this->createAuction();
        $bidder1 = $this->createUser();
        $bidder2 = $this->createUser();

        $auction->bids()->create([
            'user_id' => $bidder1->id,
            'amount' => 500000,
        ]);

        $response = $this->actingAs($bidder2)->post(
            route('bids.store', $auction),
            ['amount' => 510000]
        );

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $this->assertSame(2, $auction->bids()->count());
        $this->assertSame(510000, $auction->currentPrice());
        $this->assertSame(520000, $auction->minimumNextBid());
    }

    // Penawaran tepat pada batas akhir lelang ditolak
    public function test_user_cannot_bid_when_auction_ends(): void
    {
        $auction = $this->createAuction();
        $bidder = $this->createUser();

        $this->travelTo($auction->end_time);

        $response = $this->actingAs($bidder)->post(
            route('bids.store', $auction),
            ['amount' => 500000]
        );

        $response->assertSessionHasErrors('amount');

        $this->assertSame(0, $auction->bids()->count());

        $this->travelBack();
    }

    // Penawaran sebelum lelang dimulai ditolak
    public function test_user_cannot_bid_before_auction_starts(): void
    {
        $auction = $this->createAuction();
        $bidder = $this->createUser();

        $auction->forceFill([
            'start_time' => now()->addHour(),
            'end_time' => now()->addHours(2),
        ])->save();

        $response = $this->actingAs($bidder)->post(
            route('bids.store', $auction),
            ['amount' => 500000]
        );

        $response->assertSessionHasErrors('amount');

        $this->assertSame(0, $auction->bids()->count());
    }

    // Helper akun dummy dengan role yang jelas
    private function createUser(): User
    {
        return User::factory()->create([
            'role' => 'user',
        ]);
    }

    // Helper untuk membuat lelang aktif
    private function createAuction(): Auction
    {
        $seller = $this->createUser();

        $auction = $seller->auctions()->create([
            'name' => 'Kamera Testing',
            'category' => 'Elektronik',
            'description' => 'Pengujian bidding',
            'image' => 'auctions/test.png',
            'starting_price' => 500000,
            'start_time' => now()->subHour(),
            'end_time' => now()->addHour(),
        ]);

        $auction->forceFill([
            'status' => 'approved',
            'verified_at' => now(),
        ])->save();

        return $auction;
    }
}
