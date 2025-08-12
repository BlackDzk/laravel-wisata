<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'        => $this->faker->unique()->word(),
            'description' => $this->faker->optional()->sentence(),
            'price'       => $this->faker->randomFloat(2, 1, 1000),                    // Random price between 1 and 1000
            'stock'       => $this->faker->numberBetween(0, 100),                      // Random stock between 0 and 100
            'category_id' => \App\Models\Category::inRandomOrder()->first()->id,       // Random category ID
            'image'       => $this->faker->optional()->imageUrl(640, 480, 'products'), // Optional image URL
            'status'      => $this->faker->randomElement(['draft', 'published', 'archived']),
            'criteria'    => $this->faker->randomElement(['perorangan', 'rombongan']),
            'favorite'    => $this->faker->boolean(50), // 50% chance of being favorite
        ];
    }

}
