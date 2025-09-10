<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mahasiswa')->insert([
            [
                'nama' => 'Asfa Salsabilla',
                'npm' => '210001',
                'prodi' => 'Informatika',
                'fakultas' => 'Teknik',
                'semester' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Nania Azzahra',
                'npm' => '210002',
                'prodi' => 'Informatika',
                'fakultas' => 'Teknik',
                'semester' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Fitria Hidayanti',
                'npm' => '210003',
                'prodi' => 'Informatika',
                'fakultas' => 'Teknik',
                'semester' => 7,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}