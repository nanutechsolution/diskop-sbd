<?php

namespace Database\Factories;

use App\Models\BusinessSector;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cooperative>
 */
class CooperativeFactory extends Factory
{
    public function definition(): array
    {
        $kecamatan = ['Tambolaka', 'Kodi', 'Kodi Bangedo', 'Kodi Utara', 'Wewewa Barat', 'Wewewa Selatan', 'Wewewa Timur', 'Wewewa Utara', 'Loura'];
        
        return [
            'name' => 'Koperasi ' . $this->faker->company(),
            'legal_number' => 'BH-' . $this->faker->unique()->numerify('####/SBD/20##'),
            'leader_name' => $this->faker->name(),
            'address' => 'Jl. ' . $this->faker->streetName() . ', Kec. ' . $this->faker->randomElement($kecamatan) . ', Sumba Barat Daya',
            'phone' => $this->faker->phoneNumber(),
            'business_sector_id' => BusinessSector::inRandomOrder()->first()->id ?? 1,
            'status' => $this->faker->randomElement(['aktif', 'aktif', 'aktif', 'tidak_aktif', 'dibekukan']),
            'created_at' => $this->faker->dateTimeBetween('-3 years', 'now'),
            'updated_at' => now(),
        ];
    }
}