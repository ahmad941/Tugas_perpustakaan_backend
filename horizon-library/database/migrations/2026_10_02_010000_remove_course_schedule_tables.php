<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pertemuan') && Schema::hasColumn('pertemuan', 'id_jadwal')) {
            Schema::table('pertemuan', function (Blueprint $table) {
                $table->dropForeign(['id_jadwal']);
                $table->dropColumn('id_jadwal');
            });
        }

        Schema::dropIfExists('jadwal_kuliah');
        Schema::dropIfExists('mata_kuliah');
    }

    public function down(): void
    {
        Schema::create('mata_kuliah', function (Blueprint $table) {
            $table->id('id_mata_kuliah');
            $table->foreignId('id_dosen')->constrained('dosen', 'id_dosen')->restrictOnDelete();
            $table->string('kode_mk')->unique();
            $table->string('nama_mk');
            $table->unsignedTinyInteger('sks');
            $table->timestamps();
        });

        Schema::create('jadwal_kuliah', function (Blueprint $table) {
            $table->id('id_jadwal');
            $table->foreignId('id_mata_kuliah')
                ->constrained('mata_kuliah', 'id_mata_kuliah')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('hari');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('ruangan');
            $table->string('angkatan');
            $table->timestamps();
        });

        if (Schema::hasTable('pertemuan') && ! Schema::hasColumn('pertemuan', 'id_jadwal')) {
            Schema::table('pertemuan', function (Blueprint $table) {
                $table->foreignId('id_jadwal')
                    ->nullable()
                    ->constrained('jadwal_kuliah', 'id_jadwal')
                    ->cascadeOnDelete();
            });
        }
    }
};