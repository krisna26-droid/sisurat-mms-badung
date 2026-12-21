<?php

namespace Database\Factories;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    protected static ?string $password;

    public function definition(): array
    {
        return [
            'role_id' => fn () => Role::where('slug', 'petugas')->value('id')
                ?? Role::firstOrCreate(['slug' => 'petugas'], ['nama' => 'Petugas'])->id,
            'nama' => fake()->name(),
            'username' => Str::lower(Str::random(6)) . fake()->unique()->numberBetween(100, 99999),
            'password' => static::$password ??= Hash::make('Password123'),
            'is_active' => true,
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => [
            'role_id' => Role::where('slug', 'admin')->value('id')
                ?? Role::firstOrCreate(['slug' => 'admin'], ['nama' => 'Administrator'])->id,
        ]);
    }

    public function nonaktif(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
