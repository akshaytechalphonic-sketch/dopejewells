<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductGallery;
use Illuminate\Support\Str;

class JewelleryProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'name' => 'Eternity Diamond Ring',
                'description' => 'A stunning eternity ring crafted in 18k white gold, featuring brilliant-cut diamonds all around the band. Perfect for engagements or anniversaries.',
                'base_price' => 150000,
                'category_ids' => [2], // Rings
                'image' => 'products/placeholder_ring.jpg'
            ],
            [
                'name' => 'Solitaire Engagement Ring',
                'description' => 'Classic solitaire engagement ring with a 1-carat round brilliant diamond set in platinum. A timeless symbol of love.',
                'base_price' => 250000,
                'category_ids' => [2], // Rings
                'image' => 'products/placeholder_ring.jpg'
            ],
            [
                'name' => 'Rose Gold Minimalist Bracelet',
                'description' => 'An elegant and minimalist bracelet crafted in 18k rose gold. Ideal for daily wear and stacking with other pieces.',
                'base_price' => 45000,
                'category_ids' => [4], // Bracelet
                'image' => 'products/placeholder_bracelet.jpg'
            ],
            [
                'name' => 'Sapphire Tennis Bracelet',
                'description' => 'A breathtaking tennis bracelet featuring alternating deep blue sapphires and sparkling diamonds set in white gold.',
                'base_price' => 180000,
                'category_ids' => [4], // Bracelet
                'image' => 'products/placeholder_bracelet.jpg'
            ],
            [
                'name' => 'Pearl Drop Necklace',
                'description' => 'A sophisticated necklace featuring a pristine South Sea pearl drop on an 18k yellow gold chain.',
                'base_price' => 75000,
                'category_ids' => [5], // Necklace
                'image' => 'products/placeholder_necklace.jpg'
            ],
            [
                'name' => 'Ruby Pendant Necklace',
                'description' => 'A radiant ruby pendant surrounded by a halo of diamonds, suspended on a delicate white gold chain.',
                'base_price' => 120000,
                'category_ids' => [5], // Necklace
                'image' => 'products/placeholder_necklace.jpg'
            ],
            [
                'name' => 'Vintage Cartier Tank Watch',
                'description' => 'An authentic vintage Cartier Tank watch with a classic leather strap and gold-plated case. A true collector\'s item.',
                'base_price' => 350000,
                'category_ids' => [3], // Watch
                'image' => 'products/placeholder_watch.jpg'
            ],
            [
                'name' => 'Rolex Datejust Gold',
                'description' => 'The iconic Rolex Datejust featuring a two-tone steel and 18k yellow gold jubilee bracelet with a champagne dial.',
                'base_price' => 850000,
                'category_ids' => [3], // Watch
                'image' => 'products/placeholder_watch.jpg'
            ],
            [
                'name' => 'Platinum Wedding Band',
                'description' => 'A simple, polished platinum wedding band. Heavy, durable, and symbolizing everlasting commitment.',
                'base_price' => 60000,
                'category_ids' => [2], // Rings
                'image' => 'products/placeholder_ring.jpg'
            ],
            [
                'name' => 'Emerald Cut Diamond Necklace',
                'description' => 'A luxurious necklace showcasing a magnificent emerald-cut diamond center stone accented with a diamond halo.',
                'base_price' => 450000,
                'category_ids' => [5], // Necklace
                'image' => 'products/placeholder_necklace.jpg'
            ]
        ];

        foreach ($products as $data) {
            $product = Product::create([
                'name' => $data['name'],
                'slug' => Str::slug($data['name']),
                'description' => $data['description'],
                'base_price' => $data['base_price'],
                'status' => 'active',
                'vendor_id' => 1,
                'brand_id' => 1,
                'discount_type' => 'percent',
                'discount_value' => rand(5, 15),
            ]);

            // Sync categories
            if (isset($data['category_ids'])) {
                $product->categories()->sync($data['category_ids']);
            }

            // Create a default variant
            ProductVariant::create([
                'product_id' => $product->id,
                'sku' => 'SKU-' . strtoupper(Str::random(6)),
                'price' => $data['base_price'],
                'stock_quantity' => rand(5, 20),
            ]);

            // Create a gallery image
            ProductGallery::create([
                'product_id' => $product->id,
                'image_url' => $data['image'],
                'sort_order' => 0
            ]);
        }
    }
}
