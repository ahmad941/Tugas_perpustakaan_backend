<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AisyaLibraryDemoSeeder extends Seeder
{
    private const USER_ID = 41;

    private const USER_EMAIL = 'aisya.anggraini.fict@krw.horizon.ac.id';

    private const BOOKS = [
        1 => 'Dasar-Dasar Pemrograman',
        2 => 'Belajar Database PostgreSQL',
        3 => 'Pengantar Pendidikan',
    ];

    private const LOANS = [
        [
            'tanggal_pinjam' => '2026-10-01',
            'tanggal_kembali' => '2026-10-08',
            'returned_at' => '2026-10-08',
            'status' => 'dikembalikan',
            'id_book' => 1,
        ],
        [
            'tanggal_pinjam' => '2026-10-10',
            'tanggal_kembali' => '2026-10-17',
            'returned_at' => '2026-10-17',
            'status' => 'dikembalikan',
            'id_book' => 2,
        ],
        [
            'tanggal_pinjam' => '2026-10-20',
            'tanggal_kembali' => '2026-10-27',
            'returned_at' => null,
            'status' => 'dipinjam',
            'id_book' => 3,
        ],
    ];

    public function run(): void
    {
        DB::transaction(function (): void {
            $user = DB::table('users')
                ->where('id_user', self::USER_ID)
                ->where('email', self::USER_EMAIL)
                ->where('role', 'member')
                ->lockForUpdate()
                ->first();

            if (! $user) {
                throw new RuntimeException('Seeder demo dibatalkan: akun member Aisya ID 41 tidak cocok atau tidak ditemukan.');
            }

            $books = DB::table('books')
                ->whereIn('id_book', array_keys(self::BOOKS))
                ->get(['id_book', 'judul', 'book_type'])
                ->keyBy('id_book');

            foreach (self::BOOKS as $bookId => $title) {
                $book = $books->get($bookId);

                if (! $book || $book->judul !== $title || $book->book_type !== 'fisik') {
                    throw new RuntimeException("Seeder demo dibatalkan: buku fisik ID {$bookId} tidak cocok dengan katalog.");
                }
            }

            foreach (self::LOANS as $loan) {
                $existingBorrowing = DB::table('borrowings')
                    ->where('id_user', self::USER_ID)
                    ->whereDate('tanggal_pinjam', $loan['tanggal_pinjam'])
                    ->lockForUpdate()
                    ->first();

                if ($existingBorrowing) {
                    $details = DB::table('borrowing_details')
                        ->where('id_borrowing', $existingBorrowing->id_borrowing)
                        ->get();
                    $detail = $details->first();

                    if (
                        $details->count() === 1
                        && $detail
                        && $existingBorrowing->tanggal_kembali === $loan['tanggal_kembali']
                        && $existingBorrowing->returned_at === $loan['returned_at']
                        && $existingBorrowing->status === $loan['status']
                        && (int) $detail->id_book === $loan['id_book']
                        && (int) $detail->jumlah === 1
                        && $detail->status === $loan['status']
                    ) {
                        continue;
                    }

                    throw new RuntimeException(
                        'Seeder demo dibatalkan: transaksi Aisya pada '.$loan['tanggal_pinjam'].' sudah ada dengan data berbeda.'
                    );
                }

                if ($loan['returned_at'] === null) {
                    $book = DB::table('books')
                        ->where('id_book', $loan['id_book'])
                        ->where('book_type', 'fisik')
                        ->lockForUpdate()
                        ->first();

                    if (! $book || $book->stok < 1) {
                        throw new RuntimeException("Seeder demo dibatalkan: stok buku ID {$loan['id_book']} tidak mencukupi.");
                    }

                    DB::table('books')
                        ->where('id_book', $loan['id_book'])
                        ->decrement('stok');
                }

                $borrowingId = DB::table('borrowings')->insertGetId([
                    'id_user' => self::USER_ID,
                    'tanggal_pinjam' => $loan['tanggal_pinjam'],
                    'tanggal_kembali' => $loan['tanggal_kembali'],
                    'returned_at' => $loan['returned_at'],
                    'status' => $loan['status'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('borrowing_details')->insert([
                    'id_borrowing' => $borrowingId,
                    'id_book' => $loan['id_book'],
                    'jumlah' => 1,
                    'status' => $loan['status'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            foreach (array_keys(self::BOOKS) as $bookId) {
                $favoriteExists = DB::table('book_favorites')
                    ->where('id_user', self::USER_ID)
                    ->where('id_book', $bookId)
                    ->exists();

                if (! $favoriteExists) {
                    DB::table('book_favorites')->insert([
                        'id_user' => self::USER_ID,
                        'id_book' => $bookId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });
    }
}
