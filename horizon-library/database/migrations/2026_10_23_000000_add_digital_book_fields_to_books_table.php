<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('book_type')->default('fisik');
            $table->string('cover_path')->nullable();
            $table->text('deskripsi')->nullable();
            $table->text('digital_read_url')->nullable();
            $table->text('digital_pdf_url')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn([
                'book_type',
                'cover_path',
                'deskripsi',
                'digital_read_url',
                'digital_pdf_url',
            ]);
        });
    }
};
