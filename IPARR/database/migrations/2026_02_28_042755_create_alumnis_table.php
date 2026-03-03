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
        Schema::create('alumnis', function (Blueprint $table) {
            $table->id();
            // user_id bisa nullable jika data diinput admin tapi alumni belum mendaftar akun
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); 
            $table->string('nisn')->unique()->nullable(); // NISN/Nomor Induk Siswa Nasional
            $table->string('nama_lengkap');
            $table->year('tahun_lulus');
            $table->string('jurusan'); // Misalnya: TKJ, RPL, Akuntansi, dll
            $table->string('no_telp')->nullable();
            $table->text('alamat')->nullable();
            
            // Data Pekerjaan/Pendidikan Lanjut (Tracer Study)
            $table->enum('status_saat_ini', ['bekerja', 'kuliah', 'wirausaha', 'mencari_kerja'])->default('mencari_kerja');
            $table->string('instansi_perusahaan')->nullable(); // Nama kampus atau perusahaan
            $table->string('jabatan_jurusan')->nullable(); // Jabatan di kantor atau jurusan kuliah
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumnis');
    }
};
