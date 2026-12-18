<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BorrowingDetailSeeder extends Seeder
{
    public function run(): void
    {
        $userId = DB::table('mahasiswa')->where('NIM', '20260001')->value('id_user');
        $borrowingId = DB::table('borrowings')
            ->where('id_user', $userId)
            ->whereDate('tanggal_pinjam', '2026-09-24')
            ->value('id_borrowing');
        $bookId = DB::table('books')->where('isbn', '9786021234567')->value('id_book');

        DB::table('borrowing_details')->updateOrInsert(
            ['id_borrowing' => $borrowingId, 'id_book' => $bookId],
            [
                'jumlah' => 1,
                'status' => 'dipinjam',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}