<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusinessSector extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Relasi ke entitas Koperasi
     */
    public function cooperatives(): HasMany
    {
        return $this->hasMany(Cooperative::class);
    }

    /**
     * Relasi ke entitas UKM/SME
     */
    public function smes(): HasMany
    {
        return $this->hasMany(Sme::class);
    }
}