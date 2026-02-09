<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use App\Services\ListingService;
use Tests\TestCase;

class ListingServiceTest extends TestCase
{
    protected ListingService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ListingService();
    }

    public function test_can_create_listing()
    {
        $provider = User::factory()->create(['role' => 'provider']);
        $category = Category::factory()->create();

        $listing = $this->service->createListing([
            'user_id' => $provider->id,
            'category_id' => $category->id,
            'title' => 'Test Listing',
            'description' => 'Test description',
            'pricing_type' => 'hourly',
            'price' => 100,
            'city' => 'Sydney',
            'suburb' => 'Parramatta',
        ]);

        $this->assertNotNull($listing->id);
        $this->assertEquals('pending', $listing->status);
        $this->assertEquals('Test Listing', $listing->title);
    }

    public function test_cannot_update_approved_listing()
    {
        $listing = Listing::factory()->create(['status' => 'approved']);

        $this->expectException(\Exception::class);
        $this->service->updateListing($listing, ['title' => 'Updated']);
    }

    public function test_can_search_listings_by_keyword()
    {
        $listing = Listing::factory()->create([
            'status' => 'approved',
            'title' => 'Plumbing Services'
        ]);

        $results = $this->service->searchListings(['keywords' => 'Plumbing']);

        $this->assertTrue($results->total() > 0);
    }

    public function test_can_search_listings_by_price_range()
    {
        Listing::factory()->create(['status' => 'approved', 'price' => 50]);
        Listing::factory()->create(['status' => 'approved', 'price' => 150]);

        $results = $this->service->searchListings([
            'min_price' => 40,
            'max_price' => 100
        ]);

        $this->assertTrue($results->total() > 0);
    }

    public function test_cannot_delete_non_draft_listing()
    {
        $listing = Listing::factory()->create(['status' => 'approved']);

        $this->expectException(\Exception::class);
        $this->service->deleteListing($listing);
    }
}
