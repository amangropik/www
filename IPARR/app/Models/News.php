<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class News extends Model
{
    use HasFactory;

    // Mengizinkan kolom-kolom ini diisi secara massal (mass assignment)
    protected $fillable = [
        'author_id', 'title', 'slug', 'content', 'image', 'type', 'event_date', 'is_published'
    ];

    // Relasi ke User (Penulis Berita)
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
