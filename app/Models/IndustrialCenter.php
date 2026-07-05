<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IndustrialCenter extends Model
{
    protected $fillable = ['village_id', 'name', 'specialization'];
    public $timestamps = false;

    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class);
    }
}
