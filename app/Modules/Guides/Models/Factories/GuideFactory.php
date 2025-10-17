<?php

namespace App\Modules\Guides\Models\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Modules\Guides\Models\Guide>
 */
class GuideFactory extends Factory
{
    protected $model = \App\Modules\Guides\Models\Guide::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'experience_years' => fake()->numberBetween(0, 15),
            'is_active' => mt_rand(1, 10) > 2, // 80% are active

        ];
    }
}
