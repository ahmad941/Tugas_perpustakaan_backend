<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AbsensiSeeder extends Seeder
{
    public function run(): void
    {
        $mahasiswaId = DB::table('mahasiswa')->where('NIM', '20260001')->value('id_mahasiswa');
        $pertemuanId = DB::table('pertemuan')->value('id_pertemuan');

        DB::table('absensi')->updateOrInsert(
            ['id_pertemuan' => $pertemuanId, 'id_mahasiswa' => $mahasiswaId],
            [
                'tanggal_absen' => '2026-09-30',
                'jam_masuk' => '08:00:00',
                'jam_keluar' => null,
                'status' => 'Hadir',
                'keterangan' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $sampleStudents = DB::table('mahasiswa')
            ->where('NIM', 'like', '411275520124%')
            ->orderBy('NIM')
            ->limit(20)
            ->get(['id_mahasiswa']);
        $statuses = ['Hadir', 'Hadir', 'Hadir', 'Izin', 'Sakit', 'Alpha'];

        foreach ($sampleStudents as $index => $student) {
            if (DB::table('absensi')
                ->where('id_pertemuan', $pertemuanId)
                ->where('id_mahasiswa', $student->id_mahasiswa)
                ->exists()) {
                continue;
            }

            DB::table('absensi')->insert([
                'id_pertemuan' => $pertemuanId,
                'id_mahasiswa' => $student->id_mahasiswa,
                'tanggal_absen' => '2026-09-30',
                'jam_masuk' => $statuses[$index % count($statuses)] === 'Hadir' ? sprintf('08:%02d:00', $index % 60) : null,
                'jam_keluar' => null,
                'status' => $statuses[$index % count($statuses)],
                'keterangan' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}