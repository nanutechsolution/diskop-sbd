<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class MonitoringReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'reportable_id',
        'reportable_type',
        'user_id',
        'inspection_date',
        'findings',
        'status',
        'attachment_path',
    ];

    /**
     * Penentuan tipe data agar format tanggal dan dokumen ter-parsing dengan benar.
     */
    protected function casts(): array
    {
        return [
            'inspection_date' => 'date',
            // Pastikan jika ada pengembangan lampiran multiple, bisa diubah ke array
            'attachment_path' => 'string', 
        ];
    }

    /**
     * Relasi Polymorphic: Bisa mengarah ke Cooperative atau Sme
     */
    public function reportable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Relasi ke Petugas Monitoring / User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope untuk mengambil laporan yang sudah diverifikasi admin.
     */
    public function scopeVerified($query)
    {
        return $query->where('status', 'diverifikasi');
    }
}