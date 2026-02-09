<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ListingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'title' => $this->faker->catchPhrase(),
            'description' => $this->faker->paragraphs(3, true),
            'pricing_type' => $this->faker->randomElement(['hourly', 'fixed']),
            'price' => $this->faker->randomFloat(2, 50, 300),
            'city' => $this->faker->city(),
            'suburb' => $this->faker->state(),
            'status' => 'approved',
        ];
    }

    public function draft()
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'draft',
        ]);
    }

    public function pending()
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }

    public function suspended()
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'suspended',
        ]);
    }
}
