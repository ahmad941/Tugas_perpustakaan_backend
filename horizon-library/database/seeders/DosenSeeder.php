<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class DosenSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $userId = DB::table('dosen')->where('NIDN', '0012345678')->value('id_user')
                ?? DB::table('users')->where('email', 'dosen.horizon@krw.horizon.ac.id')->value('id_user');

            if ($userId === null) {
                throw new RuntimeException('Akun dosen utama tidak ditemukan. Jalankan UserSeeder terlebih dahulu.');
            }

            DB::table('dosen')->updateOrInsert(
                ['NIDN' => '0012345678'],
                [
                    'id_user' => $userId,
                    'nama' => 'Dosen Horizon',
                    'prodi' => 'Teknik Informatika',
                    'status' => 'Aktif',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            $lecturers = [
                ['nama' => 'Dr. Andi Pratama, M.Kom.', 'email_name' => 'andi.pratama', 'prodi' => 'Teknik Informatika · Rekayasa Perangkat Lunak'],
                ['nama' => 'Siti Rahmawati, M.Kom.', 'email_name' => 'siti.rahmawati', 'prodi' => 'Teknik Informatika · Data Science'],
                ['nama' => 'Budi Santoso, M.T.', 'email_name' => 'budi.santoso', 'prodi' => 'Teknik Informatika · Jaringan Komputer'],
                ['nama' => 'Rina Puspitasari, M.Kom.', 'email_name' => 'rina.puspitasari', 'prodi' => 'Sistem Informasi · Analisis Sistem'],
                ['nama' => 'Dedi Kurniawan, M.Kom.', 'email_name' => 'dedi.kurniawan', 'prodi' => 'Teknik Informatika · Kecerdasan Buatan'],
                ['nama' => 'Nur Aisyah, M.T.', 'email_name' => 'nur.aisyah', 'prodi' => 'Teknik Informatika · Keamanan Siber'],
                ['nama' => 'Agus Setiawan, M.Kom.', 'email_name' => 'agus.setiawan', 'prodi' => 'Sistem Informasi · Basis Data'],
                ['nama' => 'Maya Lestari, M.Kom.', 'email_name' => 'maya.lestari', 'prodi' => 'Teknik Informatika · Interaksi Manusia dan Komputer'],
                ['nama' => 'Fajar Hidayat, M.T.', 'email_name' => 'fajar.hidayat', 'prodi' => 'Teknik Informatika · Komputasi Awan'],
                ['nama' => 'Dewi Anggraini, M.Kom.', 'email_name' => 'dewi.anggraini', 'prodi' => 'Teknik Informatika · Pengolahan Citra'],
            ];

            foreach ($lecturers as $index => $lecturer) {
                $nidn = 'DEMO-DOSEN-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT);
                $existingLecturer = DB::table('dosen')->where('NIDN', $nidn)->first();

                if ($existingLecturer) {
                    continue;
                }

                $email = $lecturer['email_name'].'@krw.horizon.ac.id';
                $existingUser = DB::table('users')->where('email', $email)->first();

                if ($existingUser) {
                    if ($existingUser->role !== 'dosen') {
                        throw new RuntimeException("Tidak dapat menambahkan dosen contoh {$email}: email sudah dipakai oleh role lain.");
                    }

                    $linkedLecturer = DB::table('dosen')->where('id_user', $existingUser->id_user)->first();

                    if ($linkedLecturer) {
                        if ($linkedLecturer->NIDN === $nidn) {
                            continue;
                        }

                        throw new RuntimeException("Tidak dapat menambahkan dosen contoh {$email}: akun sudah terhubung ke data dosen lain.");
                    }

                    $lecturerUserId = $existingUser->id_user;
                } else {
                    $lecturerUserId = null;
                }

                if (DB::table('dosen')->where('NIDN', $nidn)->exists()) {
                    throw new RuntimeException("Tidak dapat menambahkan dosen contoh {$email}: NIDN demo {$nidn} sudah digunakan.");
                }

                if ($lecturerUserId === null) {
                    $lecturerUserId = DB::table('users')->insertGetId([
                        'nama' => $lecturer['nama'],
                        'email' => $email,
                        'password' => Hash::make(Str::random(64)),
                        'role' => 'dosen',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('dosen')->insert([
                    'id_user' => $lecturerUserId,
                    'NIDN' => $nidn,
                    'nama' => $lecturer['nama'],
                    'prodi' => $lecturer['prodi'],
                    'status' => 'Aktif',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });
    }
}