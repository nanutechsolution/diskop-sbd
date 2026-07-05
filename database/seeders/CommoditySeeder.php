<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CommoditySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['name' => 'Padi'],
            ['name' => 'Jagung'],
            ['name' => 'Kopi'],
            ['name' => 'Kakao'],
            ['name' => 'Kelapa'],
            ['name' => 'Jambu Mete'],
            ['name' => 'Kemiri'],
            ['name' => 'Pisang'],
            ['name' => 'Ubi Kayu'],
            ['name' => 'Ubi Jalar'],
            ['name' => 'Kacang Tanah'],
            ['name' => 'Sayuran'],
            ['name' => 'Buah-buahan'],
            ['name' => 'Sapi'],
            ['name' => 'Kerbau'],
            ['name' => 'Kuda'],
            ['name' => 'Kambing'],
            ['name' => 'Babi'],
            ['name' => 'Ayam'],
            ['name' => 'Telur'],
            ['name' => 'Ikan Laut'],
            ['name' => 'Rumput Laut'],
            ['name' => 'Tenun Ikat'],
            ['name' => 'Anyaman'],
            ['name' => 'Kerajinan Kayu'],
            ['name' => 'Mebel'],
            ['name' => 'Kuliner'],
            ['name' => 'Kue Tradisional'],
            ['name' => 'Minuman'],
            ['name' => 'Produk Olahan'],
        ];

        DB::table('commodities')->upsert(
            $data,
            ['name'],
            []
        );
    }
}