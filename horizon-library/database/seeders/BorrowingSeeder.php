<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BorrowingSeeder extends Seeder
{
    public function run(): void
    {
        $userId = DB::table('mahasiswa')->where('NIM', '20260001')->value('id_user');

        DB::table('borrowings')->updateOrInsert(
            ['id_user' => $userId, 'tanggal_pinjam' => '2026-09-24'],
            [
                'tanggal_kembali' => '2026-10-01',
                'returned_at' => null,
                'status' => 'dipinjam',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}