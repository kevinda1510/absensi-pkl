<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'latitude',
        'longitude',
        'radius_meters',
    ];

    /**
     * Satu perusahaan dapat memiliki banyak user/siswa.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Satu perusahaan dapat memiliki banyak pemetaan PKL.
     */
    public function pklPlacements(): HasMany
    {
        return $this->hasMany(PklPlacement::class);
    }
}