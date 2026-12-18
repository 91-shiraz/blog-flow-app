<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Technology',
                'description' => 'The latest trends, tools, and ideas in modern technology.',
                'image' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=400&h=300&fit=crop',
            ],
            [
                'name' => 'Design',
                'description' => 'UI/UX, visual design, typography, and creative inspiration.',
                'image' => 'https://images.unsplash.com/photo-1561070791-2526d30994b5?w=400&h=300&fit=crop',
            ],
            [
                'name' => 'JavaScript',
                'description' => 'JavaScript frameworks, tips, and performance techniques.',
                'image' => 'https://images.unsplash.com/photo-1579468118864-1b9ea3c0db4a?w=400&h=300&fit=crop',
            ],
            [
                'name' => 'Lifestyle',
                'description' => 'Stories about work, life, balance, and personal growth.',
                'image' => 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=400&h=300&fit=crop',
            ],
            [
                'name' => 'Travel',
                'description' => 'Guides and stories from places around the world.',
                'image' => 'https://images.unsplash.com/photo-1500534623283-312aade485b7?w=400&h=300&fit=crop',
            ],
            [
                'name' => 'Business',
                'description' => 'Entrepreneurship, strategy, and product insights.',
                'image' => 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?w=400&h=300&fit=crop',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($category['name'])],
                $category + ['is_active' => true]
            );
        }
    }
}
