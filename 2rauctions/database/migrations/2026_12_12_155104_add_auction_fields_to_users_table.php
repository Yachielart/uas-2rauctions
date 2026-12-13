
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Identitas pengguna
            $table->string('username', 30)->nullable()->unique();

            // Role pengguna
            $table->enum('role', ['admin', 'user'])->default('user');

            // Permanent ban
            $table->boolean('is_blocked')->default(false);
            $table->dateTime('blocked_at')->nullable();
            $table->text('block_reason')->nullable();
        });

        // Memberikan username pada akun yang sudah ada
        DB::table('users')->select('id')->chunkById(100, function ($users) {
            foreach ($users as $user) {
                DB::table('users')
                    ->where('id', $user->id)
                    ->update(['username' => 'user_' . $user->id]);
            }
        });

        // Username wajib diisi
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 30)->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);

            $table->dropColumn([
                'username',
                'role',
                'is_blocked',
                'blocked_at',
                'block_reason'
            ]);
        });
    }
};
