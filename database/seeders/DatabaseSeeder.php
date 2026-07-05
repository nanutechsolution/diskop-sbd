<?php

namespace Database\Seeders;

use App\Models\BusinessSector;
use App\Models\Cooperative;
use App\Models\MonitoringReport;
use App\Models\Sme;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Setup Super Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@sumbabaratdaya.go.id'],
            [
                'name' => 'Super Administrator',
                'password' => Hash::make('SumbaBaratDaya2024!'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Setup Master Data: Sektor Usaha
        $sectors = [
            ['name' => 'Perdagangan & Jasa', 'description' => 'Sektor perdagangan eceran dan jasa umum'],
            ['name' => 'Industri Pengolahan', 'description' => 'Industri pengolahan makanan, minuman, tenun, dan kerajinan tangan lokal'],
            ['name' => 'Koperasi Simpan Pinjam', 'description' => 'Koperasi yang bergerak di bidang keuangan dan simpan pinjam'],
            ['name' => 'Agroindustri & Peternakan', 'description' => 'Pengolahan hasil pertanian dan peternakan lokal'],
            ['name' => 'Pariwisata & Kuliner', 'description' => 'Usaha restoran, penginapan, dan pendukung pariwisata'],
        ];

        foreach ($sectors as $sector) {
            BusinessSector::firstOrCreate(
                ['name' => $sector['name']],
                ['description' => $sector['description']]
            );
        }

        // 3. Inject Data Spesifik (Manual Entry untuk pengujian pencarian spesifik)
        Sme::firstOrCreate(
            ['nik' => '5318000011112222'],
            [
                'name' => 'Kopi Robusta Sumba Nanu',
                'owner_name' => 'Nanu Ate',
                'address' => 'Area Dataran Hijau, Kec. Wewewa Timur, Sumba Barat Daya',
                'phone' => '081234567890',
                'business_sector_id' => BusinessSector::where('name', 'Agroindustri & Peternakan')->first()->id,
                'status' => 'aktif',
            ]
        );

        // 4. Generate Ratusan Data Menggunakan Factory
        // Membuat 45 Koperasi
        Cooperative::factory(45)->create();

        // Membuat 120 UKM/IKM
        Sme::factory(120)->create();

        // 5. Generate Laporan Monitoring untuk Koperasi dan UKM secara acak
        $cooperatives = Cooperative::all();
        $smes = Sme::all();

        // Buat 80 laporan untuk Koperasi
        foreach ($cooperatives->random(80 % $cooperatives->count()) as $coop) {
            MonitoringReport::factory()->create([
                'reportable_id' => $coop->id,
                'reportable_type' => Cooperative::class,
            ]);
        }

        // Buat 150 laporan untuk UKM
        foreach ($smes->random(150 % $smes->count()) as $sme) {
            MonitoringReport::factory()->create([
                'reportable_id' => $sme->id,
                'reportable_type' => Sme::class,
            ]);
        }
    }
}
