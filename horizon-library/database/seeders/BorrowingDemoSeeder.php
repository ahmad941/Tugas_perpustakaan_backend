<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class BorrowingDemoSeeder extends Seeder
{
    public function run(): void
    {
        $studentUserIds = DB::table('users')
            ->join('mahasiswa', 'mahasiswa.id_user', '=', 'users.id_user')
            ->where('mahasiswa.NIM', 'like', '411275520124%')
            ->orderBy('mahasiswa.NIM')
            ->limit(15)
            ->pluck('users.id_user')
            ->all();
        $lecturerUserIds = DB::table('users')
            ->join('dosen', 'dosen.id_user', '=', 'users.id_user')
            ->where('dosen.NIDN', 'like', 'DEMO-DOSEN-%')
            ->orderBy('dosen.id_dosen')
            ->limit(5)
            ->pluck('users.id_user')
            ->all();
        $borrowerIds = array_merge($studentUserIds, $lecturerUserIds);
        $books = DB::table('books')
            ->where('book_type', 'fisik')
            ->where('stok', '>', 0)
            ->orderByDesc('stok')
            ->orderBy('id_book')
            ->limit(20)
            ->get(['id_book']);

        if (count($borrowerIds) < 20 || $books->count() < 20) {
            throw new RuntimeException('Seeder peminjaman demo membutuhkan 15 mahasiswa contoh, 5 dosen contoh, dan 20 buku fisik dengan stok tersedia.');
        }

        $returnDelays = [0, 1, 3, 0, 2, 4, 0, 5];

        DB::transaction(function () use ($borrowerIds, $books, $returnDelays): void {
            foreach (range(0, 19) as $index) {
                $borrowDate = match (true) {
                    $index < 8 => date('Y-m-d', strtotime('2026-09-20 +'.$index.' days')),
                    $index < 14 => date('Y-m-d', strtotime('2026-10-18 +'.($index - 8).' days')),
                    default => date('Y-m-d', strtotime('2026-10-01 +'.($index - 14).' days')),
                };
                $dueDate = date('Y-m-d', strtotime($borrowDate.' +7 days'));
                $returnedAt = $index < 8
                    ? date('Y-m-d', strtotime($dueDate.' +'.$returnDelays[$index].' days'))
                    : null;
                $status = $index < 8 ? 'dikembalikan' : ($index < 14 ? 'dipinjam' : 'terlambat');
                $borrowerId = $borrowerIds[$index];
                $bookId = $books[$index]->id_book;

                $existingBorrowing = DB::table('borrowings')
                    ->where('id_user', $borrowerId)
                    ->whereDate('tanggal_pinjam', $borrowDate)
                    ->first();

                if ($existingBorrowing) {
                    $existingDetails = DB::table('borrowing_details')
                        ->where('id_borrowing', $existingBorrowing->id_borrowing)
                        ->get();
                    $existingDetail = $existingDetails->first();

                    if (
                        $existingDetail
                        && $existingDetails->count() === 1
                        && $existingBorrowing->tanggal_kembali === $dueDate
                        && $existingBorrowing->returned_at === $returnedAt
                        && $existingBorrowing->status === $status
                        && (int) $existingDetail->jumlah === 1
                        && $existingDetail->status === $status
                        && DB::table('books')->where('id_book', $existingDetail->id_book)->where('book_type', 'fisik')->exists()
                    ) {
                        continue;
                    }

                    throw new RuntimeException("Peminjaman demo untuk pengguna {$borrowerId} pada {$borrowDate} sudah ada dengan data berbeda; tidak ada data yang ditimpa.");
                }

                if ($returnedAt === null) {
                    $book = DB::table('books')->where('id_book', $bookId)->lockForUpdate()->first();

                    if (!$book || $book->stok < 1) {
                        throw new RuntimeException("Stok buku {$bookId} tidak cukup untuk menambahkan peminjaman demo.");
                    }

                    DB::table('books')->where('id_book', $bookId)->decrement('stok');
                }

                $borrowingId = DB::table('borrowings')->insertGetId([
                    'id_user' => $borrowerId,
                    'tanggal_pinjam' => $borrowDate,
                    'tanggal_kembali' => $dueDate,
                    'returned_at' => $returnedAt,
                    'status' => $status,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('borrowing_details')->insert([
                    'id_borrowing' => $borrowingId,
                    'id_book' => $bookId,
                    'jumlah' => 1,
                    'status' => $status,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });
    }
}
