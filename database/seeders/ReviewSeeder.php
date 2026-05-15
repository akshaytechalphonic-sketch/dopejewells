<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = \App\Models\Product::all();
        $customers = \App\Models\Customer::all();

        foreach ($products as $product) {
            // Seed two reviews for every product
            \App\Models\Review::create([
                'product_id' => $product->id,
                'customer_id' => $customers->isNotEmpty() ? $customers->random()->id : null,
                'rating' => rand(4, 5),
                'review' => "Absolutely love this jewelry! The quality is exceptional and it arrived much faster than expected.",
                'status' => 'approved',
            ]);

            \App\Models\Review::create([
                'product_id' => $product->id,
                'customer_id' => $customers->isNotEmpty() ? $customers->random()->id : null,
                'rating' => rand(3, 5),
                'review' => "Great piece of craftsmanship. It looks even better in person. Would definitely recommend to others.",
                'status' => 'approved',
            ]);
        }
    }
}
