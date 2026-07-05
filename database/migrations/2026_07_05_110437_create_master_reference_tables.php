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
        // Wilayah
        Schema::create('districts', fn($t) => $t->id() && $t->string('name'));
        Schema::create('villages', fn($t) => $t->id() && $t->foreignId('district_id')->constrained() && $t->string('name'));

        // Kelembagaan
        Schema::create('departments', fn($t) => $t->id() && $t->string('name')); // Bidang
        Schema::create('employees', function ($t) {
            $t->id();
            $t->foreignId('department_id')->constrained();
            $t->string('name');
            $t->string('nip')->nullable();
            $t->string('position');
        });

        // Klasifikasi Bisnis & Industri
        Schema::create('legal_types', fn($t) => $t->id() && $t->string('name')); // CV, PT, UD, dll
        Schema::create('commodities', fn($t) => $t->id() && $t->string('name')); // Komoditas dagang
        Schema::create('markets', fn($t) => $t->id() && $t->string('name') && $t->foreignId('village_id')->constrained()); // Pasar
        Schema::create('industrial_centers', fn($t) => $t->id() && $t->string('name') && $t->foreignId('village_id')->constrained()); // Sentra IKM

        // Referensi Program
        Schema::create('aid_types', fn($t) => $t->id() && $t->string('name'));
        Schema::create('training_types', fn($t) => $t->id() && $t->string('name'));
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_reference_tables');
    }
};
