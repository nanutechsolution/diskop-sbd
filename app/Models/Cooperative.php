<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Cooperative extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'legal_number',
        'leader_name',
        'address',
        'phone',
        'business_sector_id',
        'status',
    ];

    /**
     * Relasi ke Sektor Usaha
     */
    public function businessSector(): BelongsTo
    {
        return $this->belongsTo(BusinessSector::class);
    }

    /**
     * Relasi Polymorphic ke Laporan Monitoring
     */
    public function monitoringReports(): MorphMany
    {
        return $this->morphMany(MonitoringReport::class, 'reportable');
    }
    public function sector(): BelongsTo
    {
        return $this->belongsTo(Sector::class);
    }
    public function legalType(): BelongsTo
    {
        return $this->belongsTo(LegalType::class);
    }
    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class);
    }
}
