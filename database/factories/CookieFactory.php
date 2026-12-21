<?php

namespace Database\Factories;

use App\Models\Cookie;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cookie>
 */
class CookieFactory extends Factory
{
    protected $model = Cookie::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Chocolate Chip', 'Oatmeal Raisin', 'Snickerdoodle', 'Peanut Butter']),
            'quantity' => fake()->numberBetween(10, 500),
            'production_date' => fake()->dateTimeBetween('-30 days'),
        ];
    }
}
