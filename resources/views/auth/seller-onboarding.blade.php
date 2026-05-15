<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Seller Onboarding | {{ config('app.name') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="{{ asset('css/onboarding.css') }}" rel="stylesheet">
    
    <style>
        :root { --primary-color: #4f46e5; }
        .bg-primary-custom { background-color: var(--primary-color) !important; }
        .text-primary-custom { color: var(--primary-color) !important; }
        .btn-primary-custom { background-color: var(--primary-color); border-color: var(--primary-color); color: white; }
        .btn-primary-custom:hover { background-color: #4338ca; border-color: #4338ca; color: white; }
    </style>
</head>
<body class="onboarding-page">

    <div class="theme-toggle">
        <button id="themeToggle" class="btn btn-outline-secondary rounded-circle">
            <i class="bi bi-moon-stars"></i>
        </button>
    </div>

    <div class="onboarding-container">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Complete Your Profile</h2>
            <p class="text-muted">Just a few more steps to start selling on {{ config('app.name') }}</p>
        </div>

        <div class="wizard-card">
            <div class="progress-container">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="step-label text-primary-custom fw-bold">Step 2 of 6</span>
                    <span class="text-muted small" id="autosaveStatus">All changes saved</span>
                </div>
                <div class="progress-bar-custom">
                    <div class="progress-fill" style="width: 20%;"></div>
                </div>
            </div>

            <form id="onboardingForm" action="{{ route('seller.onboarding.update') }}" method="POST">
                @csrf
                <input type="hidden" id="currentStep" value="{{ $step }}">
                <input type="hidden" id="uploadUrl" value="{{ route('seller.onboarding.upload') }}">

                <!-- Step 2: Business Information -->
                <div class="step-content @if($step == 2) active @endif" data-step="2">
                    <h4 class="mb-4">Business Information</h4>
                    <div class="form-group">
                        <label class="form-label">Business Type</label>
                        <select name="business_type" class="form-select form-control-custom" required>
                            <option value="">Select Business Type</option>
                            <option value="Individual" @if($vendor->business_type == 'Individual') selected @endif>Individual / Proprietorship</option>
                            <option value="Company" @if($vendor->business_type == 'Company') selected @endif>Registered Company / LLC</option>
                        </select>
                    </div>
                    <div class="form-group" id="gstGroup">
                        <label class="form-label">GST Number (Optional for Individuals)</label>
                        <input type="text" name="gst_number" class="form-control form-control-custom" placeholder="22AAAAA0000A1Z5" value="{{ $vendor->gst_number }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">PAN Number</label>
                        <input type="text" name="pan_number" class="form-control form-control-custom" placeholder="ABCDE1234F" value="{{ $vendor->pan_number }}" required>
                    </div>
                    <div class="btn-nav-container">
                        <div></div>
                        <button type="button" class="btn-custom btn-primary-custom btn-next">Save & Continue <i class="bi bi-arrow-right ms-2"></i></button>
                    </div>
                </div>

                <!-- Step 3: KYC & Document Upload -->
                <div class="step-content @if($step == 3) active @endif" data-step="3">
                    <h4 class="mb-4">KYC & Document Upload</h4>
                    <p class="text-muted small mb-4">Upload clear scans of your legal documents. Supported: PDF, JPG, PNG (Max 5MB)</p>
                    
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">PAN Card</label>
                            <div class="upload-area" onclick="document.getElementById('pan_upload').click()">
                                <i class="bi bi-file-earmark-medical fs-2"></i>
                                <p class="mt-2 small">Click to upload PAN Card</p>
                                <input type="file" id="pan_upload" class="file-input d-none" data-type="pan_card" accept=".pdf,.jpg,.jpeg,.png">
                            </div>
                            <div class="preview-container mt-2" data-type="pan_card">
                                @if($vendor->documents->where('document_type', 'pan_card')->first())
                                    <img src="{{ asset('storage/'.$vendor->documents->where('document_type', 'pan_card')->first()->file_path) }}" class="w-full h-32 object-cover rounded">
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">ID Proof (Aadhar/Voter ID)</label>
                            <div class="upload-area" onclick="document.getElementById('id_upload').click()">
                                <i class="bi bi-person-badge fs-2"></i>
                                <p class="mt-2 small">Click to upload ID Proof</p>
                                <input type="file" id="id_upload" class="file-input d-none" data-type="id_proof" accept=".pdf,.jpg,.jpeg,.png">
                            </div>
                            <div class="preview-container mt-2" data-type="id_proof">
                                @if($vendor->documents->where('document_type', 'id_proof')->first())
                                    <img src="{{ asset('storage/'.$vendor->documents->where('document_type', 'id_proof')->first()->file_path) }}" class="w-full h-32 object-cover rounded">
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="btn-nav-container mt-4">
                        <button type="button" class="btn-custom btn-secondary-custom btn-prev"><i class="bi bi-arrow-left me-2"></i> Previous</button>
                        <button type="button" class="btn-custom btn-primary-custom btn-next">Continue <i class="bi bi-arrow-right ms-2"></i></button>
                    </div>
                </div>

                <!-- Step 4: Bank Details -->
                <div class="step-content @if($step == 4) active @endif" data-step="4">
                    <h4 class="mb-4">Bank Account Details</h4>
                    <div class="form-group">
                        <label class="form-label">Account Holder Name</label>
                        <input type="text" name="account_holder_name" class="form-control form-control-custom" value="{{ optional($vendor->bankAccount)->account_holder_name }}" required>
                    </div>
                    <div class="row">
                        <div class="col-md-7">
                            <div class="form-group">
                                <label class="form-label">Account Number</label>
                                <input type="text" name="account_number" class="form-control form-control-custom" value="{{ optional($vendor->bankAccount)->account_number }}" required>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="form-group">
                                <label class="form-label">IFSC Code</label>
                                <input type="text" name="ifsc_code" class="form-control form-control-custom" value="{{ optional($vendor->bankAccount)->ifsc_code }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">UPI ID (Optional)</label>
                        <input type="text" name="upi_id" class="form-control form-control-custom" value="{{ optional($vendor->bankAccount)->upi_id }}" placeholder="yourname@bank">
                    </div>
                    <div class="btn-nav-container">
                        <button type="button" class="btn-custom btn-secondary-custom btn-prev"><i class="bi bi-arrow-left me-2"></i> Previous</button>
                        <button type="button" class="btn-custom btn-primary-custom btn-next">Save & Continue <i class="bi bi-arrow-right ms-2"></i></button>
                    </div>
                </div>

                <!-- Step 5: Store Setup -->
                <div class="step-content @if($step == 5) active @endif" data-step="5">
                    <h4 class="mb-4">Store Presentation</h4>
                    <div class="form-group">
                        <label class="form-label">Store Name</label>
                        <input type="text" name="store_name" class="form-control form-control-custom" value="{{ optional($vendor->store)->name }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Store Description</label>
                        <textarea name="store_description" class="form-control form-control-custom" rows="3" required>{{ optional($vendor->store)->description }}</textarea>
                    </div>
                    <h6 class="mt-4 mb-3 border-bottom pb-2">Pickup Address</h6>
                    <div class="form-group">
                        <label class="form-label">Address line</label>
                        <input type="text" name="pickup_address" class="form-control form-control-custom" value="{{ optional($vendor->store)->pickup_address }}" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">City</label>
                                <input type="text" name="city" class="form-control form-control-custom" value="{{ optional($vendor->store)->city }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">State</label>
                                <input type="text" name="state" class="form-control form-control-custom" value="{{ optional($vendor->store)->state }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Zip Code</label>
                                <input type="text" name="zip" class="form-control form-control-custom" value="{{ optional($vendor->store)->zip }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Country</label>
                                <input type="text" name="country" class="form-control form-control-custom" value="{{ optional($vendor->store)->country ?? 'India' }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="btn-nav-container">
                        <button type="button" class="btn-custom btn-secondary-custom btn-prev"><i class="bi bi-arrow-left me-2"></i> Previous</button>
                        <button type="button" class="btn-custom btn-primary-custom btn-next">Review Application <i class="bi bi-arrow-right ms-2"></i></button>
                    </div>
                </div>

                <!-- Step 6: Review & Submit -->
                <div class="step-content @if($step == 6) active @endif" data-step="6">
                    <h4 class="mb-4">Review & Submit</h4>
                    @if($vendor->status === 'rejected')
                        <div class="alert alert-danger mb-4">
                            <h6 class="fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i> Application Rejected</h6>
                            <p class="mb-0 small"><strong>Reason:</strong> {{ $vendor->rejection_reason }}</p>
                            <p class="mb-0 mt-2 small text-muted">Please update your information and resubmit for approval.</p>
                        </div>
                    @endif
                    <div class="alert alert-info py-2">
                        <i class="bi bi-info-circle me-2"></i> Please review your information carefully. After submission, your application will be verified by our team.
                    </div>
                    
                    <div class="card mb-3 border-0 bg-light">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0 fw-bold">Business Info</h6>
                                <button type="button" class="btn btn-sm text-primary-custom btn-link p-0 btn-jump" data-target="2">Edit</button>
                            </div>
                            <p class="small mb-1"><span class="text-muted">Type:</span> {{ $vendor->business_type }}</p>
                            <p class="small mb-1"><span class="text-muted">PAN:</span> {{ $vendor->pan_number }}</p>
                        </div>
                    </div>

                    <div class="card mb-3 border-0 bg-light">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0 fw-bold">Store Details</h6>
                                <button type="button" class="btn btn-sm text-primary-custom btn-link p-0 btn-jump" data-target="5">Edit</button>
                            </div>
                            <p class="small mb-1"><span class="text-muted">Name:</span> {{ optional($vendor->store)->name }}</p>
                            <p class="small mb-1"><span class="text-muted">Address:</span> {{ optional($vendor->store)->pickup_address }}</p>
                        </div>
                    </div>

                    <div class="btn-nav-container">
                        <button type="button" class="btn-custom btn-secondary-custom btn-prev"><i class="bi bi-arrow-left me-2"></i> Previous</button>
                        <button type="button" class="btn-custom btn-primary-custom btn-next">Submit Application <i class="bi bi-check2-circle ms-2"></i></button>
                    </div>
                </div>

                <!-- Step 7: Waiting for Approval -->
                <div class="step-content @if($step == 7) active @endif text-center py-5" data-step="7">
                    <div class="mb-4">
                        <div class="display-1 text-primary-custom mb-4">
                            <i class="bi bi-clock-history animate-pulse"></i>
                        </div>
                        <h3 class="fw-bold">Application Under Review</h3>
                        <p class="text-muted mx-auto" style="max-width: 500px">
                            Thank you for submitting your application! Our admin team is currently reviewing your documents and store information. We'll notify you once it's approved.
                        </p>
                    </div>
                    <div class="mt-4">
                        <p class="small text-muted mb-4">You'll receive an email confirmation at <strong>{{ $vendor->email }}</strong></p>
                        <a href="{{ route('home') }}" class="btn-custom btn-secondary-custom d-inline-block">Return to Homepage</a>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/onboarding.js') }}"></script>
    <script>
        // Theme toggle logic
        const themeBtn = document.getElementById('themeToggle');
        themeBtn.addEventListener('click', () => {
            const html = document.documentElement;
            const isLight = html.getAttribute('data-bs-theme') === 'light';
            const newTheme = isLight ? 'dark' : 'light';
            html.setAttribute('data-bs-theme', newTheme);
            document.body.setAttribute('data-theme', newTheme);
            themeBtn.innerHTML = newTheme === 'light' ? '<i class="bi bi-moon-stars"></i>' : '<i class="bi bi-sun"></i>';
        });

        // Jump to step logic for edit buttons in Review step
        document.querySelectorAll('.btn-jump').forEach(btn => {
            btn.addEventListener('click', () => {
                const target = parseInt(btn.dataset.target);
                // Implementation in onboarding.js
                // we'll trigger the updateStep from here if needed
            });
        });
    </script>
</body>
</html>
