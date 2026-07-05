<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Village extends Model
{
    protected $fillable = ['district_id', 'name'];
    public $timestamps = false;

    // Relasi ke Kecamatan (Parent)
    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }
}