<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Job extends Model
{
    use HasFactory;

    // Kolom yang diizinkan untuk diisi
    protected $fillable = [
        'posted_by', 'company_name', 'position', 'location', 
        'description', 'requirements', 'salary_range', 
        'closing_date', 'apply_link', 'is_active'
    ];

    // Relasi ke User (Siapa yang memposting)
    public function poster(): BelongsTo
    {
        return $this->belongsTo(User::class, 'posted_by');
    }
}
