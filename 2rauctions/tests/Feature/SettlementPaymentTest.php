<?php

namespace Tests\Feature;

use App\Models\Auction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettlementPaymentTest extends TestCase
{
    use RefreshDatabase;

    // Penawar tertinggi menjadi pemenang
    public function test_highest_bidder_wins_auction(): void
    {
        $auction = $this->createAuction();
        $bidder1 = $this->createUser();
        $bidder2 = $this->createUser();

        $auction->bids()->create([
            'user_id' => $bidder1->id,
            'amount' => 500000,
        ]);

        $winningBid = $auction->bids()->create([
            'user_id' => $bidder2->id,
            'amount' => 550000,
        ]);

        Auction::settleExpired();

        $auction->refresh();

        $this->assertSame('sold', $auction->status);
        $this->assertEquals($winningBid->id, $auction->winning_bid_id);
        $this->assertSame('unpaid', $auction->payment_status);
    }

    // Lelang tanpa penawaran menjadi unsold
    public function test_auction_without_bids_becomes_unsold(): void
    {
        $auction = $this->createAuction();

        Auction::settleExpired();

        $auction->refresh();

        $this->assertSame('unsold', $auction->status);
        $this->assertNull($auction->winning_bid_id);
        $this->assertNull($auction->payment_status);
    }

    // Pemenang dapat melakukan pembayaran
    public function test_winner_can_pay(): void
    {
        $auction = $this->createSoldAuction();
        $winner = $auction->winningBid->user;

        $response = $this->actingAs($winner)->post(
            route('payments.pay', $auction)
        );

        $response->assertRedirect(route('settlement.wins'));
        $response->assertSessionHas('success');

        $auction->refresh();

        $this->assertSame('paid', $auction->payment_status);
        $this->assertNotNull($auction->paid_at);
    }

    // Bidder yang kalah tidak dapat membayar
    public function test_losing_bidder_cannot_pay(): void
    {
        $auction = $this->createSoldAuction();

        $loser = $auction->bids()
            ->orderBy('amount')
            ->firstOrFail()
            ->user;

        $response = $this->actingAs($loser)->post(
            route('payments.pay', $auction)
        );

        $response->assertForbidden();

        $this->assertSame(
            'unpaid',
            $auction->refresh()->payment_status
        );
    }

    // Pembayaran ulang tidak mengubah paid_at
    public function test_payment_cannot_be_processed_twice(): void
    {
        $auction = $this->createSoldAuction();
        $winner = $auction->winningBid->user;

        $this->actingAs($winner)->post(
            route('payments.pay', $auction)
        )->assertRedirect(route('settlement.wins'));

        $auction->refresh();

        $this->assertSame('paid', $auction->payment_status);
        $this->assertNotNull($auction->paid_at);

        $firstPaidAt = $auction->paid_at->toDateTimeString();

        $this->travel(5)->minutes();

        $this->actingAs($winner)->post(
            route('payments.pay', $auction)
        )->assertRedirect(route('settlement.wins'));

        $auction->refresh();

        $this->assertSame('paid', $auction->payment_status);

        $this->assertSame(
            $firstPaidAt,
            $auction->paid_at->toDateTimeString()
        );

        $this->travelBack();
    }

    // Seller tidak dapat membayar barangnya sendiri
    public function test_seller_cannot_pay_own_auction(): void
    {
        $auction = $this->createSoldAuction();

        $response = $this->actingAs($auction->seller)->post(
            route('payments.pay', $auction)
        );

        $response->assertForbidden();

        $this->assertSame(
            'unpaid',
            $auction->refresh()->payment_status
        );
    }

    // Helper akun dummy
    private function createUser(): User
    {
        return User::factory()->create([
            'role' => 'user',
        ]);
    }

    // Helper lelang yang sudah berakhir
    private function createAuction(): Auction
    {
        $seller = $this->createUser();

        $auction = $seller->auctions()->create([
            'name' => 'Kamera Testing',
            'category' => 'Elektronik',
            'description' => 'Testing settlement dan payment',
            'image' => 'auctions/test.png',
            'starting_price' => 500000,
            'start_time' => now()->subHours(2),
            'end_time' => now()->subHour(),
        ]);

        $auction->forceFill([
            'status' => 'approved',
            'verified_at' => now()->subHours(3),
        ])->save();

        return $auction;
    }

    // Helper lelang yang sudah memiliki pemenang
    private function createSoldAuction(): Auction
    {
        $auction = $this->createAuction();
        $bidder1 = $this->createUser();
        $bidder2 = $this->createUser();

        $auction->bids()->create([
            'user_id' => $bidder1->id,
            'amount' => 500000,
        ]);

        $auction->bids()->create([
            'user_id' => $bidder2->id,
            'amount' => 550000,
        ]);

        $auction->settle();

        return $auction->refresh();
    }
}
