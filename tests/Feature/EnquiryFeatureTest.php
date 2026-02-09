<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\Listing;
use App\Models\User;
use Tests\TestCase;

class EnquiryFeatureTest extends TestCase
{
    public function test_customer_can_send_enquiry()
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $listing = Listing::factory()->create(['status' => 'approved']);

        $response = $this->actingAs($customer)
            ->post(route('enquiries.store', $listing), [
                'subject' => 'Enquiry about service',
                'message' => 'I am very interested in your service. Can you provide a quote?',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('enquiries', ['subject' => 'Enquiry about service']);
    }

    public function test_customer_cannot_send_duplicate_enquiry()
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $listing = Listing::factory()->create(['status' => 'approved']);

        // First enquiry
        $this->actingAs($customer)
            ->post(route('enquiries.store', $listing), [
                'subject' => 'First',
                'message' => 'Message',
            ]);

        // Second enquiry (should fail)
        $response = $this->actingAs($customer)
            ->post(route('enquiries.store', $listing), [
                'subject' => 'Second',
                'message' => 'Message',
            ]);

        $response->assertStatus(302);
        $this->assertEquals(1, Enquiry::where('customer_id', $customer->id)->where('listing_id', $listing->id)->count());
    }

    public function test_provider_can_view_enquiries()
    {
        $provider = User::factory()->create(['role' => 'provider']);
        $listing = Listing::factory()->create([
            'user_id' => $provider->id,
            'status' => 'approved'
        ]);
        $customer = User::factory()->create(['role' => 'customer']);

        Enquiry::factory()->create([
            'listing_id' => $listing->id,
            'provider_id' => $provider->id,
            'customer_id' => $customer->id,
        ]);

        $response = $this->actingAs($provider)->get(route('enquiries.index'));

        $response->assertStatus(200);
    }

    public function test_provider_can_mark_enquiry_as_replied()
    {
        $provider = User::factory()->create(['role' => 'provider']);
        $enquiry = Enquiry::factory()->create([
            'provider_id' => $provider->id,
            'status' => 'open'
        ]);

        $response = $this->actingAs($provider)
            ->post(route('enquiries.mark-replied', $enquiry));

        $response->assertRedirect();
        $this->assertEquals('replied', $enquiry->fresh()->status);
    }
}
