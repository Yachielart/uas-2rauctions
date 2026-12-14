<?php

namespace Database\Seeders;

use App\Models\Auction;
use App\Models\Bid;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Admin
        $admin = new User();
        $admin->forceFill([
            'name'     => 'Administrator',
            'username' => 'admin',
            'email'    => 'admin@2rauctions.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ])->save();

        // 2. Buat 3 Akun User (Seller & Bidder)
        $ali = new User();
        $ali->forceFill([
            'name'     => 'Muhammad Ali',
            'username' => 'muhammadali',
            'email'    => 'ali@example.com',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ])->save();

        $budi = new User();
        $budi->forceFill([
            'name'     => 'Budi Santoso',
            'username' => 'budisantoso',
            'email'    => 'budi@example.com',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ])->save();

        $siti = new User();
        $siti->forceFill([
            'name'     => 'Siti Aminah',
            'username' => 'sitiaminah',
            'email'    => 'siti@example.com',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ])->save();

        // 3. Buat Barang Lelang 1 (Aktif / Approved - Dijual Ali)
        $auction1 = new Auction();
        $auction1->forceFill([
            'user_id'        => $ali->id,
            'name'           => 'Kamera Mirrorless Sony A6000',
            'category'       => 'Elektronik & Gadget',
            'description'    => 'Kamera mirrorless mulus, shutter count rendah, lengkap dengan lensa kit 16-50mm, box, dan baterai cadangan.',
            'image'          => 'frontend/assets/images/products/product-img-1.jpg',
            'starting_price' => 4500000,
            'start_time'     => now()->subDays(1),
            'end_time'       => now()->addDays(2),
            'status'         => 'approved',
            'verified_at'    => now()->subDay(),
        ])->save();

        // Penawaran pada Auction 1
        Bid::create(['auction_id' => $auction1->id, 'user_id' => $budi->id, 'amount' => 4750000]);
        Bid::create(['auction_id' => $auction1->id, 'user_id' => $siti->id, 'amount' => 5000000]);
        Bid::create(['auction_id' => $auction1->id, 'user_id' => $budi->id, 'amount' => 5150000]);

        // 4. Buat Barang Lelang 2 (Aktif / Approved - Dijual Budi, Ditawar Ali)
        $auction2 = new Auction();
        $auction2->forceFill([
            'user_id'        => $budi->id,
            'name'           => 'Laptop ASUS ROG Zephyrus G14',
            'category'       => 'Elektronik & Gadget',
            'description'    => 'Ryzen 7, RAM 16GB, SSD 512GB, RTX 3050. Kondisi terawat, cocok untuk kuliah dan gaming.',
            'image'          => 'frontend/assets/images/products/product-img-4.jpg',
            'starting_price' => 10500000,
            'start_time'     => now()->subHours(12),
            'end_time'       => now()->addDays(3),
            'status'         => 'approved',
            'verified_at'    => now()->subHours(10),
        ])->save();

        Bid::create(['auction_id' => $auction2->id, 'user_id' => $ali->id, 'amount' => 11200000]);
        Bid::create(['auction_id' => $auction2->id, 'user_id' => $siti->id, 'amount' => 11500000]);

        // 5. Buat Barang Lelang 3 (Pending Verifikasi Admin - Dijual Siti)
        $auction3 = new Auction();
        $auction3->forceFill([
            'user_id'        => $siti->id,
            'name'           => 'Sepeda Lipat Brompton M6L',
            'category'       => 'Olahraga & Hobi',
            'description'    => 'Sepeda lipat original 6 speed warna racing green, jarang dipakai, siap gowes.',
            'image'          => 'frontend/assets/images/products/product-img-3.jpg',
            'starting_price' => 18000000,
            'start_time'     => now(),
            'end_time'       => now()->addDays(5),
            'status'         => 'pending',
        ])->save();

        // 6. Buat Barang Lelang 4 (Selesai / Sold - Dimenangkan Budi)
        $auction4 = new Auction();
        $auction4->forceFill([
            'user_id'        => $ali->id,
            'name'           => 'Jam Tangan Vintage Seiko 5',
            'category'       => 'Barang Koleksi & Antik',
            'description'    => 'Jam tangan otomatis klasik tahun 1980-an, mesin akurat dan rantai original.',
            'image'          => 'frontend/assets/images/products/product-img-2.jpg',
            'starting_price' => 1200000,
            'start_time'     => now()->subDays(5),
            'end_time'       => now()->subDay(),
            'status'         => 'sold',
            'verified_at'    => now()->subDays(5),
            'payment_status' => 'paid',
            'paid_at'        => now()->subHours(6),
        ])->save();

        $winningBid = Bid::create([
            'auction_id' => $auction4->id,
            'user_id'    => $budi->id,
            'amount'     => 1850000,
        ]);

        $auction4->forceFill(['winning_bid_id' => $winningBid->id])->save();

        // 7. Buat Pesan / Diskusi Lelang (Messages)
        Message::create([
            'auction_id'  => $auction1->id,
            'sender_id'   => $budi->id,
            'receiver_id' => $ali->id,
            'message'     => 'Halo kak, untuk lensa kit-nya apakah bebas jamur dan fog?',
        ]);

        Message::create([
            'auction_id'  => $auction2->id,
            'sender_id'   => $siti->id,
            'receiver_id' => $budi->id,
            'message'     => 'Apakah charger original bawaan pabrik masih ada?',
        ]);
    }
}