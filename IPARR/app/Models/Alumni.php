<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alumni extends Model
{
    protected $fillable = [
        'user_id', 'nisn', 'nama_lengkap', 'tahun_lulus', 'jurusan',
        'no_telp', 'alamat', 'status_saat_ini', 'instansi_perusahaan', 'jabatan_jurusan'
    ];

    // Relasi Inverse One-to-One ke User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
