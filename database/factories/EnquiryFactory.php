<?php

namespace Database\Factories;

use App\Models\Enquiry;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EnquiryFactory extends Factory
{
    public function definition(): array
    {
        $listing = Listing::factory()->create();
        return [
            'listing_id' => $listing->id,
            'customer_id' => User::factory()->create(['role' => 'customer'])->id,
            'provider_id' => $listing->user_id,
            'subject' => $this->faker->sentence(),
            'message' => $this->faker->paragraphs(2, true),
            'status' => 'open',
        ];
    }

    public function replied()
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'replied',
            'replied_at' => now(),
        ]);
    }

    public function closed()
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'closed',
        ]);
    }
}
