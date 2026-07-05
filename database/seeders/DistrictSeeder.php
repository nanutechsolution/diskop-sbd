<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $districts = [
            ['name' => 'Kodi'],
            ['name' => 'Kodi Balaghar'],
            ['name' => 'Kodi Bangedo'],
            ['name' => 'Kodi Utara'],
            ['name' => 'Wewewa Barat'],
            ['name' => 'Wewewa Selatan'],
            ['name' => 'Wewewa Tengah'],
            ['name' => 'Wewewa Timur'],
            ['name' => 'Wewewa Utara'],
            ['name' => 'Loura'],
            ['name' => 'Kota Tambolaka'],
        ];

        DB::table('districts')->upsert(
            $districts,
            ['name'],
            []
        );
    }
}