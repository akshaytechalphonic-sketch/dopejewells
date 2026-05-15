<?php

$dir = __DIR__ . '/Models';

$models = [
    'Vendor' => [
        'fillable' => "['name', 'email', 'phone']",
        'relations' => "
    public function products() { return \$this->hasMany(Product::class); }
"
    ],
    'Brand' => [
        'fillable' => "['name', 'logo_url']",
        'relations' => "
    public function products() { return \$this->hasMany(Product::class); }
"
    ],
    'Category' => [
        'fillable' => "['name', 'parent_category_id']",
        'relations' => "
    public function parent() { return \$this->belongsTo(Category::class, 'parent_category_id'); }
    public function children() { return \$this->hasMany(Category::class, 'parent_category_id'); }
    public function products() { return \$this->belongsToMany(Product::class, 'product_categories'); }
"
    ],
    'Product' => [
        'fillable' => "['name', 'description', 'base_price', 'vendor_id', 'brand_id']",
        'relations' => "
    public function vendor() { return \$this->belongsTo(Vendor::class); }
    public function brand() { return \$this->belongsTo(Brand::class); }
    public function categories() { return \$this->belongsToMany(Category::class, 'product_categories'); }
    public function variants() { return \$this->hasMany(ProductVariant::class); }
    public function galleries() { return \$this->hasMany(ProductGallery::class); }
"
    ],
    'ProductCategory' => [
        'fillable' => "['product_id', 'category_id']",
        'relations' => ""
    ],
    'ProductVariant' => [
        'fillable' => "['product_id', 'sku', 'price', 'stock_quantity', 'color']",
        'relations' => "
    public function product() { return \$this->belongsTo(Product::class); }
    public function optionValues() { return \$this->belongsToMany(VariantOptionValue::class, 'product_variant_values'); }
    public function galleries() { return \$this->hasMany(VariantGallery::class, 'variant_id'); }
"
    ],
    'VariantOption' => [
        'fillable' => "['name']",
        'relations' => "
    public function values() { return \$this->hasMany(VariantOptionValue::class, 'option_id'); }
"
    ],
    'VariantOptionValue' => [
        'fillable' => "['option_id', 'value']",
        'relations' => "
    public function option() { return \$this->belongsTo(VariantOption::class, 'option_id'); }
    public function variants() { return \$this->belongsToMany(ProductVariant::class, 'product_variant_values', 'option_value_id', 'variant_id'); }
"
    ],
    'ProductVariantValue' => [
        'fillable' => "['variant_id', 'option_value_id']",
        'relations' => ""
    ],
    'ProductGallery' => [
        'fillable' => "['product_id', 'image_url', 'alt_text', 'sort_order']",
        'relations' => "
    public function product() { return \$this->belongsTo(Product::class); }
"
    ],
    'VariantGallery' => [
        'fillable' => "['variant_id', 'image_url', 'alt_text', 'sort_order']",
        'relations' => "
    public function variant() { return \$this->belongsTo(ProductVariant::class, 'variant_id'); }
"
    ],
    'Customer' => [
        'fillable' => "['name', 'email', 'phone', 'password_hash']",
        'relations' => "
    public function addresses() { return \$this->hasMany(Address::class); }
    public function cart() { return \$this->hasOne(ShoppingCart::class); }
    public function orders() { return \$this->hasMany(Order::class); }
"
    ],
    'Address' => [
        'fillable' => "['customer_id', 'street', 'city', 'state', 'postal_code', 'country', 'is_default']",
        'casts' => "['is_default' => 'boolean']",
        'relations' => "
    public function customer() { return \$this->belongsTo(Customer::class); }
"
    ],
    'ShoppingCart' => [
        'fillable' => "['customer_id']",
        'relations' => "
    public function customer() { return \$this->belongsTo(Customer::class); }
    public function items() { return \$this->hasMany(CartItem::class, 'cart_id'); }
"
    ],
    'CartItem' => [
        'fillable' => "['cart_id', 'variant_id', 'quantity']",
        'relations' => "
    public function cart() { return \$this->belongsTo(ShoppingCart::class, 'cart_id'); }
    public function variant() { return \$this->belongsTo(ProductVariant::class, 'variant_id'); }
"
    ],
    'Order' => [
        'fillable' => "['customer_id', 'shipping_address_id', 'status', 'total_amount', 'discount_amount']",
        'relations' => "
    public function customer() { return \$this->belongsTo(Customer::class); }
    public function shippingAddress() { return \$this->belongsTo(Address::class, 'shipping_address_id'); }
    public function items() { return \$this->hasMany(OrderItem::class); }
    public function payments() { return \$this->hasMany(Payment::class); }
    public function shipments() { return \$this->hasMany(Shipment::class); }
    public function promotions() { return \$this->belongsToMany(Promotion::class, 'order_promotions'); }
"
    ],
    'OrderItem' => [
        'fillable' => "['order_id', 'variant_id', 'quantity', 'unit_price']",
        'relations' => "
    public function order() { return \$this->belongsTo(Order::class); }
    public function variant() { return \$this->belongsTo(ProductVariant::class, 'variant_id'); }
"
    ],
    'Payment' => [
        'fillable' => "['order_id', 'method', 'status', 'amount', 'paid_at']",
        'casts' => "['paid_at' => 'datetime']",
        'relations' => "
    public function order() { return \$this->belongsTo(Order::class); }
"
    ],
    'Shipment' => [
        'fillable' => "['order_id', 'carrier', 'tracking_number', 'status', 'shipped_at', 'delivered_at']",
        'casts' => "['shipped_at' => 'datetime', 'delivered_at' => 'datetime']",
        'relations' => "
    public function order() { return \$this->belongsTo(Order::class); }
"
    ],
    'Promotion' => [
        'fillable' => "['code', 'discount_type', 'discount_value', 'valid_from', 'valid_until']",
        'casts' => "['valid_from' => 'datetime', 'valid_until' => 'datetime']",
        'relations' => "
    public function orders() { return \$this->belongsToMany(Order::class, 'order_promotions'); }
"
    ],
    'OrderPromotion' => [
        'fillable' => "['order_id', 'promotion_id']",
        'relations' => ""
    ],
];

foreach ($models as $name => $rules) {
    $filePath = $dir . '/' . $name . '.php';
    if (!file_exists($filePath)) continue;
    
    $content = file_get_contents($filePath);
    
    // Check if we already replaced it
    if (strpos($content, 'protected $fillable') !== false) {
        continue;
    }
    
    $injection = "\n    protected \$fillable = " . $rules['fillable'] . ";\n";
    if (isset($rules['casts'])) {
        $injection .= "\n    protected \$casts = " . $rules['casts'] . ";\n";
    }
    $injection .= $rules['relations'];
    
    // Inject right before the closing brace '}' that ends the class
    $lastBracePos = strrpos($content, '}');
    if ($lastBracePos !== false) {
        // Strip out the last brace and any trailing whitespace
        $content = substr($content, 0, $lastBracePos);
        // Append our logic and close the class
        $content .= $injection . "}\n";
        file_put_contents($filePath, $content);
        echo "Updated Model: $name\n";
    }
}
