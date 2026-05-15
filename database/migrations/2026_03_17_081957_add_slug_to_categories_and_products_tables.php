<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
        });
        Schema::table('products', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
        });
        
        // Populate existing slugs
        $categories = DB::table('categories')->get();
        foreach($categories as $cat) {
            DB::table('categories')->where('id', $cat->id)->update(['slug' => Str::slug($cat->name) . '-' . $cat->id]);
        }
        
        $products = DB::table('products')->get();
        foreach($products as $prod) {
            DB::table('products')->where('id', $prod->id)->update(['slug' => Str::slug($prod->name) . '-' . $prod->id]);
        }
        
        // Optional: Make it non-nullable after population
        // Schema::table('categories', function (Blueprint $table) {
        //     $table->string('slug')->nullable(false)->change();
        // });
        // Schema::table('products', function (Blueprint $table) {
        //     $table->string('slug')->nullable(false)->change();
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
