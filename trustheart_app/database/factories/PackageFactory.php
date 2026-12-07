<?php

namespace Database\Factories;

use App\Enums\PackageType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Package>
 */
class PackageFactory extends Factory
{
    public function definition(): array
    {
        $name = ucfirst(fake()->words(2, true));

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1, 9999),
            'type' => fake()->randomElement(PackageType::cases()),
            'description' => fake()->sentence(),
            'price_kes' => fake()->randomElement([200, 500, 800, 1500]),
            'credits' => fake()->randomElement([0, 100, 500]),
            'duration_days' => fake()->randomElement([0, 7, 30]),
            'features' => ['Feature one', 'Feature two'],
            'is_active' => true,
        ];
    }
}
