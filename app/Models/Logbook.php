<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Logbook extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Relasi: Logbook ini milik 1 User (Siswa)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}