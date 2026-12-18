<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $table->dropForeign('borrowings_id_user_foreign');
        });

        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->dropForeign('mahasiswa_id_user_foreign');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('id', 'id_user');
            $table->renameColumn('name', 'nama');
        });

        Schema::table('borrowings', function (Blueprint $table) {
            $table->renameColumn('borrowed_at', 'tanggal_pinjam');
            $table->renameColumn('due_at', 'tanggal_kembali');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->renameColumn('nama', 'nama_category');
            $table->renameColumn('description', 'deskripsi');
        });

        Schema::table('books', function (Blueprint $table) {
            $table->renameColumn('title', 'judul');
            $table->renameColumn('author', 'penulis');
            $table->renameColumn('publisher', 'penerbit');
            $table->renameColumn('publication_year', 'tahun_terbit');
            $table->renameColumn('stock', 'stok');
        });

        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->string('nama')->default('');
        });

        foreach (DB::table('mahasiswa')->get(['id_mahasiswa', 'id_user']) as $mahasiswa) {
            $nama = DB::table('users')->where('id_user', $mahasiswa->id_user)->value('nama');

            if ($nama !== null) {
                DB::table('mahasiswa')
                    ->where('id_mahasiswa', $mahasiswa->id_mahasiswa)
                    ->update(['nama' => $nama]);
            }
        }

        Schema::table('borrowing_details', function (Blueprint $table) {
            $table->renameColumn('quantity', 'jumlah');
            $table->string('status')->default('dipinjam');
        });

        Schema::table('borrowings', function (Blueprint $table) {
            $table->foreign('id_user')
                ->references('id_user')
                ->on('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });

        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->foreign('id_user')
                ->references('id_user')
                ->on('users')
                ->cascadeOnDelete();
        });

        Schema::create('dosen', function (Blueprint $table) {
            $table->id('id_dosen');
            $table->foreignId('id_user')->constrained('users', 'id_user')->cascadeOnDelete();
            $table->string('NIDN')->unique();
            $table->string('nama');
            $table->string('prodi');
            $table->string('status');
            $table->timestamps();
        });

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

        Schema::create('pertemuan', function (Blueprint $table) {
            $table->id('id_pertemuan');
            $table->foreignId('id_jadwal')->constrained('jadwal_kuliah', 'id_jadwal')->cascadeOnDelete();
            $table->unsignedTinyInteger('pertemuan_ke');
            $table->date('tanggal');
            $table->timestamps();
        });

        Schema::create('absensi', function (Blueprint $table) {
            $table->id('id_absensi');
            $table->foreignId('id_pertemuan')->constrained('pertemuan', 'id_pertemuan')->cascadeOnDelete();
            $table->foreignId('id_mahasiswa')->constrained('mahasiswa', 'id_mahasiswa')->cascadeOnDelete();
            $table->date('tanggal_absen');
            $table->time('jam_masuk')->nullable();
            $table->time('jam_keluar')->nullable();
            $table->string('status');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi');
        Schema::dropIfExists('pertemuan');
        Schema::dropIfExists('jadwal_kuliah');
        Schema::dropIfExists('mata_kuliah');
        Schema::dropIfExists('dosen');

        Schema::table('borrowings', function (Blueprint $table) {
            $table->dropForeign('borrowings_id_user_foreign');
        });

        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->dropForeign('mahasiswa_id_user_foreign');
            $table->dropColumn('nama');
        });

        Schema::table('borrowing_details', function (Blueprint $table) {
            $table->dropColumn('status');
            $table->renameColumn('jumlah', 'quantity');
        });

        Schema::table('books', function (Blueprint $table) {
            $table->renameColumn('judul', 'title');
            $table->renameColumn('penulis', 'author');
            $table->renameColumn('penerbit', 'publisher');
            $table->renameColumn('tahun_terbit', 'publication_year');
            $table->renameColumn('stok', 'stock');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->renameColumn('nama_category', 'nama');
            $table->renameColumn('deskripsi', 'description');
        });

        Schema::table('borrowings', function (Blueprint $table) {
            $table->renameColumn('tanggal_pinjam', 'borrowed_at');
            $table->renameColumn('tanggal_kembali', 'due_at');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('id_user', 'id');
            $table->renameColumn('nama', 'name');
        });

        Schema::table('borrowings', function (Blueprint $table) {
            $table->foreign('id_user')->references('id')->on('users')->restrictOnDelete();
        });

        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->foreign('id_user')->references('id')->on('users')->cascadeOnDelete();
        });
    }
};