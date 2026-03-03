<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'position', 'vision', 'mission', 'photo'];

    // Relasi untuk menghitung berapa banyak suara (votes) yang didapat kandidat ini
    public function votes()
    {
        return $this->hasMany(Vote::class);
    }
}
