<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['nama_category' => 'Teknologi', 'deskripsi' => 'Buku tentang teknologi dan komputer'],
            ['nama_category' => 'Pendidikan', 'deskripsi' => 'Buku tentang pendidikan dan pembelajaran'],
            ['nama_category' => 'Novel', 'deskripsi' => 'Buku cerita dan novel'],
            ['nama_category' => 'Pemrograman', 'deskripsi' => 'Buku dan referensi pengembangan perangkat lunak'],
            ['nama_category' => 'Basis Data', 'deskripsi' => 'Referensi perancangan, implementasi, dan pengelolaan basis data'],
            ['nama_category' => 'Jaringan Komputer', 'deskripsi' => 'Buku dan modul jaringan komputer'],
            ['nama_category' => 'Kecerdasan Buatan', 'deskripsi' => 'Referensi kecerdasan buatan, pembelajaran mesin, dan data'],
            ['nama_category' => 'Sistem Informasi', 'deskripsi' => 'Analisis, perancangan, dan pengembangan sistem informasi'],
            ['nama_category' => 'Pengembangan Diri', 'deskripsi' => 'Bacaan motivasi dan pengembangan kemampuan mahasiswa'],
            ['nama_category' => 'Skripsi & Tugas Akhir', 'deskripsi' => 'Contoh dokumen akademik berlabel dan referensi tugas akhir'],
            ['nama_category' => 'Magang & PKL', 'deskripsi' => 'Contoh laporan magang, kerja praktik, dan PKL'],
            ['nama_category' => 'Jurnal & Penelitian', 'deskripsi' => 'Jurnal, artikel ilmiah, dan panduan penelitian'],
            ['nama_category' => 'Modul Praktikum', 'deskripsi' => 'Modul praktikum dan panduan pembelajaran perkuliahan'],
            ['nama_category' => 'Referensi Umum', 'deskripsi' => 'Buku pengetahuan umum dan referensi lintas bidang'],
        ] as $category) {
            if (DB::table('categories')->where('nama_category', $category['nama_category'])->exists()) {
                continue;
            }

            DB::table('categories')->insert([
                ...$category,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}