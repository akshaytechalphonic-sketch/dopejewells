<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Ensure we have an admin user (User ID 1)
        $adminId = 1;
        
        // 2. Create a default vendor for the admin if it doesn't exist
        // This maintains the vendor_id foreign key constraint in products and sub_orders
        $adminVendorId = DB::table('vendors')->where('email', 'admin@example.com')->value('id');
        
        if (!$adminVendorId) {
            $adminUser = DB::table('users')->find($adminId);
            if ($adminUser) {
                $adminVendorId = DB::table('vendors')->insertGetId([
                    'name' => 'Admin Store',
                    'email' => $adminUser->email,
                    'password' => $adminUser->password, // Reuse admin password
                    'status' => 'approved',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                // Fallback if user 1 doesn't exist
                $adminVendorId = DB::table('vendors')->insertGetId([
                    'name' => 'Main Admin',
                    'email' => 'admin@admin.com',
                    'password' => bcrypt('admin123'),
                    'status' => 'approved',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
        
        // 3. Reassign everything to this Admin Vendor
        DB::table('products')->update(['vendor_id' => $adminVendorId]);
        DB::table('sub_orders')->update(['vendor_id' => $adminVendorId]);
        
        // 4. Optionally, we could add user_id directly to products if we want to bypass vendors table later
        // But for minimal rewrite, we'll keep the vendor_id pointing to the Admin Vendor.
    }

    public function down(): void
    {
        // No easy way to reverse
    }
};
