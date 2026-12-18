<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Mahasiswa::create([
            'jurusan_id' => 1,
            'nama' => 'John Doe',
            'nim' => '2401234',
            'angkatan' => 2023,
            'semester' => 3,
            'alamat' => 'Jl. Gang buntu No.99',
        ]);

        Mahasiswa::factory()->count(29)->create();
    }
}
