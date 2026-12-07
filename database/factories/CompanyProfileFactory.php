<?php

namespace Database\Factories;

use App\Models\CompanyProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CompanyProfile>
 */
class CompanyProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'company_name' => fake()->company(),
            'tagline' => fake()->catchPhrase(),
            'founded_year' => '2016',
            'founder_name' => fake()->name(),
            'founder_title' => 'Founder & CEO',
            'hero_title' => fake()->sentence(6),
            'hero_subtitle' => fake()->paragraph(2),
            'about_description' => fake()->paragraph(4),
            'vision' => fake()->paragraph(2),
            'mission' => fake()->paragraph(2),
            'email' => fake()->companyEmail(),
            'phone' => '+62 21 '.fake()->numerify('#### ####'),
            'address' => fake()->address(),
            'image' => 'https://images.unsplash.com/photo-1578474846511-04ba529f0b88?auto=format&fit=crop&w=1000&q=80',
            'is_active' => false,
        ];
    }
}
