<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingPayment;
use App\Models\PricingPackage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingAndPricingTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_balance_is_derived_from_multiple_payments(): void
    {
        $booking = Booking::create([
            'couple_names' => 'Alex & Jamie',
            'event_date' => '2027-02-20',
            'location' => 'Auckland',
            'total_amount' => 4000,
            'status' => 'confirmed',
        ]);

        BookingPayment::create([
            'booking_id' => $booking->id,
            'amount' => 1000,
            'paid_at' => now()->toDateString(),
        ]);
        BookingPayment::create([
            'booking_id' => $booking->id,
            'amount' => 500,
            'paid_at' => now()->toDateString(),
        ]);

        $booking->refresh();

        $this->assertSame('1500.00', $booking->amount_paid);
        $this->assertSame('2500.00', $booking->balance);
    }

    public function test_homepage_only_exposes_visible_public_pricing_packages(): void
    {
        PricingPackage::create([
            'name' => 'Signature',
            'price_label' => 'From NZ$2,800',
            'features' => ['Consultation', 'Online gallery'],
            'is_visible' => true,
            'sort_order' => 10,
        ]);
        PricingPackage::create([
            'name' => 'Private offer',
            'price_label' => 'NZ$999',
            'is_visible' => false,
            'sort_order' => 20,
        ]);

        $this->getJson('/api/v1/homepage')
            ->assertOk()
            ->assertJsonCount(1, 'pricing_packages')
            ->assertJsonPath('pricing_packages.0.name', 'Signature')
            ->assertJsonMissingPath('pricing_packages.1');
    }
}
