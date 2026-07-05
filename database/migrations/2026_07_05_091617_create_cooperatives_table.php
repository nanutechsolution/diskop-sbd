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
        Schema::create('cooperatives', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('legal_number', 100)->unique()->comment('Nomor Badan Hukum');
            $table->string('leader_name', 100)->comment('Nama Ketua Koperasi');
            $table->text('address');
            $table->string('phone', 20)->nullable();
            $table->foreignId('business_sector_id')->constrained('business_sectors')->restrictOnDelete();
            $table->enum('status', ['aktif', 'tidak_aktif', 'dibekukan'])->default('aktif');
            $table->timestamps();

            // Indexing untuk dashboard analitik cepat
            $table->index(['status', 'business_sector_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cooperatives');
    }
};
