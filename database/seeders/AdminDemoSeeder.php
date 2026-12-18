<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new RuntimeException('Akun demo admin hanya boleh disiapkan di environment local atau testing.');
        }

        $email = 'admin@krw.horizon.ac.id';
        $admin = DB::table('users')->where('email', $email)->first();

        if ($admin) {
            if ($admin->role !== 'admin') {
                throw new RuntimeException('Akun demo admin sudah digunakan oleh role lain.');
            }

            if (! Hash::check('password', $admin->password)) {
                DB::table('users')->where('id_user', $admin->id_user)->update([
                    'password' => Hash::make('password'),
                    'updated_at' => now(),
                ]);
            }

            return;
        }

        DB::table('users')->insert([
            'nama' => 'Admin Library',
            'email' => $email,
            'password' => Hash::make('password'),
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
