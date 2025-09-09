<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Category;

class MenuItemFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->words(2, true);
        return [
            'category_id' => Category::factory(),
            'name' => ucfirst($name),
            
            'description' => $this->faker->sentence,
            'price' => $this->faker->randomFloat(2, 5, 100),
            'image_path' => null,
            'available' => $this->faker->boolean(90),
            'position' => $this->faker->numberBetween(1, 10),
        ];
    }
}
