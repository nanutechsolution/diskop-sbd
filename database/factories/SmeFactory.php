<?php

namespace Database\Factories;

use App\Models\BusinessSector;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Sme>
 */
class SmeFactory extends Factory
{
    public function definition(): array
    {
        $kecamatan = ['Tambolaka', 'Kodi', 'Kodi Bangedo', 'Kodi Utara', 'Wewewa Barat', 'Wewewa Selatan', 'Wewewa Timur', 'Wewewa Utara', 'Loura'];
        $usaha = ['Tenun Ikat', 'Kopi', 'Pariwisata', 'Warung Makan', 'Kerajinan Tangan', 'Hasil Bumi', 'Kelontong'];
        
        return [
            'name' => 'Usaha ' . $this->faker->randomElement($usaha) . ' ' . $this->faker->firstName(),
            'owner_name' => $this->faker->name(),
            'nik' => $this->faker->unique()->numerify('5318############'), // NIK Sumba Barat Daya (5318)
            'address' => 'Kec. ' . $this->faker->randomElement($kecamatan) . ', Sumba Barat Daya',
            'phone' => $this->faker->phoneNumber(),
            'business_sector_id' => BusinessSector::inRandomOrder()->first()->id ?? 1,
            'status' => $this->faker->randomElement(['aktif', 'aktif', 'aktif', 'aktif', 'binaan_baru', 'tidak_aktif']),
            'created_at' => $this->faker->dateTimeBetween('-2 years', 'now'),
            'updated_at' => now(),
        ];
    }
}