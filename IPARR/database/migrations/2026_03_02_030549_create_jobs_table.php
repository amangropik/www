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
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            // Siapa yang memposting lowongan ini (relasi ke tabel users)
            $table->foreignId('posted_by')->constrained('users')->onDelete('cascade');
            
            // Detail Perusahaan & Posisi
            $table->string('company_name');
            $table->string('position');
            $table->string('location')->nullable(); // Lokasi penempatan (misal: Kuningan, Jakarta, dll)
            
            // Deskripsi Pekerjaan
            $table->text('description');
            $table->text('requirements')->nullable(); // Syarat (misal: "Lulusan TKJ/RPL", dll)
            
            // Detail Tambahan
            $table->string('salary_range')->nullable(); // Gaji (opsional)
            $table->date('closing_date')->nullable(); // Batas akhir lamaran
            $table->string('apply_link')->nullable(); // Link form lamaran atau email HRD
            
            // Status (Aktif / Sudah Ditutup)
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
