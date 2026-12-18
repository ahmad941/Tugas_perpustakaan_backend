<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pertemuan', function (Blueprint $table) {
            if (! Schema::hasColumn('pertemuan', 'session_name')) {
                $table->string('session_name')->nullable()->after('id_pertemuan');
            }

            if (! Schema::hasColumn('pertemuan', 'kode_absensi')) {
                $table->string('kode_absensi')->nullable()->unique()->after('tanggal');
            }

            if (! Schema::hasColumn('pertemuan', 'waktu_mulai')) {
                $table->dateTime('waktu_mulai')->nullable()->after('tanggal');
            }

            if (! Schema::hasColumn('pertemuan', 'waktu_selesai')) {
                $table->dateTime('waktu_selesai')->nullable()->after('waktu_mulai');
            }

            if (! Schema::hasColumn('pertemuan', 'status')) {
                $table->string('status')->default('inactive')->after('waktu_selesai');
            }

            if (! Schema::hasColumn('pertemuan', 'qr_payload')) {
                $table->text('qr_payload')->nullable()->after('status');
            }
        });

        if (! Schema::hasIndex('absensi', 'absensi_pertemuan_mahasiswa_unique', 'unique')
            && ! Schema::hasIndex('absensi', ['id_pertemuan', 'id_mahasiswa'], 'unique')) {
            $hasDuplicateAttendance = DB::table('absensi')
                ->select('id_pertemuan', 'id_mahasiswa')
                ->groupBy('id_pertemuan', 'id_mahasiswa')
                ->havingRaw('COUNT(*) > 1')
                ->exists();

            if ($hasDuplicateAttendance) {
                Log::warning('Skipped unique attendance index because existing duplicate attendance records were found.');
            } else {
                Schema::table('absensi', function (Blueprint $table) {
                    $table->unique(['id_pertemuan', 'id_mahasiswa'], 'absensi_pertemuan_mahasiswa_unique');
                });
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasIndex('absensi', 'absensi_pertemuan_mahasiswa_unique', 'unique')) {
            Schema::table('absensi', function (Blueprint $table) {
                $table->dropUnique('absensi_pertemuan_mahasiswa_unique');
            });
        }

        Schema::table('pertemuan', function (Blueprint $table) {
            $columns = ['session_name', 'kode_absensi', 'waktu_mulai', 'waktu_selesai', 'status', 'qr_payload'];

            foreach ($columns as $column) {
                if (Schema::hasColumn('pertemuan', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
