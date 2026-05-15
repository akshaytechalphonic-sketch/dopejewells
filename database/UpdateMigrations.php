<?php

$dir = __DIR__ . '/migrations';
$files = scandir($dir);

$schemas = [
    'products' => "
            \$table->bigIncrements('id');
            \$table->string('name');
            \$table->text('description');
            \$table->decimal('base_price', 10, 2);
            \$table->unsignedBigInteger('vendor_id');
            \$table->unsignedBigInteger('brand_id');
            \$table->timestamps();
            
            \$table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('cascade');
            \$table->foreign('brand_id')->references('id')->on('brands')->onDelete('cascade');
    ",
    'categories' => "
            \$table->bigIncrements('id');
            \$table->string('name');
            \$table->unsignedBigInteger('parent_category_id')->nullable();
            \$table->timestamps();
            
            \$table->foreign('parent_category_id')->references('id')->on('categories')->onDelete('set null');
    ",
    'product_categories' => "
            \$table->bigIncrements('id');
            \$table->unsignedBigInteger('product_id');
            \$table->unsignedBigInteger('category_id');
            \$table->timestamps();
            
            \$table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            \$table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
    ",
    'product_variants' => "
            \$table->bigIncrements('id');
            \$table->unsignedBigInteger('product_id');
            \$table->string('sku')->unique();
            \$table->decimal('price', 10, 2);
            \$table->integer('stock_quantity');
            \$table->string('color')->nullable();
            \$table->timestamps();
            
            \$table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
    ",
    'vendors' => "
            \$table->bigIncrements('id');
            \$table->string('name');
            \$table->string('email')->unique();
            \$table->string('phone')->nullable();
            \$table->timestamps();
    ",
    'brands' => "
            \$table->bigIncrements('id');
            \$table->string('name');
            \$table->string('logo_url')->nullable();
            \$table->timestamps();
    ",
    'customers' => "
            \$table->bigIncrements('id');
            \$table->string('name');
            \$table->string('email')->unique();
            \$table->string('phone')->nullable();
            \$table->string('password_hash');
            \$table->timestamps();
    ",
    'addresses' => "
            \$table->bigIncrements('id');
            \$table->unsignedBigInteger('customer_id');
            \$table->string('street');
            \$table->string('city');
            \$table->string('state');
            \$table->string('postal_code');
            \$table->string('country');
            \$table->boolean('is_default')->default(false);
            \$table->timestamps();
            
            \$table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
    ",
    'shopping_carts' => "
            \$table->bigIncrements('id');
            \$table->unsignedBigInteger('customer_id');
            \$table->timestamps();
            
            \$table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
    ",
    'cart_items' => "
            \$table->bigIncrements('id');
            \$table->unsignedBigInteger('cart_id');
            \$table->unsignedBigInteger('variant_id');
            \$table->integer('quantity');
            \$table->timestamps();
            
            \$table->foreign('cart_id')->references('id')->on('shopping_carts')->onDelete('cascade');
            \$table->foreign('variant_id')->references('id')->on('product_variants')->onDelete('cascade');
    ",
    'orders' => "
            \$table->bigIncrements('id');
            \$table->unsignedBigInteger('customer_id');
            \$table->unsignedBigInteger('shipping_address_id');
            \$table->string('status');
            \$table->decimal('total_amount', 10, 2);
            \$table->decimal('discount_amount', 10, 2)->default(0);
            \$table->timestamps();
            
            \$table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
            \$table->foreign('shipping_address_id')->references('id')->on('addresses')->onDelete('cascade');
    ",
    'order_items' => "
            \$table->bigIncrements('id');
            \$table->unsignedBigInteger('order_id');
            \$table->unsignedBigInteger('variant_id');
            \$table->integer('quantity');
            \$table->decimal('unit_price', 10, 2);
            \$table->timestamps();
            
            \$table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            \$table->foreign('variant_id')->references('id')->on('product_variants')->onDelete('cascade');
    ",
    'payments' => "
            \$table->bigIncrements('id');
            \$table->unsignedBigInteger('order_id');
            \$table->string('method');
            \$table->string('status');
            \$table->decimal('amount', 10, 2);
            \$table->timestamp('paid_at')->nullable();
            \$table->timestamps();
            
            \$table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
    ",
    'shipments' => "
            \$table->bigIncrements('id');
            \$table->unsignedBigInteger('order_id');
            \$table->string('carrier');
            \$table->string('tracking_number');
            \$table->string('status');
            \$table->timestamp('shipped_at')->nullable();
            \$table->timestamp('delivered_at')->nullable();
            \$table->timestamps();
            
            \$table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
    ",
    'promotions' => "
            \$table->bigIncrements('id');
            \$table->string('code')->unique();
            \$table->string('discount_type');
            \$table->decimal('discount_value', 10, 2);
            \$table->timestamp('valid_from')->nullable();
            \$table->timestamp('valid_until')->nullable();
            \$table->timestamps();
    ",
    'order_promotions' => "
            \$table->bigIncrements('id');
            \$table->unsignedBigInteger('order_id');
            \$table->unsignedBigInteger('promotion_id');
            \$table->timestamps();
            
            \$table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            \$table->foreign('promotion_id')->references('id')->on('promotions')->onDelete('cascade');
    ",
    'variant_options' => "
            \$table->bigIncrements('id');
            \$table->string('name');
            \$table->timestamps();
    ",
    'variant_option_values' => "
            \$table->bigIncrements('id');
            \$table->unsignedBigInteger('option_id');
            \$table->string('value');
            \$table->timestamps();
            
            \$table->foreign('option_id')->references('id')->on('variant_options')->onDelete('cascade');
    ",
    'product_variant_values' => "
            \$table->bigIncrements('id');
            \$table->unsignedBigInteger('variant_id');
            \$table->unsignedBigInteger('option_value_id');
            \$table->timestamps();
            
            \$table->foreign('variant_id')->references('id')->on('product_variants')->onDelete('cascade');
            \$table->foreign('option_value_id')->references('id')->on('variant_option_values')->onDelete('cascade');
    ",
    'product_galleries' => "
            \$table->bigIncrements('id');
            \$table->unsignedBigInteger('product_id');
            \$table->string('image_url');
            \$table->string('alt_text')->nullable();
            \$table->integer('sort_order')->default(0);
            \$table->timestamps();
            
            \$table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
    ",
    'variant_galleries' => "
            \$table->bigIncrements('id');
            \$table->unsignedBigInteger('variant_id');
            \$table->string('image_url');
            \$table->string('alt_text')->nullable();
            \$table->integer('sort_order')->default(0);
            \$table->timestamps();
            
            \$table->foreign('variant_id')->references('id')->on('product_variants')->onDelete('cascade');
    "
];

foreach ($files as $file) {
    if (strpos($file, '.php') === false) continue;
    if (strpos($file, 'create_users_table') !== false) continue;
    if (strpos($file, 'create_cache_table') !== false) continue;
    if (strpos($file, 'create_jobs_table') !== false) continue;

    $filePath = $dir . '/' . $file;
    $content = file_get_contents($filePath);
    
    // Extract table name from migration file name
    preg_match('/create_(.*)_table/', $file, $matches);
    if (!isset($matches[1])) continue;
    
    $tableName = $matches[1];
    
    if (isset($schemas[$tableName])) {
        // Replace the default boilerplate with the new schema inside the up() method
        // finding Schema::create('$tableName', function (Blueprint $table) { ... });
        
        $pattern = "/Schema::create\('$tableName', function \(Blueprint \\\$table\) \{(.*?)\}\);/s";
        $replacement = "Schema::create('$tableName', function (Blueprint \$table) {\n" . $schemas[$tableName] . "\n        });";
        
        $newContent = preg_replace($pattern, $replacement, $content);
        file_put_contents($filePath, $newContent);
        echo "Updated migration for table: $tableName\n";
    }
}
