<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class DeveloperController extends Controller
{
    public function index()
    {
        return view('backend.developer.index');
    }

    public function clearCache()
    {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');

        return back()->with('success', 'Application cache cleared successfully!');
    }

    public function storageLink()
    {
        try {
            Artisan::call('storage:link');
            return back()->with('success', 'Storage link created successfully!');
        }
        catch (\Exception $e) {
            return back()->with('error', 'Error creating storage link: ' . $e->getMessage());
        }
    }

    public function truncateTables(Request $request)
    {
        $tables = [
            'categories',
            'category_tag',
            'category_attributes',
            'category_attribute_values',
            'attributes',
            'attribute_values',
            'tags',
            'brands',
            'product_attribute_values',
            'product_variants',
            'product_galleries',
            'product_tag',
            'products',
            'product_categories',
            'promotions',
            'promotion_categories',
            'promotion_products',
            'promotion_products',

        ];

        // Delete uploaded images from public disk
        if (Storage::disk('public')->exists('uploads')) {
            Storage::disk('public')->deleteDirectory('uploads');
        }

        Schema::disableForeignKeyConstraints();
        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                DB::table($table)->truncate();
            }
        }
        Schema::enableForeignKeyConstraints();

        return back()->with('success', 'Selected tables truncated and uploaded images deleted successfully!');
    }
}
