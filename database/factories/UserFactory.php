<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Enums\UserSex;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'birth_date' => fake()->dateTimeBetween('-60 years', '-18 years')->format('Y-m-d'),
            'sex' => fake()->randomElement(UserSex::cases()),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->unique()->numerify('06########'),
            'password' => static::$password ??= Hash::make('password'),
        ];
    }
}
