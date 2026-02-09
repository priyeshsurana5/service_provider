<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use Tests\TestCase;

class ListingFeatureTest extends TestCase
{
    public function test_guest_can_view_approved_listing()
    {
        $listing = Listing::factory()->create(['status' => 'approved']);

        $response = $this->get(route('listings.show', $listing));

        $response->assertStatus(200);
        $response->assertSee($listing->title);
    }

    public function test_provider_can_create_listing()
    {
        $provider = User::factory()->create(['role' => 'provider']);
        $category = Category::factory()->create();

        $response = $this->actingAs($provider)
            ->post(route('listings.store'), [
                'title' => 'New Service',
                'description' => 'Professional service',
                'category_id' => $category->id,
                'pricing_type' => 'hourly',
                'price' => 100,
                'city' => 'Sydney',
                'suburb' => 'Parramatta',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('listings', ['title' => 'New Service']);
    }

    public function test_customer_cannot_create_listing()
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $category = Category::factory()->create();

        $response = $this->actingAs($customer)
            ->post(route('listings.store'), [
                'title' => 'Test',
                'description' => 'Test',
                'category_id' => $category->id,
                'pricing_type' => 'hourly',
                'price' => 100,
                'city' => 'Sydney',
                'suburb' => 'Test',
            ]);

        $response->assertStatus(403);
    }

    public function test_provider_can_edit_own_listing()
    {
        $provider = User::factory()->create(['role' => 'provider']);
        $listing = Listing::factory()->create([
            'user_id' => $provider->id,
            'status' => 'draft'
        ]);

        $response = $this->actingAs($provider)
            ->put(route('listings.update', $listing), [
                'title' => 'Updated Title',
                'description' => $listing->description,
                'category_id' => $listing->category_id,
                'pricing_type' => $listing->pricing_type,
                'price' => $listing->price,
                'city' => $listing->city,
                'suburb' => $listing->suburb,
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('listings', ['title' => 'Updated Title']);
    }

    public function test_provider_cannot_edit_approved_listing()
    {
        $provider = User::factory()->create(['role' => 'provider']);
        $listing = Listing::factory()->create([
            'user_id' => $provider->id,
            'status' => 'approved'
        ]);

        $response = $this->actingAs($provider)
            ->put(route('listings.update', $listing), [
                'title' => 'Updated',
                'description' => 'Test',
                'category_id' => $listing->category_id,
                'pricing_type' => $listing->pricing_type,
                'price' => $listing->price,
                'city' => $listing->city,
                'suburb' => $listing->suburb,
            ]);

        $response->assertStatus(403);
    }

    public function test_search_filters_listings_by_keyword()
    {
        Listing::factory()->create([
            'status' => 'approved',
            'title' => 'Plumbing Services'
        ]);
        Listing::factory()->create([
            'status' => 'approved',
            'title' => 'Electrical Services'
        ]);

        $response = $this->get(route('listings.search', ['keywords' => 'Plumbing']));

        $response->assertStatus(200);
        $response->assertSee('Plumbing Services');
    }
}
