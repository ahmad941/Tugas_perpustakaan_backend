<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('guestbook_visits')) {
            return;
        }

        Schema::create('guestbook_visits', function (Blueprint $table) {
            $table->id('id_visit');
            $table->foreignId('id_user')->constrained('users', 'id_user')->restrictOnDelete();
            $table->timestamp('visited_at');
            $table->timestamps();

            $table->index(['id_user', 'visited_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guestbook_visits');
    }
};
