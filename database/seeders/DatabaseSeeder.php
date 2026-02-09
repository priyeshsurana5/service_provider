<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Create test customer
        User::firstOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'John Customer',
                'password' => bcrypt('password'),
                'role' => 'customer',
                'email_verified_at' => now(),
            ]
        );

        // Create test providers
        $providers = [
            [
                'name' => 'Sarah Plumber',
                'email' => 'sarah.plumber@example.com',
                'role' => 'provider',
                'city' => 'Sydney',
                'suburb' => 'Parramatta',
            ],
            [
                'name' => 'Mike Electrician',
                'email' => 'mike.electrician@example.com',
                'role' => 'provider',
                'city' => 'Sydney',
                'suburb' => 'Penrith',
            ],
            [
                'name' => 'Emma Cleaner',
                'email' => 'emma.cleaner@example.com',
                'role' => 'provider',
                'city' => 'Sydney',
                'suburb' => 'Manly',
            ],
        ];

        foreach ($providers as $provider) {
            User::firstOrCreate(
                ['email' => $provider['email']],
                array_merge($provider, ['password' => bcrypt('password'), 'email_verified_at' => now()])
            );
        }

        // Create categories
        $categories = [
            'Plumbing',
            'Electrical',
            'Cleaning',
            'Handyman',
            'Landscaping',
            'Painting',
            'Carpentry',
            'HVAC',
        ];

        foreach ($categories as $categoryName) {
            Category::firstOrCreate(['name' => $categoryName]);
        }

        // Create sample listings
        $providers = User::where('role', 'provider')->get();
        $categories = Category::all();

        foreach ($providers as $provider) {
            for ($i = 0; $i < 3; $i++) {
                Listing::create([
                    'user_id' => $provider->id,
                    'category_id' => $categories->random()->id,
                    'title' => 'Professional ' . $categories->random()->name . ' Services',
                    'description' => 'Experienced professional offering high-quality services. Fully licensed and insured. Fast response times. Free quotes available. Contact for more information.',
                    'pricing_type' => ['hourly', 'fixed'][array_rand([0, 1])],
                    'price' => rand(50, 200),
                    'city' => 'Sydney',
                    'suburb' => $provider->suburb,
                    'status' => 'approved',
                ]);
            }
        }
    }
}
