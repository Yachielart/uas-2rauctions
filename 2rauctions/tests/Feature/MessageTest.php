<?php

namespace Tests\Feature;

use App\Models\Auction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MessageTest extends TestCase
{
    use RefreshDatabase;

    // Bidder dapat mengirim pesan kepada seller
    public function test_bidder_can_message_seller(): void
    {
        $seller = $this->createUser();
        $bidder = $this->createUser();
        $auction = $this->createAuction($seller);

        $response = $this->actingAs($bidder)->post(
            route('messages.store', [$auction, $seller]),
            ['message' => 'Apakah barang masih tersedia?']
        );

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(
            route('messages.show', [$auction, $seller])
        );

        $this->assertDatabaseHas('messages', [
            'auction_id' => $auction->id,
            'sender_id' => $bidder->id,
            'receiver_id' => $seller->id,
            'message' => 'Apakah barang masih tersedia?',
            'read_at' => null,
        ]);
    }

    // Seller dapat membalas pesan bidder
    public function test_seller_can_reply_to_bidder(): void
    {
        $seller = $this->createUser();
        $bidder = $this->createUser();
        $auction = $this->createAuction($seller);

        $auction->messages()->create([
            'sender_id' => $bidder->id,
            'receiver_id' => $seller->id,
            'message' => 'Apakah barang masih tersedia?',
        ]);

        $response = $this->actingAs($seller)->post(
            route('messages.store', [$auction, $bidder]),
            ['message' => 'Ya, barang masih tersedia.']
        );

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(
            route('messages.show', [$auction, $bidder])
        );

        $this->assertDatabaseHas('messages', [
            'auction_id' => $auction->id,
            'sender_id' => $seller->id,
            'receiver_id' => $bidder->id,
            'message' => 'Ya, barang masih tersedia.',
        ]);

        $this->assertSame(2, $auction->messages()->count());
    }

    // Chat antarbidder tidak diperbolehkan
    public function test_bidder_cannot_message_another_bidder(): void
    {
        $seller = $this->createUser();
        $bidder1 = $this->createUser();
        $bidder2 = $this->createUser();
        $auction = $this->createAuction($seller);

        $response = $this->actingAs($bidder1)->post(
            route('messages.store', [$auction, $bidder2]),
            ['message' => 'Testing chat antarbidder']
        );

        $response->assertForbidden();

        $this->assertDatabaseCount('messages', 0);
    }

    // User tidak dapat mengirim pesan kepada dirinya sendiri
    public function test_user_cannot_message_themselves(): void
    {
        $seller = $this->createUser();
        $auction = $this->createAuction($seller);

        $response = $this->actingAs($seller)->post(
            route('messages.store', [$auction, $seller]),
            ['message' => 'Testing chat sendiri']
        );

        $response->assertNotFound();

        $this->assertDatabaseCount('messages', 0);
    }

    // Chat tidak tersedia pada lelang pending
    public function test_user_cannot_message_on_pending_auction(): void
    {
        $seller = $this->createUser();
        $bidder = $this->createUser();
        $auction = $this->createAuction($seller, 'pending');

        $response = $this->actingAs($bidder)->post(
            route('messages.store', [$auction, $seller]),
            ['message' => 'Testing lelang pending']
        );

        $response->assertNotFound();

        $this->assertDatabaseCount('messages', 0);
    }

    // Pesan kosong tidak dapat dikirim
    public function test_empty_message_is_rejected(): void
    {
        $seller = $this->createUser();
        $bidder = $this->createUser();
        $auction = $this->createAuction($seller);

        $response = $this->actingAs($bidder)->post(
            route('messages.store', [$auction, $seller]),
            ['message' => '']
        );

        $response->assertSessionHasErrors('message');

        $this->assertDatabaseCount('messages', 0);
    }

    // Helper akun dummy
    private function createUser(): User
    {
        return User::factory()->create([
            'role' => 'user',
        ]);
    }

    // Helper data lelang
    private function createAuction(
        User $seller,
        string $status = 'approved'
    ): Auction {
        $auction = $seller->auctions()->create([
            'name' => 'Kamera Testing',
            'category' => 'Elektronik',
            'description' => 'Testing private chat',
            'image' => 'auctions/test.png',
            'starting_price' => 500000,
            'start_time' => now()->subHour(),
            'end_time' => now()->addHour(),
        ]);

        $auction->forceFill([
            'status' => $status,
        ])->save();

        return $auction;
    }
}
