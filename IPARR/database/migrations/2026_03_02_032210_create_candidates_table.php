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
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama Kandidat
            $table->string('position'); // Jabatan yang dicalonkan (Ketua, Wakil, dll)
            $table->text('vision')->nullable(); // Visi atau Profil Singkat
            $table->text('mission')->nullable(); // Misi
            $table->string('photo')->nullable(); // Foto kandidat
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
