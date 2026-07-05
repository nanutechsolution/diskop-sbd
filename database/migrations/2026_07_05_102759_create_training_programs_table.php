<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel Utama Program Pembinaan
        Schema::create('training_programs', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
            $table->date('start_date');
            $table->date('end_date');
            $table->text('description')->nullable();
            $table->enum('status', ['draft', 'berjalan', 'selesai'])->default('draft');
            $table->timestamps();
        });

        // Tabel Pivot Many-to-Many
        Schema::create('sme_training_program', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sme_id')->constrained('smes')->cascadeOnDelete();
            $table->foreignId('training_program_id')->constrained('training_programs')->cascadeOnDelete();
            // Menyimpan status kelulusan spesifik di dalam tabel pivot
            $table->enum('status', ['terdaftar', 'lulus', 'gagal'])->default('terdaftar');
            $table->timestamps();
            
            // Mencegah duplikasi: 1 UMKM tidak bisa didaftarkan 2 kali di program yang sama
            $table->unique(['sme_id', 'training_program_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sme_training_program');
        Schema::dropIfExists('training_programs');
    }
};