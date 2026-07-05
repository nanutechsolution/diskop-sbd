<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('monitoring_reports', function (Blueprint $table) {
            $table->id();
            // Polymorphic index (reportable_type & reportable_id)
            $table->morphs('reportable');
            // Relasi ke User/Petugas Monitoring
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->date('inspection_date');
            $table->longText('findings')->comment('Hasil temuan monitoring');
            $table->enum('status', ['draft', 'terkirim', 'diverifikasi', 'tindak_lanjut'])->default('draft');
            $table->string('attachment_path')->nullable()->comment('Bukti foto atau dokumen');
            $table->timestamps();

            // Indexing untuk filter laporan bulanan/tahunan
            $table->index(['status', 'inspection_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monitoring_reports');
    }
};
