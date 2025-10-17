<?php

namespace App\Modules\Bookings\Models\Factories;

use App\Modules\Guides\Models\Guide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Modules\Bookings\Models\Booking>
 */
class BookingFactory extends Factory
{
    protected $model = \App\Modules\Bookings\Models\Booking::class;

    public function definition(): array
    {
        $tourNames = [
            'Охота на медведя',
            'Охота на кабана',
            'Охота на лося',
            'Охота на зайца',
            'Охота на утку',
            'Охота на глухаря',
            'Охота на тетерева',
            'Охота на лису',
            'Охота на волка',
            'Охота на рысь',
        ];

        return [
            'tour_name' => fake()->randomElement($tourNames),
            'hunter_name' => fake()->name(),
            'guide_id' => Guide::factory(),
            'date' => fake()->dateTimeBetween('now', '+1 year'),
            'participants_count' => fake()->numberBetween(1, 6),
        ];
    }
}
