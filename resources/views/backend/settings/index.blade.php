<x-layouts.backend title="System Settings">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Configuration Management</h5>
                </div>
                <div class="card-body p-0">
                    <div class="d-flex align-items-start">
                        <div class="nav flex-column nav-pills me-3 p-3 border-end" id="v-pills-tab" role="tablist"
                            aria-orientation="vertical" style="min-width: 250px;">
                            <button class="nav-link active text-start mb-2" id="general-tab" data-bs-toggle="pill"
                                data-bs-target="#general" type="button" role="tab"><i
                                    class="bi bi-gear me-2"></i>General Settings</button>
                            <button class="nav-link text-start mb-2" id="payment-tab" data-bs-toggle="pill"
                                data-bs-target="#payment" type="button" role="tab"><i
                                    class="bi bi-credit-card me-2"></i>Payment Gateways</button>
                            <button class="nav-link text-start mb-2" id="social-tab" data-bs-toggle="pill"
                                data-bs-target="#social" type="button" role="tab"><i
                                    class="bi bi-person-badge me-2"></i>Social Login</button>
                            <button class="nav-link text-start mb-2" id="email-tab" data-bs-toggle="pill"
                                data-bs-target="#email" type="button" role="tab"><i
                                    class="bi bi-envelope me-2"></i>Email (SMTP)</button>
                            {{-- <button class="nav-link text-start mb-2" id="shipping-tab" data-bs-toggle="pill"
                                data-bs-target="#shipping" type="button" role="tab"><i
                                    class="bi bi-truck me-2"></i>Shipping Config</button> --}}
                            {{-- <button class="nav-link text-start mb-2" id="tax-tab" data-bs-toggle="pill"
                                data-bs-target="#tax" type="button" role="tab"><i
                                    class="bi bi-percent me-2"></i>Tax &
                                Currency</button> --}}
                            {{-- <button class="nav-link text-start mb-2" id="commission-tab" data-bs-toggle="pill"
                                data-bs-target="#commission" type="button" role="tab"><i
                                    class="bi bi-cash-coin me-2"></i>Commission Config</button> --}}
                            <button class="nav-link text-start mb-2" id="system-tab" data-bs-toggle="pill"
                                data-bs-target="#system" type="button" role="tab"><i
                                    class="bi bi-cpu me-2"></i>System
                                Config</button>
                            {{-- <button class="nav-link text-start" id="seo-tab" data-bs-toggle="pill"
                                data-bs-target="#seo" type="button" role="tab"><i class="bi bi-search me-2"></i>SEO
                                & Analytics</button> --}}
                        </div>
                        <div class="tab-content flex-grow-1 p-4" id="v-pills-tabContent">
                            <!-- General Settings -->
                            <div class="tab-pane fade show active" id="general" role="tabpanel">
                                <form action="{{ route('admin.settings.update') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="group" value="general">
                                    <h5 class="mb-4">General Settings</h5>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Site Title</label>
                                            <input type="text" name="site_title" class="form-control"
                                                value="{{ get_setting('site_title') }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Support Email</label>
                                            <input type="email" name="support_email" class="form-control"
                                                value="{{ get_setting('support_email') }}">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Site Description</label>
                                            <textarea name="site_description" class="form-control" rows="3">{{ get_setting('site_description') }}</textarea>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Phone Number</label>
                                            <input type="text" name="phone_number" class="form-control"
                                                value="{{ get_setting('phone_number') }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">WhatsApp Number</label>
                                            <input type="text" name="whatsapp_number" class="form-control"
                                                value="{{ get_setting('whatsapp_number') }}">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Store Address</label>
                                            <textarea name="store_address" class="form-control" rows="2">{{ get_setting('store_address') }}</textarea>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Light Mode Logo</label>
                                            <input type="file" name="logo_light" class="form-control">
                                            @if (get_setting('logo_light'))
                                                <img src="{{ get_setting('logo_light') }}" class="mt-2"
                                                    height="40">
                                            @endif
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Dark Mode Logo</label>
                                            <input type="file" name="logo_dark" class="form-control">
                                            @if (get_setting('logo_dark'))
                                                <img src="{{ get_setting('logo_dark') }}" class="mt-2 bg-dark p-2"
                                                    height="40">
                                            @endif
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary mt-4">Save General Settings</button>
                                </form>
                            </div>

                            <!-- Payment Gateways -->
                            <div class="tab-pane fade" id="payment" role="tabpanel">
                                <h5 class="mb-4">Payment Methods</h5>
                                <div class="accordion" id="paymentAccordion">
                                    @foreach ($paymentGateways as $gateway)
                                        <div class="accordion-item mb-3 border">
                                            <h2 class="accordion-header" id="heading-{{ $gateway->slug }}">
                                                <button class="accordion-button collapsed" type="button"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#collapse-{{ $gateway->slug }}">
                                                    <div class="d-flex align-items-center w-100">
                                                        <span class="fw-bold">{{ $gateway->name }}</span>
                                                        <span
                                                            class="badge {{ $gateway->is_enabled ? 'bg-success' : 'bg-secondary' }} ms-3">
                                                            {{ $gateway->is_enabled ? 'Enabled' : 'Disabled' }}
                                                        </span>
                                                        @if ($gateway->is_default)
                                                            <span class="badge bg-primary ms-2">Default</span>
                                                        @endif
                                                    </div>
                                                </button>
                                            </h2>
                                            <div id="collapse-{{ $gateway->slug }}"
                                                class="accordion-collapse collapse"
                                                data-bs-parent="#paymentAccordion">
                                                <div class="accordion-body">
                                                    <form
                                                        action="{{ route('admin.settings.payment.update', $gateway->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        <div class="row g-3">
                                                            <div class="col-md-6">
                                                                <div class="form-check form-switch mb-3">
                                                                    <input type="hidden" name="is_enabled"
                                                                        value="0">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        name="is_enabled" value="1"
                                                                        {{ $gateway->is_enabled ? 'checked' : '' }}>
                                                                    <label class="form-check-label">Enable
                                                                        Gateway</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6 text-end">
                                                                <div class="form-check d-inline-block">
                                                                    <input type="hidden" name="is_default"
                                                                        value="0">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        name="is_default" value="1"
                                                                        {{ $gateway->is_default ? 'checked' : '' }}>
                                                                    <label class="form-check-label">Set as
                                                                        Default</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label">Mode</label>
                                                                <select name="mode" class="form-select">
                                                                    <option value="sandbox"
                                                                        {{ $gateway->mode == 'sandbox' ? 'selected' : '' }}>
                                                                        Sandbox / Test</option>
                                                                    <option value="live"
                                                                        {{ $gateway->mode == 'live' ? 'selected' : '' }}>
                                                                        Live / Production</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label">Currency</label>
                                                                <input type="text" name="currency"
                                                                    class="form-control"
                                                                    value="{{ $gateway->currency }}">
                                                            </div>

                                                            @php $credentialFields = $gateway->credentials; @endphp
                                                            @foreach ($credentialFields as $key => $val)
                                                                <div class="col-md-12">
                                                                    <label
                                                                        class="form-label text-capitalize">{{ str_replace('_', ' ', $key) }}</label>
                                                                    <input type="password"
                                                                        name="credentials[{{ $key }}]"
                                                                        class="form-control"
                                                                        value="{{ $val }}"
                                                                        placeholder="Enter {{ str_replace('_', ' ', $key) }}">
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                        <button type="submit" class="btn btn-primary mt-3">Update
                                                            {{ $gateway->name }}</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Social Login -->
                            <div class="tab-pane fade" id="social" role="tabpanel">

                                
                                <h5 class="mb-4">Social Authentication</h5>
                                <div class="card border-0 shadow-sm mb-4">
                                    <div class="card-body">
                                        <form action="{{ route('admin.settings.update') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="group" value="social_links">
                                            <h6 class="mb-3 fw-bold">Social Media Profiles</h6>
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold small"><i class="bi bi-facebook me-2 text-primary"></i>Facebook URL</label>
                                                    <input type="url" name="facebook_url" class="form-control form-control-sm" value="{{ get_setting('facebook_url') }}" placeholder="https://facebook.com/yourpage">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold small"><i class="bi bi-instagram me-2 text-danger"></i>Instagram URL</label>
                                                    <input type="url" name="instagram_url" class="form-control form-control-sm" value="{{ get_setting('instagram_url') }}" placeholder="https://instagram.com/yourprofile">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold small"><i class="bi bi-twitter-x me-2"></i>Twitter/X URL</label>
                                                    <input type="url" name="twitter_url" class="form-control form-control-sm" value="{{ get_setting('twitter_url') }}" placeholder="https://twitter.com/yourhandle">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold small"><i class="bi bi-youtube me-2 text-danger"></i>YouTube URL</label>
                                                    <input type="url" name="youtube_url" class="form-control form-control-sm" value="{{ get_setting('youtube_url') }}" placeholder="https://youtube.com/@yourchannel">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold small"><i class="bi bi-pinterest me-2 text-danger"></i>Pinterest URL</label>
                                                    <input type="url" name="pinterest_url" class="form-control form-control-sm" value="{{ get_setting('pinterest_url') }}" placeholder="https://pinterest.com/yourprofile">
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-primary btn-sm mt-3">Save Social Links</button>
                                        </form>
                                    </div>
                                </div>
                                <div class="row g-4">
                                    @foreach ($socialLogins as $social)
                                        <div class="col-md-6">
                                         
                                            <div class="card border p-3">
                                                <form
                                                    action="{{ route('admin.settings.social.update', $social->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    <div
                                                        class="d-flex justify-content-between align-items-center mb-3">
                                                        <h6 class="mb-0 fw-bold">{{ $social->provider }}</h6>
                                                        <div class="form-check form-switch">
                                                            <input type="hidden" name="is_enabled" value="0">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="is_enabled" value="1"
                                                                {{ $social->is_enabled ? 'checked' : '' }}>
                                                        </div>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label class="small text-muted">Client ID</label>
                                                        <input type="text" name="client_id"
                                                            class="form-control form-control-sm"
                                                            value="{{ $social->client_id }}">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="small text-muted">Client Secret</label>
                                                        <input type="password" name="client_secret"
                                                            class="form-control form-control-sm"
                                                            value="{{ $social->client_secret }}">
                                                    </div>
                                                    <button type="submit" class="btn btn-outline-primary btn-sm">Save
                                                        Config</button>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Email Settings -->
                             <div class="tab-pane fade" id="email" role="tabpanel">
                                <form action="{{ route('admin.settings.update') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="group" value="email">
                                    <h5 class="mb-4">SMTP Configuration</h5>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Mail Host</label>
                                            <input type="text" name="mail_host" class="form-control"
                                                value="{{ get_setting('mail_host') }}">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Mail Port</label>
                                            <input type="text" name="mail_port" class="form-control"
                                                value="{{ get_setting('mail_port', 587) }}">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Encryption</label>
                                            <select name="mail_encryption" class="form-select">
                                                <option value="tls"
                                                    {{ get_setting('mail_encryption') == 'tls' ? 'selected' : '' }}>TLS
                                                </option>
                                                <option value="ssl"
                                                    {{ get_setting('mail_encryption') == 'ssl' ? 'selected' : '' }}>SSL
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Username</label>
                                            <input type="text" name="mail_username" class="form-control"
                                                value="{{ get_setting('mail_username') }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Password</label>
                                            <input type="password" name="mail_password" class="form-control"
                                                value="{{ get_setting('mail_password') }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">From Address</label>
                                            <input type="email" name="mail_from_address" class="form-control"
                                                value="{{ get_setting('mail_from_address') }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">From Name</label>
                                            <input type="text" name="mail_from_name" class="form-control"
                                                value="{{ get_setting('mail_from_name') }}">
                                        </div>
                                    </div>
                                    <div class="mt-4 d-flex">
                                        <button type="submit" class="btn btn-primary me-2">Save Mail Config</button>
                                        <button type="button" class="btn btn-outline-info">Send Test Email</button>
                                    </div>
                                </form>
                            </div> 
                            <!-- Commission Settings -->
                            <div class="tab-pane fade" id="commission" role="tabpanel">
                                <h5 class="mb-4">Commission Settings</h5>
                                <form action="{{ route('admin.settings.update') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="group" value="commission">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Commission Rate/Order In(%)</label>
                                            <input type="text" name="commission_rate" class="form-control"
                                                value="{{ get_setting('commission_rate') }}">
                                        </div>
                                    </div>
                                    <div class="mt-4 d-flex">
                                        <button type="submit" class="btn btn-primary me-2">Save Commission
                                            Config</button>
                                    </div>
                                </form>
                            </div>

                            <!-- Other tabs to be implemented similarly -->
                            <div class="tab-pane fade" id="system" role="tabpanel">
                                <h5 class="mb-4">System Operations</h5>
                                <div class="row g-4">
                                    <div class="col-md-4">
                                        <div class="card border p-3 h-100">
                                            <h6>Cache Management</h6>
                                            <p class="small text-muted">Clear all application cache, views, and routes.
                                            </p>
                                            <a href="{{ route('admin.settings.cache.clear') }}"
                                                class="btn btn-danger btn-sm mt-auto">Clear All Cache</a>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card border p-3 h-100 text-center">
                                            <h6>Maintenance Mode</h6>
                                            <p class="small text-muted">Take the application offline for updates.</p>
                                            <form action="{{ route('admin.settings.maintenance.toggle') }}" method="POST" id="maintenanceForm">
                                                @csrf
                                                <div class="form-check form-switch d-inline-block mx-auto">
                                                    <input class="form-check-input" type="checkbox" 
                                                        role="switch"
                                                        id="maintenanceSwitch"
                                                        onchange="document.getElementById('maintenanceForm').submit()"
                                                        {{ app()->isDownForMaintenance() ? 'checked' : '' }}
                                                        style="transform: scale(1.5); cursor: pointer;">
                                                </div>
                                                <div class="mt-2">
                                                    <span class="badge {{ app()->isDownForMaintenance() ? 'bg-danger' : 'bg-success' }}">
                                                        {{ app()->isDownForMaintenance() ? 'Maintenance Mode Active' : 'System Live' }}
                                                    </span>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.backend>
