<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogPostSeeder extends Seeder
{
    public function run(): void
    {
        $category = BlogCategory::updateOrCreate(
            ['slug' => 'jewelry-trends'],
            ['name' => 'Jewelry Trends', 'description' => 'Latest trends in luxury jewelry', 'status' => true]
        );

        $admin = User::first();
        if (!$admin) {
            $admin = User::create([
                'name' => 'Admin',
                'email' => 'admin@dopejewells.com',
                'password' => bcrypt('password'),
            ]);
        }

        $posts = [
            [
                'title' => 'The Art of Layering: Gold Chains & Pendants',
                'summary' => 'Master the trend of layering delicate gold chains for a sophisticated daily look.',
                'content' => '<p>Layering jewelry is more than just putting on multiple pieces; it\'s an art form. Start with a base piece, like a simple 14k gold chain, and build up with different lengths and textures. Adding a statement pendant can anchor the look.</p>',
                'featured_image' => 'luxury/collection_minimal_gold_1777271103129.png',
            ],
            [
                'title' => 'Choosing the Perfect Engagement Ring',
                'summary' => 'A comprehensive guide to selecting a diamond ring that reflects your unique love story.',
                'content' => '<p>An engagement ring is a lifelong commitment. Understanding the 4Cs—Cut, Color, Clarity, and Carat—is essential. But beyond the technicals, the setting and style should resonate with your partner\'s personality.</p>',
                'featured_image' => 'luxury/collection_bridal_rings_1777271050499.png',
            ],
            [
                'title' => 'Sustainable Luxury: Lab-Grown vs. Natural Diamonds',
                'summary' => 'Exploring the beauty and ethical considerations of modern diamond choices.',
                'content' => '<p>The jewelry industry is evolving. Lab-grown diamonds offer the same chemical and physical properties as mined ones but with a smaller environmental footprint. We explore why conscious luxury is the future.</p>',
                'featured_image' => 'luxury/collection_high_jewelry_1777271148166.png',
            ],
            [
                'title' => 'How to Care for Your Heirloom Jewelry',
                'summary' => 'Expert tips on cleaning and storing your precious pieces to ensure they last for generations.',
                'content' => '<p>Proper maintenance is key to preserving the brilliance of your jewelry. Regular professional cleanings, safe storage in lined boxes, and avoiding harsh chemicals will keep your gold and stones sparkling.</p>',
                'featured_image' => 'luxury/brand_story_craftsmanship_1777270984101.png',
            ],
        ];

        foreach ($posts as $post) {
            BlogPost::updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                array_merge($post, [
                    'category_id' => $category->id,
                    'author_id' => $admin->id,
                    'status' => 'published',
                    'published_at' => now(),
                    'is_featured' => true,
                ])
            );
        }
    }
}
