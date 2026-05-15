<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        // Hero Banners (Top)
        Banner::create([
            'title' => 'The Next Generation of Tech.',
            'subtitle' => 'Experience the perfect blend of performance and design with our latest flagship devices.',
            'cta_text' => 'Shop Collection',
            'cta_link' => '/products',
            'position' => 'top',
            'page_type' => 'index',
            'status' => true,
            'sort_order' => 1,
        ]);

        Banner::create([
            'title' => 'Summer Fashion Sale',
            'subtitle' => 'Upgrade your wardrobe with our premium selection of light and breathable fabrics. Up to 40% off.',
            'cta_text' => 'Explore Fashion',
            'cta_link' => '/products',
            'position' => 'top',
            'page_type' => 'index',
            'status' => true,
            'sort_order' => 2,
        ]);

        Banner::create([
            'title' => 'Home & Garden Makeover',
            'subtitle' => 'Transform your living space into a sanctuary with our exclusive furniture and decor.',
            'cta_text' => 'Shop Home',
            'cta_link' => '/products',
            'position' => 'top',
            'page_type' => 'index',
            'status' => true,
            'sort_order' => 3,
        ]);

        // Promotional Banners (Middle)
        Banner::create([
            'title' => 'Premium Audio gear',
            'subtitle' => 'Elevate your listening experience.',
            'cta_text' => 'Shop Audio',
            'cta_link' => '#',
            'position' => 'middle',
            'page_type' => 'index',
            'status' => true,
            'sort_order' => 1,
        ]);

        // Device Specific Examples (Top)
        Banner::create([
            'title' => 'Exclusive Mobile Deal',
            'subtitle' => 'This banner is only visible on mobile devices!',
            'cta_text' => 'Grab it Now',
            'cta_link' => '#',
            'position' => 'top',
            'device' => 'mobile',
            'page_type' => 'index',
            'status' => true,
            'sort_order' => 4,
        ]);

        Banner::create([
            'title' => 'Desktop Luxury',
            'subtitle' => 'Only for our desktop users. Experience the wide view.',
            'cta_text' => 'Explore',
            'cta_link' => '#',
            'position' => 'top',
            'device' => 'desktop',
            'page_type' => 'index',
            'status' => true,
            'sort_order' => 5,
        ]);
    }
}
