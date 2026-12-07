<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 999),
            'category' => fake()->randomElement(['Signature Menu', 'Catering & Banquet', 'Cakes & Hampers', 'Event Space']),
            'price' => 'Rp '.number_format(fake()->numberBetween(150, 950) * 1000, 0, ',', '.'),
            'description' => fake()->paragraph(3),
            'image' => 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=1200&q=80',
            'is_featured' => true,
        ];
    }
}
