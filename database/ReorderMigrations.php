<?php

$dir = __DIR__ . '/migrations';
$files = scandir($dir);

$order = [
    'users' => 10,
    'cache' => 11,
    'jobs' => 12,
    
    // Level 1 (No dependencies)
    'vendors' => 20,
    'brands' => 21,
    'categories' => 22,
    'variant_options' => 23,
    'customers' => 24,
    'promotions' => 25,
    
    // Level 2
    'products' => 30, // vendor, brand
    'addresses' => 31, // customer
    'shopping_carts' => 32, // customer
    
    // Level 3
    'product_variants' => 40, // product
    'product_categories' => 41, // product, category
    'product_galleries' => 42, // product
    'orders' => 43, // customer, address
    'variant_option_values' => 44, // variant_options
    
    // Level 4
    'cart_items' => 50, // shopping_cart, product_variant
    'order_items' => 51, // order, product_variant
    'payments' => 52, // order
    'shipments' => 53, // order
    'order_promotions' => 54, // order, promotion
    'variant_galleries' => 55, // product_variant
    
    // Level 5
    'product_variant_values' => 60, // product_variant, variant_option_values
];

foreach ($files as $file) {
    if (strpos($file, '.php') === false) continue;
    
    // extract base name from '2026_03_13_050146_create_vendors_table.php'
    // or '0001_01_01_000000_create_users_table.php'
    if (preg_match('/^\d+_\d+_\d+_\d+_create_(.*)_table\.php$/', $file, $matches)) {
        $name = $matches[1];
        if (isset($order[$name])) {
            $prefix = '2026_01_01_' . str_pad($order[$name], 6, '0', STR_PAD_LEFT);
            $newName = $prefix . "_create_{$name}_table.php";
            if ($file !== $newName) {
                rename($dir . '/' . $file, $dir . '/' . $newName);
                echo "Renamed $file to $newName\n";
            }
        }
    }
}
