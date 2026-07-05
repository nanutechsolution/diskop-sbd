<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VillageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $districts = DB::table('districts')->pluck('id', 'name');

        $villages = [

            // Kodi
            ['district_id' => $districts['Kodi'], 'name' => 'Bondo Kodi'],
            ['district_id' => $districts['Kodi'], 'name' => 'Hameli Ate'],
            ['district_id' => $districts['Kodi'], 'name' => 'Pero Batang'],
            ['district_id' => $districts['Kodi'], 'name' => 'Wailangira'],
            ['district_id' => $districts['Kodi'], 'name' => 'Radamata'],

            // Kodi Balaghar
            ['district_id' => $districts['Kodi Balaghar'], 'name' => 'Waiha'],
            ['district_id' => $districts['Kodi Balaghar'], 'name' => 'Kalena Rongo'],
            ['district_id' => $districts['Kodi Balaghar'], 'name' => 'Watu Kawula'],
            ['district_id' => $districts['Kodi Balaghar'], 'name' => 'Panenggo Ede'],
            ['district_id' => $districts['Kodi Balaghar'], 'name' => 'Lokory'],

            // Kodi Bangedo
            ['district_id' => $districts['Kodi Bangedo'], 'name' => 'Maliti Bondo Ate'],
            ['district_id' => $districts['Kodi Bangedo'], 'name' => 'Waimangura'],
            ['district_id' => $districts['Kodi Bangedo'], 'name' => 'Bondo Kawango'],
            ['district_id' => $districts['Kodi Bangedo'], 'name' => 'Tossi'],
            ['district_id' => $districts['Kodi Bangedo'], 'name' => 'Omba Rade'],

            // Kodi Utara
            ['district_id' => $districts['Kodi Utara'], 'name' => 'Kori'],
            ['district_id' => $districts['Kodi Utara'], 'name' => 'Waikura'],
            ['district_id' => $districts['Kodi Utara'], 'name' => 'Kalena Wano'],
            ['district_id' => $districts['Kodi Utara'], 'name' => 'Tana Righu'],
            ['district_id' => $districts['Kodi Utara'], 'name' => 'Wai Kelo'],

            // Wewewa Barat
            ['district_id' => $districts['Wewewa Barat'], 'name' => 'Wee Londa'],
            ['district_id' => $districts['Wewewa Barat'], 'name' => 'Kalembu Weri'],
            ['district_id' => $districts['Wewewa Barat'], 'name' => 'Tena Teke'],
            ['district_id' => $districts['Wewewa Barat'], 'name' => 'Loko Ry'],
            ['district_id' => $districts['Wewewa Barat'], 'name' => 'Omba Ratu'],

            // Wewewa Selatan
            ['district_id' => $districts['Wewewa Selatan'], 'name' => 'Wee Pangali'],
            ['district_id' => $districts['Wewewa Selatan'], 'name' => 'Karuni'],
            ['district_id' => $districts['Wewewa Selatan'], 'name' => 'Watu Wona'],
            ['district_id' => $districts['Wewewa Selatan'], 'name' => 'Mareda Wuni'],
            ['district_id' => $districts['Wewewa Selatan'], 'name' => 'Kadi Roma'],

            // Wewewa Tengah
            ['district_id' => $districts['Wewewa Tengah'], 'name' => 'Mata Wee Lima'],
            ['district_id' => $districts['Wewewa Tengah'], 'name' => 'Lete Konda'],
            ['district_id' => $districts['Wewewa Tengah'], 'name' => 'Bondo Kodi'],
            ['district_id' => $districts['Wewewa Tengah'], 'name' => 'Tena Karipi'],
            ['district_id' => $districts['Wewewa Tengah'], 'name' => 'Loura Tengah'],

            // Wewewa Timur
            ['district_id' => $districts['Wewewa Timur'], 'name' => 'Tema Tena'],
            ['district_id' => $districts['Wewewa Timur'], 'name' => 'Wai Wuring'],
            ['district_id' => $districts['Wewewa Timur'], 'name' => 'Kadi Wanno'],
            ['district_id' => $districts['Wewewa Timur'], 'name' => 'Kalena Wanno'],
            ['district_id' => $districts['Wewewa Timur'], 'name' => 'Wee Kabubak'],

            // Wewewa Utara
            ['district_id' => $districts['Wewewa Utara'], 'name' => 'Wee Luri'],
            ['district_id' => $districts['Wewewa Utara'], 'name' => 'Omba Kalada'],
            ['district_id' => $districts['Wewewa Utara'], 'name' => 'Lete Konda'],
            ['district_id' => $districts['Wewewa Utara'], 'name' => 'Bondo Ledo'],
            ['district_id' => $districts['Wewewa Utara'], 'name' => 'Wee Karou'],

            // Loura
            ['district_id' => $districts['Loura'], 'name' => 'Karuni'],
            ['district_id' => $districts['Loura'], 'name' => 'Ramadana'],
            ['district_id' => $districts['Loura'], 'name' => 'Wee Kombaka'],
            ['district_id' => $districts['Loura'], 'name' => 'Pogo Tena'],
            ['district_id' => $districts['Loura'], 'name' => 'Watu Kawula'],

            // Kota Tambolaka
            ['district_id' => $districts['Kota Tambolaka'], 'name' => 'Waitabula'],
            ['district_id' => $districts['Kota Tambolaka'], 'name' => 'Radamata'],
            ['district_id' => $districts['Kota Tambolaka'], 'name' => 'Weekarou'],
            ['district_id' => $districts['Kota Tambolaka'], 'name' => 'Lahi Rua'],
            ['district_id' => $districts['Kota Tambolaka'], 'name' => 'Manola'],

        ];

        DB::table('villages')->upsert(
            $villages,
            ['district_id', 'name'],
            []
        );
    }
}