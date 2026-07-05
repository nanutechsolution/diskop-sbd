<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Sme extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'name',
        'owner_name',
        'nik',
        'address',
        'latitude',
        'longitude',
        'phone',
        'business_sector_id',
        'status',
    ];
    /**
     * Konfigurasi ketat Audit Trail (Spatie Activitylog)
     * Hanya mencatat atribut yang diizinkan untuk keperluan audit pemerintahan.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty() // Hanya mencatat data yang benar-benar berubah
            ->setDescriptionForEvent(fn(string $eventName) => "Data UKM telah di-{$eventName}");
    }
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

    public function trainingPrograms(): BelongsToMany
    {
        return $this->belongsToMany(TrainingProgram::class, 'sme_training_program')
            ->withPivot('status')
            ->withTimestamps();
    }
}
