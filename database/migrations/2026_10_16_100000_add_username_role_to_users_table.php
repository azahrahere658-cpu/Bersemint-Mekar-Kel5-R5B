<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel users sudah dibuat oleh migrasi bawaan Laravel (0001_01_01_...).
        // Di sini kita TAMBAH kolom username & role, bukan create lagi.
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'username')) {
                $table->string('username', 80)->unique()->after('name');
            }
            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role', 20)->default('customer')->after('password');
            }
        });

        // Pindahkan admin lama → users (role admin), jika tabel legacy masih ada.
        // Hash bcrypt disalin apa adanya, jadi password admin tidak berubah.
        if (Schema::hasTable('admin_users')) {
            foreach (DB::table('admin_users')->get() as $a) {
                $username = $a->username ?? ('admin-' . $a->id);
                if (DB::table('users')->where('username', $username)->exists()) {
                    continue;
                }
                DB::table('users')->insert([
                    'name'       => $a->username ?? $username,
                    'username'   => $username,
                    'email'      => Str::slug($username) . '-' . $a->id . '@admin.bersemint.local',
                    'password'   => $a->password_hash ?? $a->password,
                    'role'       => 'admin',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // orders.user_id sekarang menunjuk ke users (tamu tetap NULL).
        // Tambah FK hanya jika kolom & tabel sudah ada dan FK belum ada.
        if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'user_id')) {
            try {
                Schema::table('orders', function (Blueprint $table) {
                    $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
                });
            } catch (\Throwable $e) {
                // FK mungkin sudah ada (migrate:fresh berulang) — abaikan.
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('orders')) {
            try {
                Schema::table('orders', fn (Blueprint $t) => $t->dropForeign(['user_id']));
            } catch (\Throwable $e) {
            }
        }
        Schema::table('users', function (Blueprint $table) {
            try {
                $table->dropColumn(['username', 'role']);
            } catch (\Throwable $e) {
            }
        });
    }
};
