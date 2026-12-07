<?php

namespace Database\Factories;

use App\Models\Outlet;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Outlet>
 */
class OutletFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'GIOI '.fake()->unique()->city();

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 999),
            'brand' => fake()->randomElement(['GIOI Bistro & Cafe', 'GIOI Cafe', 'The Brassey', 'Shabu Baru']),
            'city' => fake()->randomElement(['Jakarta Selatan', 'Jakarta Pusat', 'Jakarta Utara', 'Bali', 'Tangerang']),
            'address' => fake()->address(),
            'capacity' => fake()->numberBetween(50, 250).' Pax',
            'rsvp' => '+62 812 '.fake()->numerify('#### ####'),
            'image' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1200&q=80',
            'description' => fake()->paragraph(3),
        ];
    }
}
