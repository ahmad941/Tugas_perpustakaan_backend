<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('book_reviews')) {
            return;
        }

        Schema::create('book_reviews', function (Blueprint $table) {
            $table->id('id_review');
            $table->foreignId('id_book')->constrained('books', 'id_book')->cascadeOnDelete();
            $table->foreignId('id_user')->constrained('users', 'id_user')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating')->default(5);
            $table->text('komentar')->nullable();
            $table->timestamps();

            $table->unique(['id_book', 'id_user']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_reviews');
    }
};
