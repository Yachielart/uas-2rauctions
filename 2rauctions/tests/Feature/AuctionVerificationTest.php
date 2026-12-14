<?php

namespace Tests\Feature;

use App\Models\Auction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuctionVerificationTest extends TestCase
{
    use RefreshDatabase;

    // Seller mengajukan barang lelang baru
    public function test_seller_can_create_auction(): void
    {
        Storage::fake('public');

        $seller = User::factory()->create([
            'role' => 'user',
        ]);

        $response = $this->actingAs($seller)->post('/my-auctions', [
            'name' => 'Kamera Testing',
            'category' => 'Elektronik',
            'description' => 'Kamera untuk testing',
            'image' => UploadedFile::fake()->createWithContent(
                'kamera.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aG1sAAAAASUVORK5CYII=')
            ),
            'starting_price' => 500000,
            'start_time' => now()->addHour()->toDateTimeString(),
            'end_time' => now()->addHours(2)->toDateTimeString(),
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('my-auctions.index'));

        $this->assertDatabaseHas('auctions', [
            'name' => 'Kamera Testing',
            'user_id' => $seller->id,
            'starting_price' => 500000,
            'status' => 'pending',
        ]);

        $auction = Auction::where('name', 'Kamera Testing')->firstOrFail();

        Storage::disk('public')->assertExists($auction->image);
    }

    // Admin menyetujui lelang
    public function test_admin_can_approve_auction(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $auction = $this->createAuction();

        $response = $this->actingAs($admin)->post(
            route('admin.verifications.approve', $auction)
        );

        $response->assertRedirect(route('admin.verifications.index'));

        $auction->refresh();

        $this->assertSame('approved', $auction->status);
        $this->assertNotNull($auction->verified_at);
    }

    // Admin menolak lelang dengan alasan
    public function test_admin_can_reject_auction(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $auction = $this->createAuction();

        $response = $this->actingAs($admin)->post(
            route('admin.verifications.reject', $auction),
            ['admin_note' => 'Deskripsi barang kurang lengkap']
        );

        $response->assertRedirect(route('admin.verifications.index'));

        $this->assertDatabaseHas('auctions', [
            'id' => $auction->id,
            'status' => 'rejected',
            'admin_note' => 'Deskripsi barang kurang lengkap',
        ]);
    }

    // Lelang kedaluwarsa tidak dapat disetujui
    public function test_admin_cannot_approve_expired_auction(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $auction = $this->createAuction();

        $auction->forceFill([
            'start_time' => now()->subHours(2),
            'end_time' => now()->subHour(),
        ])->save();

        $response = $this->actingAs($admin)->post(
            route('admin.verifications.approve', $auction)
        );

        $response->assertSessionHasErrors('status');

        $this->assertSame('pending', $auction->refresh()->status);
    }

    // Lelang tidak dapat diverifikasi ulang
    public function test_admin_cannot_verify_approved_auction_again(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $auction = $this->createAuction();

        $auction->forceFill([
            'status' => 'approved',
            'verified_at' => now(),
        ])->save();

        $response = $this->actingAs($admin)->post(
            route('admin.verifications.reject', $auction),
            ['admin_note' => 'Testing verifikasi ulang']
        );

        $response->assertForbidden();

        $this->assertSame('approved', $auction->refresh()->status);
    }

    // Helper untuk membuat data lelang dummy
    private function createAuction(): Auction
    {
        $seller = User::factory()->create([
            'role' => 'user',
        ]);

        return $seller->auctions()->create([
            'name' => 'Barang Testing',
            'category' => 'Elektronik',
            'description' => 'Barang untuk automated testing',
            'image' => 'auctions/test.png',
            'starting_price' => 500000,
            'start_time' => now()->addHour(),
            'end_time' => now()->addHours(2),
        ]);
    }
}
