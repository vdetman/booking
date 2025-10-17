<?php

namespace Database\Seeders;

use App\Modules\Guides\Models\Guide;
use Illuminate\Database\Seeder;

class GuideSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Создаем 10 случайных гидов
        Guide::factory(10)->create();

        // Создаем несколько конкретных гидов
        Guide::factory()->create([
            'name' => 'Анна Петрова',
            'experience_years' => 5,
            'is_active' => true,
        ]);

        Guide::factory()->create([
            'name' => 'Михаил Сидоров',
            'experience_years' => 12,
            'is_active' => true,
        ]);

        Guide::factory()->create([
            'name' => 'Елена Козлова',
            'experience_years' => 3,
            'is_active' => false,
        ]);
    }
}
