<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MonitoringReport>
 */
class MonitoringReportFactory extends Factory
{
    public function definition(): array
    {
        $statuses = ['draft', 'terkirim', 'diverifikasi', 'tindak_lanjut'];
        $findings = [
            'Dokumen legalitas lengkap. Kondisi usaha berjalan lancar.',
            'Perlu perbaikan pada pembukuan keuangan.',
            'Usaha berkembang pesat, direkomendasikan untuk bantuan modal.',
            'Terdapat kendala pemasaran, perlu pelatihan digital marketing.',
            'Lokasi usaha berada di area hijau perbukitan, sangat potensial untuk dikembangkan sebagai desa wisata. Perlu koordinasi lebih lanjut.',
            'Lokasi dekat kawasan wisata air terjun, namun akses jalan masih kurang memadai untuk distribusi logistik.',
            'Tidak ada aktivitas operasional selama 3 bulan terakhir.'
        ];

        return [
            // reportable_id dan reportable_type akan disuntikkan dari Seeder
            'user_id' => User::inRandomOrder()->first()->id ?? 1,
            'inspection_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'findings' => $this->faker->randomElement($findings),
            'status' => $this->faker->randomElement($statuses),
            'attachment_path' => null, // Dibiarkan null karena file fisik tidak di-generate otomatis
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => now(),
        ];
    }
}