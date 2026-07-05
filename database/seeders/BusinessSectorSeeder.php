<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BusinessSectorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['name' => 'Perdagangan'],
            ['name' => 'Kuliner'],
            ['name' => 'Pertanian'],
            ['name' => 'Perkebunan'],
            ['name' => 'Peternakan'],
            ['name' => 'Perikanan'],
            ['name' => 'Kerajinan'],
            ['name' => 'Tenun Ikat'],
            ['name' => 'Konveksi'],
            ['name' => 'Mebel'],
            ['name' => 'Jasa'],
            ['name' => 'Teknologi Informasi'],
            ['name' => 'Pariwisata'],
            ['name' => 'Transportasi'],
            ['name' => 'Kesehatan'],
            ['name' => 'Pendidikan'],
            ['name' => 'Kecantikan'],
            ['name' => 'Percetakan'],
            ['name' => 'Bangunan'],
            ['name' => 'Lainnya'],
        ];

        DB::table('business_sectors')->upsert(
            $data,
            ['name'],
            []
        );
    }
}