<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ===========================
        // SUPER ADMIN
        // ===========================
        User::updateOrCreate(
            [
                'email' => 'admin@sumbabaratdaya.go.id',
            ],
            [
                'name' => 'Super Administrator',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // ===========================
        // MASTER DATA
        // ===========================
        $this->call([
            DepartmentSeeder::class,
            DistrictSeeder::class,
            VillageSeeder::class,
            BusinessSectorSeeder::class,
            CommoditySeeder::class,
            LegalTypeSeeder::class,
            AidTypeSeeder::class,
            TrainingTypeSeeder::class,
            MarketSeeder::class,
            EmployeeSeeder::class,
        ]);

        // ===========================
        // DUMMY DATA
        // ===========================
        if (app()->environment(['local', 'development'])) {

            // Data UMKM
            \App\Models\Sme::factory(100)->create();

            // Data Koperasi
            \App\Models\Cooperative::factory(40)->create();

            // Monitoring UMKM
            $smes = \App\Models\Sme::all();

            foreach ($smes as $sme) {

                \App\Models\MonitoringReport::factory(
                    rand(1, 5)
                )->create([
                    'reportable_type' => \App\Models\Sme::class,
                    'reportable_id'   => $sme->id,
                ]);
            }

            // Monitoring Koperasi
            $cooperatives = \App\Models\Cooperative::all();

            foreach ($cooperatives as $cooperative) {

                \App\Models\MonitoringReport::factory(
                    rand(1, 3)
                )->create([
                    'reportable_type' => \App\Models\Cooperative::class,
                    'reportable_id'   => $cooperative->id,
                ]);
            }
        }
    }
}
