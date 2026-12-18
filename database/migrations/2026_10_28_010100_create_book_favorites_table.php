<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_favorites', function (Blueprint $table) {
            $table->id('id_favorite');
            $table->foreignId('id_user')->constrained('users', 'id_user')->cascadeOnDelete();
            $table->foreignId('id_book')->constrained('books', 'id_book')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['id_user', 'id_book']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_favorites');
    }
};
