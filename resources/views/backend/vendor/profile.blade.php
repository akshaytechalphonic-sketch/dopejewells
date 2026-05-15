<x-layouts.backend title="Shop Settings">
<div class="container-fluid py-4">
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Shop Settings</h2>
        <p class="text-muted">Manage your shop brand and details</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('seller.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row g-4">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-4">Store Information</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Store Name</label>
                            <input type="text" name="shop_name" class="form-control" value="{{ old('shop_name', $vendor->shop_name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Contact Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $vendor->email) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $vendor->phone) }}">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Shop Description</label>
                            <textarea name="shop_description" class="form-control" rows="4">{{ old('shop_description', $vendor->shop_description) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold mb-4">Business Address</h5>
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Street Address</label>
                            <input type="text" name="address" class="form-control" value="{{ old('address', $vendor->address) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control" value="{{ old('city', $vendor->city) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">State / Province</label>
                            <input type="text" name="state" class="form-control" value="{{ old('state', $vendor->state) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Zip / Postal Code</label>
                            <input type="text" name="zip" class="form-control" value="{{ old('zip', $vendor->zip) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Country</label>
                            <input type="text" name="country" class="form-control" value="{{ old('country', $vendor->country) }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-4">Store Brand</h5>
                    <div class="mb-4 text-center">
                        <label class="form-label d-block text-start">Store Logo</label>
                        <div class="mb-3 border rounded-4 d-inline-flex align-items-center justify-content-center bg-light" style="width: 150px; height: 150px; overflow: hidden;">
                            @if($vendor->shop_logo)
                                <img src="{{ asset('storage/'.$vendor->shop_logo) }}" class="w-100 h-100 object-fit-cover" id="logo-preview">
                            @else
                                <i class="bi bi-shop fs-1 text-muted" id="logo-preview-icon"></i>
                            @endif
                        </div>
                        <input type="file" name="shop_logo" class="form-control" accept="image/*" onchange="previewImage(this, 'logo-preview')">
                        <small class="text-muted d-block mt-2">Recommended: 200x200px (PNG/JPG)</small>
                    </div>

                    <div>
                        <label class="form-label">Store Banner</label>
                        <div class="mb-3 border rounded-4 bg-light overflow-hidden" style="height: 120px;">
                            @if($vendor->shop_banner)
                                <img src="{{ asset('storage/'.$vendor->shop_banner) }}" class="w-100 h-100 object-fit-cover" id="banner-preview">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center">
                                    <i class="bi bi-image text-muted fs-3" id="banner-preview-icon"></i>
                                </div>
                            @endif
                        </div>
                        <input type="file" name="shop_banner" class="form-control" accept="image/*" onchange="previewImage(this, 'banner-preview')">
                        <small class="text-muted d-block mt-2">Recommended: 1200x400px</small>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold">
                        <i class="bi bi-check2-circle me-2"></i> Save Changes
                    </button>
                    <a href="{{ route('seller.dashboard') }}" class="btn btn-link w-100 mt-2 text-muted text-decoration-none">Cancel</a>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function previewImage(input, previewId) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById(previewId).src = e.target.result;
            // Hide icon if exists
            var iconId = previewId + '-icon';
            if(document.getElementById(iconId)) document.getElementById(iconId).style.display = 'none';
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
</x-layouts.backend>
