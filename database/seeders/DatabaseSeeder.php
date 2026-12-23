<?php

namespace Database\Seeders;

use App\Models\CarListing;
use App\Models\Dealer;
use App\Models\Mechanic;
use App\Models\OwnershipRecord;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $dealerUser = User::factory()->create([
            'name' => 'Nairobi Auto Deals',
            'email' => 'dealer@example.com',
            'role' => 'dealer',
        ]);

        $dealer = Dealer::create([
            'user_id' => $dealerUser->id,
            'business_name' => 'Nairobi Auto Deals',
            'license_number' => 'DLR-10293',
            'location' => 'Nairobi, Kenya',
            'description' => 'Trusted dealership specializing in new and certified pre-owned vehicles.',
            'is_verified' => true,
            'verified_at' => now(),
        ]);

        $mechanicUser = User::factory()->create([
            'name' => 'John Mwangi',
            'email' => 'mechanic@example.com',
            'role' => 'mechanic',
        ]);

        Mechanic::create([
            'user_id' => $mechanicUser->id,
            'business_name' => 'Mwangi Auto Clinic',
            'specialty' => 'Engine diagnostics & pre-purchase inspection',
            'location' => 'Nairobi, Kenya',
            'years_experience' => 12,
            'bio' => 'Certified mechanic offering independent pre-purchase inspections.',
            'is_verified' => true,
            'verified_at' => now(),
        ]);

        User::factory()->create([
            'name' => 'Test Buyer',
            'email' => 'buyer@example.com',
            'role' => 'buyer',
        ]);

        $listings = CarListing::factory()
            ->count(10)
            ->for($dealerUser, 'seller')
            ->create(['dealer_id' => $dealer->id]);

        // Mark roughly half as "Cars360-style" verified & inspected
        $listings->take(5)->each(function (CarListing $listing) {
            $listing->update([
                'is_verified' => true,
                'inspected_at' => now()->subDays(rand(1, 30)),
                'inspection_score' => rand(80, 98),
                'inspection_notes' => 'Passed multi-point inspection: engine, brakes, suspension, electricals.',
            ]);
        });

        foreach ($listings as $listing) {
            OwnershipRecord::create([
                'car_listing_id' => $listing->id,
                'owner_name' => $dealer->business_name,
                'owned_from' => now()->subYears(2),
                'event_type' => 'registration',
                'notes' => 'Initial registration.',
            ]);
        }
    }
}
