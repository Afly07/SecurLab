<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * Kata sandi bawaan yang digunakan factory.
     */
    protected static ?string $password;

    /**
     * State bawaan untuk mahasiswa UIN Raden Fatah Palembang.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nim = (string) fake()->unique()->numerify('2402145####');

        return [
            'nama' => fake()->name(),
            'email' => strtolower(Str::slug(fake()->firstName())).'.'.$nim.'@gmail.com',
            'password' => static::$password ??= Hash::make('password123'),
            'peran' => 'mahasiswa',
            'nim' => $nim,
            'angkatan' => fake()->randomElement([2022, 2023, 2024, 2025]),
            'jenis_kelamin' => fake()->randomElement(['L', 'P']),
            'persetujuan_etik' => now(),
            'pernah_prasurvei' => false,
            'sudah_mk_keamanan' => false,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * State untuk pengguna dengan peran admin.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'peran' => 'admin',
            'nim' => null,
            'angkatan' => null,
            'jenis_kelamin' => null,
            'persetujuan_etik' => now(),
            'pernah_prasurvei' => false,
            'sudah_mk_keamanan' => false,
        ]);
    }
}
