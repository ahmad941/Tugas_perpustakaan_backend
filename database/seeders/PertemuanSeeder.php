<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PertemuanSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pertemuan')->updateOrInsert(
            ['pertemuan_ke' => 1],
            ['tanggal' => '2026-09-30', 'created_at' => now(), 'updated_at' => now()]
        );
    }
}