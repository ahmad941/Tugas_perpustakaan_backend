<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        $adminEmail = 'admin@krw.horizon.ac.id';
        $adminUser = DB::table('users')->where('email', $adminEmail)->first();

        if ($adminUser) {
            DB::table('users')->where('id_user', $adminUser->id_user)->update([
                'nama' => 'Admin Library',
                'role' => 'admin',
                'password' => Hash::make('admin'),
                'email_verified_at' => now(),
                'updated_at' => now(),
            ]);

            return;
        }

        $existingAdmin = DB::table('users')->where('role', 'admin')->first();

        if ($existingAdmin) {
            DB::table('users')->where('id_user', $existingAdmin->id_user)->update([
                'nama' => 'Admin Library',
                'email' => $adminEmail,
                'role' => 'admin',
                'password' => Hash::make('admin'),
                'email_verified_at' => now(),
                'updated_at' => now(),
            ]);

            return;
        }

        DB::table('users')->insert([
            'nama' => 'Admin Library',
            'email' => $adminEmail,
            'email_verified_at' => now(),
            'role' => 'admin',
            'password' => Hash::make('admin'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('users')->where('email', 'admin@krw.horizon.ac.id')->update([
            'role' => 'member',
            'email_verified_at' => null,
            'password' => Hash::make('admin'),
            'updated_at' => now(),
        ]);
    }
};
