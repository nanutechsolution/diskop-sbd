<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Market extends Model
{
    protected $fillable = ['village_id', 'name'];
    public $timestamps = false;
    public function village()
    {
        return $this->belongsTo(Village::class);
    }
}
