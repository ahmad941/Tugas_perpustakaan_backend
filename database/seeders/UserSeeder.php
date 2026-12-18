<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['nama' => 'Admin Library', 'email' => 'admin@krw.horizon.ac.id', 'password' => 'password', 'role' => 'admin'],
            ['nama' => 'Mahasiswa Horizon', 'email' => 'mahasiswa.horizon.fict@krw.horizon.ac.id', 'password' => 'user123', 'role' => 'member'],
            ['nama' => 'Dosen Horizon', 'email' => 'dosen.horizon@krw.horizon.ac.id', 'password' => 'dosen123', 'role' => 'dosen'],
        ] as $user) {
            $existing = DB::table('users')->where('email', $user['email'])->first();

            if ($existing) {
                $shouldUpdatePassword = ! Hash::check($user['password'], $existing->password)
                    && ! Hash::check('admin', $existing->password);

                DB::table('users')->where('id_user', $existing->id_user)->update([
                    'nama' => $user['nama'],
                    'role' => $user['role'],
                    'password' => $shouldUpdatePassword ? Hash::make($user['password']) : $existing->password,
                    'updated_at' => now(),
                ]);

                continue;
            }

            DB::table('users')->insert([
                'nama' => $user['nama'],
                'email' => $user['email'],
                'password' => Hash::make($user['password']),
                'role' => $user['role'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}