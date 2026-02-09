<?php

namespace Tests\Unit;

use App\Models\Enquiry;
use App\Models\Listing;
use App\Models\User;
use App\Services\EnquiryService;
use Tests\TestCase;

class EnquiryServiceTest extends TestCase
{
    protected EnquiryService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new EnquiryService();
    }

    public function test_customer_can_create_enquiry()
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $listing = Listing::factory()->create(['status' => 'approved']);

        $enquiry = $this->service->createEnquiry($customer, $listing, [
            'subject' => 'Test Enquiry',
            'message' => 'I am interested in your service'
        ]);

        $this->assertNotNull($enquiry->id);
        $this->assertEquals('open', $enquiry->status);
        $this->assertEquals($customer->id, $enquiry->customer_id);
    }

    public function test_cannot_enquire_about_unapproved_listing()
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $listing = Listing::factory()->create(['status' => 'pending']);

        $this->expectException(\Exception::class);
        $this->service->createEnquiry($customer, $listing, [
            'subject' => 'Test',
            'message' => 'Message'
        ]);
    }

    public function test_non_customer_cannot_create_enquiry()
    {
        $provider = User::factory()->create(['role' => 'provider']);
        $listing = Listing::factory()->create(['status' => 'approved']);

        $this->expectException(\Exception::class);
        $this->service->createEnquiry($provider, $listing, [
            'subject' => 'Test',
            'message' => 'Message'
        ]);
    }

    public function test_can_check_if_already_enquired()
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $listing = Listing::factory()->create(['status' => 'approved']);

        Enquiry::factory()->create([
            'customer_id' => $customer->id,
            'listing_id' => $listing->id
        ]);

        $hasEnquired = $this->service->hasCustomerEnquiredAboutListing($customer, $listing);
        $this->assertTrue($hasEnquired);
    }

    public function test_can_mark_enquiry_as_replied()
    {
        $enquiry = Enquiry::factory()->create(['status' => 'open']);

        $this->service->markAsReplied($enquiry);

        $this->assertEquals('replied', $enquiry->fresh()->status);
        $this->assertNotNull($enquiry->fresh()->replied_at);
    }
}
