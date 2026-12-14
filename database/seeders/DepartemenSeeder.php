<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartemenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departemens = [
            [
                'nama_departemen' => 'Human Resources',
                'deskripsi' => 'Mengelola sumber daya manusia perusahaan.',
            ],
            [
                'nama_departemen' => 'Information Technology',
                'deskripsi' => 'Mengelola teknologi dan sistem informasi.',
            ],
            [
                'nama_departemen' => 'Finance',
                'deskripsi' => 'Mengelola keuangan perusahaan.',
            ],
            [
                'nama_departemen' => 'Marketing',
                'deskripsi' => 'Mengelola pemasaran dan promosi perusahaan.',
            ],
            [
                'nama_departemen' => 'Operational',
                'deskripsi' => 'Mengelola kegiatan operasional perusahaan.',
            ],
        ];

        foreach ($departemens as $departemen) {
            DB::table('departemens')->updateOrInsert(
                ['nama_departemen' => $departemen['nama_departemen']],
                $departemen
            );
        }
    }
}
