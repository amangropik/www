<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            // Siapa yang memvoting
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // Kandidat mana yang divote
            $table->foreignId('candidate_id')->constrained()->onDelete('cascade');
            // Untuk posisi apa (agar gemboknya spesifik per posisi)
            $table->string('position'); 
            $table->timestamps();

            // GEMBOK KEAMANAN: 1 User hanya boleh punya 1 Vote untuk 1 Posisi
            $table->unique(['user_id', 'position']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};
