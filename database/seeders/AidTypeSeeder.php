<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AidTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $aidTypes = [
            ['name' => 'Bantuan Modal Usaha'],
            ['name' => 'Bantuan Alat Produksi'],
            ['name' => 'Bantuan Mesin Produksi'],
            ['name' => 'Bantuan Peralatan Kerja'],
            ['name' => 'Bantuan Bahan Baku'],
            ['name' => 'Bantuan Kemasan Produk'],
            ['name' => 'Bantuan Sertifikasi Halal'],
            ['name' => 'Bantuan PIRT'],
            ['name' => 'Bantuan NIB'],
            ['name' => 'Bantuan HKI'],
            ['name' => 'Bantuan BPOM'],
            ['name' => 'Bantuan Digital Marketing'],
            ['name' => 'Bantuan Branding Produk'],
            ['name' => 'Bantuan Pelatihan'],
            ['name' => 'Bantuan Pendampingan'],
            ['name' => 'Bantuan Pameran'],
            ['name' => 'Bantuan Promosi'],
            ['name' => 'Bantuan Akses Permodalan'],
            ['name' => 'Bantuan Kredit Usaha Rakyat (KUR)'],
            ['name' => 'Bantuan Sarana dan Prasarana'],
        ];

        DB::table('aid_types')->upsert(
            $aidTypes,
            ['name'],
            []
        );
    }
}