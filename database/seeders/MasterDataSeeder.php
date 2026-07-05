<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('districts')->insert([
            ['name' => 'Kodi'], ['name' => 'Kodi Bangedo'], ['name' => 'Kodi Utara'],
            ['name' => 'Wewewa Barat'], ['name' => 'Wewewa Selatan'], ['name' => 'Loura']
        ]);

        DB::table('departments')->insert([
            ['name' => 'Bidang Koperasi'], ['name' => 'Bidang UMKM'], 
            ['name' => 'Bidang Perdagangan'], ['name' => 'Bidang Perindustrian']
        ]);
        
        DB::table('legal_types')->insert([
            ['name' => 'Koperasi'], ['name' => 'PT'], ['name' => 'CV'], ['name' => 'UD'], ['name' => 'Perseorangan']
        ]);
    }
}