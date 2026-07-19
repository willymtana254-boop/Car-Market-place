<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CarListingFactory extends Factory
{
    public function definition(): array
    {
        $makesModels = [
            'Toyota' => ['Corolla', 'RAV4', 'Land Cruiser', 'Hilux'],
            'Honda' => ['Civic', 'CR-V', 'Accord'],
            'Nissan' => ['X-Trail', 'Note', 'Navara'],
            'Mercedes-Benz' => ['C-Class', 'E-Class', 'GLA'],
            'Subaru' => ['Forester', 'Outback'],
        ];
        $make = fake()->randomElement(array_keys($makesModels));
        $model = fake()->randomElement($makesModels[$make]);
        $year = fake()->numberBetween(2010, 2025);
        $condition = fake()->randomElement(['new', 'used']);

        return [
            'title' => "{$year} {$make} {$model}",
            'make' => $make,
            'model' => $model,
            'year' => $year,
            'condition' => $condition,
            'price' => fake()->numberBetween(8000, 60000),
            'currency' => 'USD',
            'vin' => strtoupper(fake()->unique()->bothify('#?#?#?#?#?#?#?#?#?')),
            'mileage' => $condition === 'new' ? fake()->numberBetween(0, 50) : fake()->numberBetween(5000, 180000),
            'transmission' => fake()->randomElement(['automatic', 'manual']),
            'fuel_type' => fake()->randomElement(['petrol', 'diesel', 'hybrid', 'electric']),
            'body_type' => fake()->randomElement(['sedan', 'suv', 'hatchback', 'pickup']),
            'color' => fake()->safeColorName(),
            'location' => fake()->city(),
            'description' => fake()->paragraph(),
            'status' => 'available',
            'is_featured' => fake()->boolean(20),
        ];
    }
}
