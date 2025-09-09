<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\MenuItem;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Soups',
            'Kebabs',
            'Desserts',
            'Drinks'
        ];

        foreach ($categories as $index => $catName) {
            $category = Category::create([
                'name' => $catName,
                'description' => null,
                'position' => $index + 1,
                'image_path' => 'categories/.jpg'
            ]);

            MenuItem::factory(5)->create([
                'category_id' => $category->id
            ]);
        }
    }
}
