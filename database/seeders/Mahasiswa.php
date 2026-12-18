<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class Mahasiswa extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $userId = DB::table('mahasiswa')->where('NIM', '20260001')->value('id_user')
                ?? DB::table('users')->where('email', 'mahasiswa.horizon.fict@krw.horizon.ac.id')->value('id_user');

            if (!DB::table('mahasiswa')->where('NIM', '20260001')->exists()) {
                if ($userId === null) {
                    throw new RuntimeException('Akun mahasiswa utama tidak ditemukan. Jalankan UserSeeder terlebih dahulu.');
                }

                DB::table('mahasiswa')->insert([
                    'id_user' => $userId,
                    'nama' => 'Mahasiswa Horizon',
                    'NIM' => '20260001',
                    'prodi' => 'Teknik Informatika',
                    'angkatan' => '2026',
                    'status' => 'Aktif',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

        $students = [
            ['nama' => 'Alya Putri Ramadhani', 'prodi' => 'Teknik Informatika', 'angkatan' => '2024', 'status' => 'Aktif'],
            ['nama' => 'Bagas Pratama Wijaya', 'prodi' => 'Sistem Informasi', 'angkatan' => '2023', 'status' => 'Aktif'],
            ['nama' => 'Citra Maharani', 'prodi' => 'Manajemen Informatika', 'angkatan' => '2025', 'status' => 'Aktif'],
            ['nama' => 'Dimas Aditya Nugraha', 'prodi' => 'Teknik Informatika', 'angkatan' => '2022', 'status' => 'Aktif'],
            ['nama' => 'Eka Safitri Lestari', 'prodi' => 'Sistem Informasi', 'angkatan' => '2024', 'status' => 'Aktif'],
            ['nama' => 'Farhan Rizky Prakoso', 'prodi' => 'Teknik Informatika', 'angkatan' => '2023', 'status' => 'Aktif'],
            ['nama' => 'Gita Ayu Permatasari', 'prodi' => 'Manajemen Informatika', 'angkatan' => '2022', 'status' => 'Aktif'],
            ['nama' => 'Hafiz Ramadhan', 'prodi' => 'Teknik Informatika', 'angkatan' => '2025', 'status' => 'Aktif'],
            ['nama' => 'Intan Nur Aini', 'prodi' => 'Sistem Informasi', 'angkatan' => '2023', 'status' => 'Aktif'],
            ['nama' => 'Jovan Mahendra Putra', 'prodi' => 'Teknik Informatika', 'angkatan' => '2024', 'status' => 'Aktif'],
            ['nama' => 'Kirana Sekar Wulandari', 'prodi' => 'Manajemen Informatika', 'angkatan' => '2025', 'status' => 'Aktif'],
            ['nama' => 'Luthfi Akbar Firmansyah', 'prodi' => 'Sistem Informasi', 'angkatan' => '2022', 'status' => 'Aktif'],
            ['nama' => 'Maya Puspita Sari', 'prodi' => 'Teknik Informatika', 'angkatan' => '2023', 'status' => 'Aktif'],
            ['nama' => 'Naufal Fadliansyah', 'prodi' => 'Manajemen Informatika', 'angkatan' => '2024', 'status' => 'Aktif'],
            ['nama' => 'Oktavia Rahmawati', 'prodi' => 'Sistem Informasi', 'angkatan' => '2025', 'status' => 'Aktif'],
            ['nama' => 'Putra Bima Saputra', 'prodi' => 'Teknik Informatika', 'angkatan' => '2022', 'status' => 'Aktif'],
            ['nama' => 'Qonita Zahra Nabila', 'prodi' => 'Sistem Informasi', 'angkatan' => '2024', 'status' => 'Aktif'],
            ['nama' => 'Rafi Dwi Kurniawan', 'prodi' => 'Manajemen Informatika', 'angkatan' => '2023', 'status' => 'Aktif'],
            ['nama' => 'Salsabila Anindya Putri', 'prodi' => 'Teknik Informatika', 'angkatan' => '2025', 'status' => 'Cuti'],
            ['nama' => 'Teguh Arya Pamungkas', 'prodi' => 'Sistem Informasi', 'angkatan' => '2022', 'status' => 'Aktif'],
            ['nama' => 'Ulya Fitri Handayani', 'prodi' => 'Teknik Informatika', 'angkatan' => '2024', 'status' => 'Aktif'],
            ['nama' => 'Vino Alfarizi', 'prodi' => 'Manajemen Informatika', 'angkatan' => '2023', 'status' => 'Aktif'],
            ['nama' => 'Wulan Pertiwi Kusuma', 'prodi' => 'Sistem Informasi', 'angkatan' => '2025', 'status' => 'Aktif'],
            ['nama' => 'Yoga Prasetyo', 'prodi' => 'Teknik Informatika', 'angkatan' => '2022', 'status' => 'Aktif'],
        ];

        foreach ($students as $index => $student) {
            $legacyNim = '2024'.str_pad((string) ($index + 2), 4, '0', STR_PAD_LEFT);
            $nim = '411275520124'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT);
            $email = strtolower(Str::slug($student['nama'], '.')).'.fict@krw.horizon.ac.id';
            $existingUser = DB::table('users')->where('email', $email)->first();
            $existingStudent = DB::table('mahasiswa')->where('NIM', $nim)->first();

            if ($existingStudent) {
                if ($existingStudent->id_user === null) {
                    throw new RuntimeException("Data mahasiswa {$nim} tidak terhubung dengan akun pengguna.");
                }

                continue;
            }

            if ($existingUser) {
                if ($existingUser->role !== 'member') {
                    throw new RuntimeException("Tidak dapat membuat data contoh {$nim}: email akun {$email} sudah digunakan.");
                }

                $studentUserId = $existingUser->id_user;
                $linkedStudent = DB::table('mahasiswa')->where('id_user', $studentUserId)->first();

                if ($linkedStudent) {
                    if ($linkedStudent->NIM === $nim) {
                        continue;
                    }

                    if ($linkedStudent->NIM !== $legacyNim) {
                        throw new RuntimeException("Tidak dapat memperbarui NIM akun contoh {$email}: NIM yang ada bukan NIM contoh lama yang diharapkan.");
                    }

                    if (DB::table('mahasiswa')->where('NIM', $nim)->where('id_mahasiswa', '!=', $linkedStudent->id_mahasiswa)->exists()) {
                        throw new RuntimeException("Tidak dapat memperbarui NIM akun contoh {$email}: NIM {$nim} sudah digunakan.");
                    }

                    DB::table('mahasiswa')
                        ->where('id_mahasiswa', $linkedStudent->id_mahasiswa)
                        ->update(['NIM' => $nim, 'updated_at' => now()]);

                    continue;
                }
            } else {
                $studentUserId = null;
            }

            if (DB::table('mahasiswa')->where('NIM', $nim)->exists()) {
                throw new RuntimeException("Tidak dapat membuat data contoh {$nim}: NIM sudah digunakan oleh mahasiswa lain.");
            }

            if ($studentUserId === null) {
                $studentUserId = DB::table('users')->insertGetId([
                    'nama' => $student['nama'],
                    'email' => $email,
                    'password' => Hash::make(Str::random(64)),
                    'role' => 'member',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('mahasiswa')->insert([
                'id_user' => $studentUserId,
                'NIM' => $nim,
                'nama' => $student['nama'],
                'prodi' => $student['prodi'],
                'angkatan' => $student['angkatan'],
                'status' => $student['status'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        });
    }
}