<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $seeders = [
            CategorySeeder::class,
            UserSeeder::class,
            Mahasiswa::class,
            DosenSeeder::class,
            BookSeeder::class,
            BorrowingSeeder::class,
            BorrowingDetailSeeder::class,
            BorrowingDemoSeeder::class,
            PertemuanSeeder::class,
            AbsensiSeeder::class,
        ];

        if (app()->environment(['local', 'testing'])) {
            $seeders[] = AdminDemoSeeder::class;
        }

        $this->call($seeders);
    }
}