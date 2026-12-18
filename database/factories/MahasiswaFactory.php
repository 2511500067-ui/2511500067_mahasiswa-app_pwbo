<?php

namespace Database\Factories;

use App\Models\Jurusan;
use App\Models\Mahasiswa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Mahasiswa>
 */
class MahasiswaFactory extends Factory
{
    protected $model = Mahasiswa::class;

    public function definition(): array
    {
        return [
            'jurusan_id' => Jurusan::inRandomOrder()->first()->id,
            'nama' => $this->faker->name(),
            'nim' => $this->faker->unique()->numerify('240####'),
            'angkatan' => $this->faker->numberBetween(2022, 2025),
            'semester' => $this->faker->numberBetween(1, 8),
            'alamat' => $this->faker->address(),
        ];
    }
}
