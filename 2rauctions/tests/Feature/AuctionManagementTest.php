<?php

namespace Tests\Feature;

use App\Models\Auction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuctionManagementTest extends TestCase
{
    use RefreshDatabase;

    // Seller dapat mengedit lelang pending
    public function test_seller_can_update_pending_auction(): void
    {
        $seller = User::factory()->create([
    'role' => 'user',
]);
        $auction = $this->createAuction($seller);

        $response = $this->actingAs($seller)->put(
            route('my-auctions.update', $auction),
            $this->auctionData([
                'name' => 'Kamera Updated',
                'image' => null,
            ])
        );

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('my-auctions.index'));

        $this->assertDatabaseHas('auctions', [
            'id' => $auction->id,
            'name' => 'Kamera Updated',
            'status' => 'pending',
            'image' => 'auctions/test.png',
        ]);
    }

    // Lelang approved tidak dapat diedit
    public function test_seller_cannot_update_approved_auction(): void
    {
        $seller = User::factory()->create([
    'role' => 'user',
]);
        $auction = $this->createAuction($seller, 'approved');

        $response = $this->actingAs($seller)->put(
            route('my-auctions.update', $auction),
            $this->auctionData()
        );

        $response->assertForbidden();

        $this->assertSame('approved', $auction->refresh()->status);
    }

    // User tidak dapat mengedit barang milik orang lain
    public function test_user_cannot_update_another_users_auction(): void
    {
        $seller = User::factory()->create([
    'role' => 'user',
]);
        $otherUser = User::factory()->create([
    'role' => 'user',
]);

        $auction = $this->createAuction($seller);

        $response = $this->actingAs($otherUser)->put(
            route('my-auctions.update', $auction),
            $this->auctionData()
        );

        $response->assertForbidden();
    }

    // Seller dapat membatalkan lelang tanpa penawaran
    public function test_seller_can_cancel_auction_without_bids(): void
    {
        $seller = User::factory()->create([
    'role' => 'user',
]);
        $auction = $this->createAuction($seller, 'approved');

        $response = $this->actingAs($seller)->patch(
            route('my-auctions.cancel', $auction)
        );

        $response->assertRedirect(route('my-auctions.index'));

        $this->assertSame('cancelled', $auction->refresh()->status);
    }

    // Lelang yang memiliki penawaran tidak dapat dibatalkan
    public function test_seller_cannot_cancel_auction_with_bids(): void
    {
        $seller =User::factory()->create([
    'role' => 'user',
]);
        $bidder = User::factory()->create([
    'role' => 'user',
]);

        $auction = $this->createAuction($seller, 'approved');

        $auction->forceFill([
            'start_time' => now()->subHour(),
            'end_time' => now()->addHour(),
        ])->save();

        $auction->bids()->create([
            'user_id' => $bidder->id,
            'amount' => 500000,
        ]);

        $response = $this->actingAs($seller)->patch(
            route('my-auctions.cancel', $auction)
        );

        $response->assertSessionHasErrors('cancel');

        $this->assertSame('approved', $auction->refresh()->status);
        $this->assertSame(1, $auction->bids()->count());
    }

    // Seller dapat mengganti gambar barang
    public function test_seller_can_replace_auction_image(): void
    {
        Storage::fake('public');

        $seller = User::factory()->create([
    'role' => 'user',
]);
        $auction = $this->createAuction($seller);

        $oldImage = $auction->image;

        Storage::disk('public')->put($oldImage, 'Old image');

        $newImage = UploadedFile::fake()->createWithContent(
            'new-image.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aG1sAAAAASUVORK5CYII=')
        );

        $response = $this->actingAs($seller)->put(
            route('my-auctions.update', $auction),
            $this->auctionData([
                'image' => $newImage,
            ])
        );

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('my-auctions.index'));

        $auction->refresh();

        $this->assertNotSame($oldImage, $auction->image);

        Storage::disk('public')->assertExists($auction->image);
        Storage::disk('public')->assertMissing($oldImage);
    }

    // Helper untuk membuat lelang dummy
   // Helper untuk membuat lelang dummy (UTC)
    private function createAuction(
        User $seller,
        string $status = 'pending'
    ): Auction {
        $auction = $seller->auctions()->create(
            $this->auctionData([
                'image' => 'auctions/test.png',
                'start_time' => now()->addHour(),
                'end_time' => now()->addHours(2),
            ])
        );

        $auction->forceFill([
            'status' => $status,
        ])->save();

        return $auction;
    }

    // Helper untuk data input lelang (WIB)
    private function auctionData(array $overrides = []): array
    {
        return array_replace([
            'name' => 'Kamera Testing',
            'category' => 'Elektronik',
            'description' => 'Barang untuk automated testing',
            'starting_price' => 500000,
            'start_time' => now()->timezone('Asia/Jakarta')->addHour()->format('Y-m-d\TH:i'),
            'end_time' => now()->timezone('Asia/Jakarta')->addHours(2)->format('Y-m-d\TH:i'),
        ], $overrides);
    }
}
