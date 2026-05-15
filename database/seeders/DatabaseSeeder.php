<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admins
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin User', 'password' => bcrypt('password')]
        );

        // 2. Create Brands
        $brands = [];
        foreach (['Nike', 'Sony', 'Apple', 'Samsung', 'Adidas'] as $brandName) {
            $brands[] = \App\Models\Brand::firstOrCreate(['name' => $brandName]);
        }

        // 3. Create Vendors
        $vendors = [];
        for ($i = 1; $i <= 5; $i++) {
            $vendors[] = \App\Models\Vendor::firstOrCreate(
                ['email' => "vendor$i@example.com"],
                [
                    'name' => "Vendor Store $i",
                    'phone' => "123-456-000$i",
                    'password' => bcrypt('password')
                ]
            );
        }

        // 4. Create Categories
        $electronics = \App\Models\Category::firstOrCreate(['name' => 'Electronics']);
        $clothing = \App\Models\Category::firstOrCreate(['name' => 'Clothing']);
        $home = \App\Models\Category::firstOrCreate(['name' => 'Home & Garden']);

        // Subcats
        $phones = \App\Models\Category::firstOrCreate(['name' => 'Smartphones', 'parent_category_id' => $electronics->id]);
        $laptops = \App\Models\Category::firstOrCreate(['name' => 'Laptops', 'parent_category_id' => $electronics->id]);
        $shoes = \App\Models\Category::firstOrCreate(['name' => 'Shoes', 'parent_category_id' => $clothing->id]);

        $categories = [$phones, $laptops, $shoes, $home];

        // 4.1 Create Attributes & Map to Categories
        $size = \App\Models\Attribute::firstOrCreate(['name' => 'Size']);
        foreach (['S', 'M', 'L', 'XL'] as $v)
            $size->attributeValues()->firstOrCreate(['value' => $v]);

        $color = \App\Models\Attribute::firstOrCreate(['name' => 'Color']);
        foreach (['Black', 'White', 'Silver', 'Gold'] as $v)
            $color->attributeValues()->firstOrCreate(['value' => $v]);

        $ram = \App\Models\Attribute::firstOrCreate(['name' => 'RAM']);
        foreach (['4GB', '8GB', '16GB', '32GB'] as $v)
            $ram->attributeValues()->firstOrCreate(['value' => $v]);

        $storage = \App\Models\Attribute::firstOrCreate(['name' => 'Storage']);
        foreach (['128GB', '256GB', '512GB', '1TB'] as $v)
            $storage->attributeValues()->firstOrCreate(['value' => $v]);

        // Mapping
        $phones->attributes()->sync([$ram->id, $storage->id]);
        $laptops->attributes()->sync([$ram->id, $storage->id]);
        $shoes->attributes()->sync([$size->id, $color->id]);
        $clothing->attributes()->sync([$size->id, $color->id]);

        // Granular Mapping (Restrictions)
        // Phones: only 8GB, 16GB RAM
        $phones->attributeValues()->sync(array_merge(
            $ram->attributeValues()->whereIn('value', ['8GB', '16GB'])->pluck('id')->toArray(),
            $storage->attributeValues()->whereIn('value', ['128GB', '256GB'])->pluck('id')->toArray()
        ));

        // Laptops: only 16GB, 32GB RAM
        $laptops->attributeValues()->sync(array_merge(
            $ram->attributeValues()->whereIn('value', ['16GB', '32GB'])->pluck('id')->toArray(),
            $storage->attributeValues()->whereIn('value', ['512GB', '1TB'])->pluck('id')->toArray()
        ));

        // 5. Create Products & Variants
        $faker = \Faker\Factory::create();

        // Let's only seed products if not enough exist
        if (\App\Models\Product::count() < 50) {
            for ($i = 1; $i <= 50; $i++) {
                $vendor = $faker->randomElement($vendors);
                $brand = $faker->randomElement($brands);
                $category = $faker->randomElement($categories);

                // Product
                $product = \App\Models\Product::create([
                    'name' => $faker->catchPhrase,
                    'description' => $faker->paragraph,
                    'base_price' => $faker->randomFloat(2, 20, 1000),
                    'vendor_id' => $vendor->id,
                    'brand_id' => $brand->id,
                ]);

                // Sync Category
                $product->categories()->attach($category->id);

                // Create 1-3 variants per product
                $variantCount = rand(1, 3);
                for ($v = 1; $v <= $variantCount; $v++) {
                    \App\Models\ProductVariant::create([
                        'product_id' => $product->id,
                        'sku' => "SKU-{$product->id}-V{$v}-" . strtoupper(Str::random(4)),
                        'price' => $product->base_price + rand(0, 50),
                        'stock_quantity' => rand(0, 100),
                    ]);
                }
            }
        }
        // 6. Create Test Customer
        \App\Models\Customer::firstOrCreate(
            ['email' => 'test-customer@example.com'],
            [
                'name' => 'Test Customer',
                'password' => bcrypt('password'),
                'phone' => '9876543210'
            ]
        );

        // 7. Seed Countries and States
        $this->call(IndiaStateSeeder::class);
    }
}
