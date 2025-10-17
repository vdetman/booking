<?php

namespace App\Modules\Users\Models\Factories;

use App\Modules\Users\Enums\UserRoleEnum;
use App\Modules\Users\Enums\UserStatusEnum;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Modules\Users\Models\User>
 */
class UserFactory extends Factory
{
    protected $model = \App\Modules\Users\Models\User::class;

    protected static ?string $password;

    public function definition(): array
    {
        $phone = '7999' . fake()->unique()->numberBetween(1000000, 9999999);

        return [
            'role_id' => UserRoleEnum::ROLE_ID_USER,
            'uuid' => fake()->unique()->uuid(),
            'last_name' => fake()->lastName(),
            'first_name' => fake()->firstName(),
            'phone' => $phone,
            'email' => fake()->unique()->safeEmail(),
            'is_email_verified' => true,
            'is_phone_verified' => true,
            'password' => static::$password ??= Hash::make('password'),
            'status' => UserStatusEnum::ACTIVE,
        ];
    }

    public function unverifiedEmail(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_email_verified' => false,
        ]);
    }
}
