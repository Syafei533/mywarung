<?php

namespace Database\Factories;

use App\Models\Jabatan;
use Illuminate\Database\Eloquent\Factories\Factory;

class JabatanFactory extends Factory
{
    protected $model = Jabatan::class;

    public function definition(): array
    {
        return [
            'nama_jabatan' => fake()->unique()->jobTitle(),
            'gaji_pokok_default' => fake()->numberBetween(3_000_000, 10_000_000),
            'tunjangan_default' => fake()->numberBetween(0, 2_000_000),
        ];
    }
}
