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
        Schema::create('smes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150)->comment('Nama Usaha/Merek');
            $table->string('owner_name', 100)->comment('Nama Pemilik');
            $table->string('nik', 16)->unique()->comment('NIK Pemilik');
            $table->text('address');
            $table->string('phone', 20)->nullable();
            $table->foreignId('business_sector_id')->constrained('business_sectors')->restrictOnDelete();
            $table->enum('status', ['aktif', 'tidak_aktif', 'binaan_baru'])->default('aktif');
            $table->timestamps();

            // Indexing
            $table->index(['status', 'business_sector_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('smes');
    }
};
