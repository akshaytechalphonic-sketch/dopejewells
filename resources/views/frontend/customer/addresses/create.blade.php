@extends('frontend.layouts.app')

@section('title', 'Add New Address - E-Shop')

@section('content')
<div class="bg-light py-4 border-bottom mb-5">
    <div class="container">
        <h1 class="display-6 fw-bold mb-1">Add New Address</h1>
        <p class="text-muted mb-0">Add a recurring shipping or billing address.</p>
    </div>
</div>

<div class="container mb-5 pb-5">
    <div class="row g-4">
        <!-- Sidebar Navigation -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="list-group list-group-flush py-2">
                    <a href="{{ route('customer.dashboard') }}" class="list-group-item list-group-item-action border-0 px-4 py-3 text-muted">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                    <a href="{{ route('customer.addresses.index') }}" class="list-group-item list-group-item-action border-0 px-4 py-3 active">
                        <i class="bi bi-geo-alt me-2"></i> Addresses
                    </a>
                    <div class="dropdown-divider mx-4"></div>
                    <a href="{{ route('customer.addresses.index') }}" class="list-group-item list-group-item-action border-0 px-4 py-3 text-muted">
                        <i class="bi bi-arrow-left me-2"></i> Back to Addresses
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-lg-5">
                <form action="{{ route('customer.addresses.store') }}" method="POST">
                    @csrf
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="full_name" class="form-label fw-bold small text-uppercase letter-spacing-1">Contact Name</label>
                            <input type="text" name="full_name" id="full_name" class="form-control rounded-3 @error('full_name') is-invalid @enderror" value="{{ old('full_name') }}" placeholder="Receiver's name" required>
                            @error('full_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-bold small text-uppercase letter-spacing-1">Phone Number</label>
                            <input type="text" name="phone" id="phone" class="form-control rounded-3 @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="Receiver's phone" required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label for="street" class="form-label fw-bold small text-uppercase letter-spacing-1">Street Address</label>
                            <input type="text" name="street" id="street" class="form-control rounded-3 @error('street') is-invalid @enderror" value="{{ old('street') }}" placeholder="Street and house number" required>
                            @error('street')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="country_id" class="form-label fw-bold small text-uppercase letter-spacing-1">Country</label>
                            <select name="country_id" id="country_id" class="form-select rounded-3 @error('country_id') is-invalid @enderror" required>
                                <option value="">Select Country</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}" {{ old('country_id') == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                                @endforeach
                            </select>
                            @error('country_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="state_id" class="form-label fw-bold small text-uppercase letter-spacing-1">State / Province</label>
                            <select name="state_id" id="state_id" class="form-select rounded-3 @error('state_id') is-invalid @enderror" required disabled>
                                <option value="">Select Country First</option>
                            </select>
                            @error('state_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="city" class="form-label fw-bold small text-uppercase letter-spacing-1">City</label>
                            <input type="text" name="city" id="city" class="form-control rounded-3 @error('city') is-invalid @enderror" value="{{ old('city') }}" required>
                            @error('city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="postal_code" class="form-label fw-bold small text-uppercase letter-spacing-1">Postal Code / ZIP</label>
                            <input type="text" name="postal_code" id="postal_code" class="form-control rounded-3 @error('postal_code') is-invalid @enderror" value="{{ old('postal_code') }}" required>
                            @error('postal_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 mt-4">
                            <div class="form-check form-switch p-3 bg-light rounded-3">
                                <input class="form-check-input ms-0 me-3" type="checkbox" role="switch" name="is_default" id="is_default" value="1">
                                <label class="form-check-label fw-medium" for="is_default">Set as default address</label>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3">
                        <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-sm">Save Address</button>
                        <a href="{{ route('customer.addresses.index') }}" class="btn btn-link text-muted ms-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const countrySelect = document.getElementById('country_id');
    const stateSelect = document.getElementById('state_id');

    countrySelect.addEventListener('change', function() {
        const countryId = this.value;
        stateSelect.innerHTML = '<option value="">Loading...</option>';
        stateSelect.disabled = true;

        if (countryId) {
            fetch(`/api/location/states/${countryId}`)
                .then(response => response.json())
                .then(data => {
                    stateSelect.innerHTML = '<option value="">Select State</option>';
                    data.forEach(state => {
                        const option = document.createElement('option');
                        option.value = state.id;
                        option.textContent = state.name;
                        stateSelect.appendChild(option);
                    });
                    stateSelect.disabled = false;
                })
                .catch(error => {
                    console.error('Error fetching states:', error);
                    stateSelect.innerHTML = '<option value="">Error loading states</option>';
                });
        } else {
            stateSelect.innerHTML = '<option value="">Select Country First</option>';
        }
    });

    // Handle old input for state_id if validation failed
    const oldCountryId = "{{ old('country_id') }}";
    const oldStateId = "{{ old('state_id') }}";
    if (oldCountryId) {
        countrySelect.dispatchEvent(new Event('change'));
        // We'll need a small delay for the fetch to complete
        setTimeout(() => {
            if (oldStateId) {
                stateSelect.value = oldStateId;
            }
        }, 1500); 
    }
});
</script>
@endpush
@endsection
