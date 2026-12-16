<?php

namespace Database\Seeders;

use App\Models\Jabatan;
use Illuminate\Database\Seeder;

class JabatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $jabatans = [
            [
                'nama_jabatan' => 'Direktur',
                'deskripsi' => 'Memimpin dan mengawasi perusahaan.',
            ],
            [
                'nama_jabatan' => 'Manager',
                'deskripsi' => 'Mengelola dan mengawasi divisi.',
            ],
            [
                'nama_jabatan' => 'Supervisor',
                'deskripsi' => 'Mengawasi pelaksanaan pekerjaan tim.',
            ],
            [
                'nama_jabatan' => 'Senior Staff',
                'deskripsi' => 'Melaksanakan pekerjaan dengan pengalaman khusus.',
            ],
            [
                'nama_jabatan' => 'Staff',
                'deskripsi' => 'Melaksanakan kegiatan operasional perusahaan.',
            ],
        ];

        foreach ($jabatans as $jabatan) {
            $record = Jabatan::updateOrCreate(
                ['nama_jabatan' => $jabatan['nama_jabatan']],
                $jabatan
            );

            if ($record->created_at === null) {
                $record->update([
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
