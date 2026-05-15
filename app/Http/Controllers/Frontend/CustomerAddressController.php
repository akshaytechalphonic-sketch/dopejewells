<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Country;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerAddressController extends Controller
{
    public function index()
    {
        $addresses = Auth::guard('buyer')->user()->addresses()->latest()->get();
        return view('frontend.customer.addresses.index', compact('addresses'));
    }

    public function create()
    {
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        return view('frontend.customer.addresses.create', compact('countries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'street' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state_id' => 'required|exists:states,id',
            'postal_code' => 'required|string|max:20',
            'country_id' => 'required|exists:countries,id',
            'is_default' => 'nullable|boolean',
        ]);

        $customerId = Auth::guard('buyer')->id();

        if ($request->is_default) {
            Address::where('customer_id', $customerId)->update(['is_default' => false]);
        }

        Auth::guard('buyer')->user()->addresses()->create($request->all());

        return redirect()->route('customer.addresses.index')->with('success', 'Address added successfully!');
    }

    public function edit(Address $address)
    {
        $this->authorizeOwnership($address);
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        $states = State::where('country_id', $address->country_id)->orderBy('name')->get();
        return view('frontend.customer.addresses.edit', compact('address', 'countries', 'states'));
    }

    public function update(Request $request, Address $address)
    {
        $this->authorizeOwnership($address);

        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'street' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state_id' => 'required|exists:states,id',
            'postal_code' => 'required|string|max:20',
            'country_id' => 'required|exists:countries,id',
            'is_default' => 'nullable|boolean',
        ]);

        if ($request->is_default) {
            Address::where('customer_id', Auth::guard('buyer')->id())
                ->update(['is_default' => false]);
        }

        $address->update($request->all());

        return redirect()->route('customer.addresses.index')->with('success', 'Address updated successfully!');
    }

    public function destroy(Address $address)
    {
        $this->authorizeOwnership($address);
        $address->delete();

        return redirect()->route('customer.addresses.index')->with('success', 'Address deleted successfully!');
    }

    public function setDefault(Address $address)
    {
        $this->authorizeOwnership($address);

        Address::where('customer_id', Auth::guard('buyer')->id())
            ->update(['is_default' => false]);

        $address->update(['is_default' => true]);

        return redirect()->route('customer.addresses.index')->with('success', 'Default address updated!');
    }

    protected function authorizeOwnership(Address $address)
    {
        if ($address->customer_id !== Auth::guard('buyer')->id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}
