<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        // Seeder hanya digunakan pada environment lokal
        if (!app()->environment('local')) {
            return;
        }

        // Data akun admin dan user
        $users = [
            [
                'name' => 'Administrator',
                'username' => 'admin',
                'email' => 'admin@2rauctions.test',
                'role' => 'admin',
            ],
            [
                'name' => 'Seller Demo',
                'username' => 'seller01',
                'email' => 'seller01@2rauctions.test',
                'role' => 'user',
            ],
            [
                'name' => 'Bidder Pertama',
                'username' => 'bidder01',
                'email' => 'bidder01@2rauctions.test',
                'role' => 'user',
            ],
            [
                'name' => 'Bidder Kedua',
                'username' => 'bidder02',
                'email' => 'bidder02@2rauctions.test',
                'role' => 'user',
            ],
        ];

        // Menyimpan akun ke database
        foreach ($users as $data) {
            $user = User::firstOrNew([
                'email' => $data['email'],
            ]);

            // Lewati akun yang sudah tersedia
            if ($user->exists) {
                continue;
            }

            $user->name = $data['name'];
            $user->username = $data['username'];
            $user->password = 'password123';
            $user->role = $data['role'];
            $user->is_blocked = false;

            $user->save();
        }
    }
}
