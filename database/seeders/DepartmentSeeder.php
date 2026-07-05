<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            ['name' => 'Sekretariat'],
            ['name' => 'Bidang Kelembagaan dan Pengawasan Koperasi'],
            ['name' => 'Bidang Pemberdayaan dan Pengembangan Koperasi'],
            ['name' => 'Bidang Pemberdayaan dan Pengembangan UMKM'],
            ['name' => 'Bidang Perdagangan'],
            ['name' => 'Bidang Perindustrian'],
        ];

        DB::table('departments')->upsert(
            $departments,
            ['name'],
            []
        );
    }
}