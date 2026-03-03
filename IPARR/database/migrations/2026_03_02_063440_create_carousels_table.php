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
        Schema::create('carousels', function (Blueprint $table) {
            $table->id();
            $table->string('image'); // Untuk menyimpan nama file gambar
            $table->string('title')->nullable(); // Teks besar di slider (opsional)
            $table->text('description')->nullable(); // Teks kecil di slider (opsional)
            $table->boolean('is_active')->default(true); // Saklar nyala/mati slider
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carousels');
    }
};
