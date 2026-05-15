<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vendor;
use App\Models\Customer;

class AdminReportController extends Controller
{
    public function vendors()
    {
        $vendors = Vendor::with(['store'])->get();
        return view('backend.admin.reports.vendors', compact('vendors'));
    }

    public function customers()
    {
        $customers = Customer::all();
        return view('backend.admin.reports.customers', compact('customers'));
    }
}
