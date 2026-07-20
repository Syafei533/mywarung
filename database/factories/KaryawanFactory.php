<?php

namespace Database\Factories;

use App\Models\Jabatan;
use App\Models\Karyawan;
use Illuminate\Database\Eloquent\Factories\Factory;

class KaryawanFactory extends Factory
{
    protected $model = Karyawan::class;

    public function definition(): array
    {
        $jabatan = Jabatan::inRandomOrder()->first() ?? Jabatan::factory()->create();

        return [
            'nip' => 'NIP-TEST-' . fake()->unique()->randomNumber(5),
            'nama' => fake()->name(),
            'jabatan_id' => $jabatan->id,
            'jabatan' => $jabatan->nama_jabatan,
            'gaji_pokok' => fake()->numberBetween(3_000_000, 10_000_000),
            'tunjangan' => fake()->numberBetween(0, 2_000_000),
            'jam_lembur' => fake()->numberBetween(0, 20),
            'tarif_lembur_per_jam' => fake()->numberBetween(30_000, 100_000),
            'ikut_bpjs' => fake()->boolean(),
        ];
    }
}
