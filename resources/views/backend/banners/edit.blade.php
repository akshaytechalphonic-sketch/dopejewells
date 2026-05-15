<x-layouts.backend title="Edit Banner">
    <div class="mb-4">
        <a href="{{ route('admin.banners.index') }}" class="btn btn-link text-decoration-none p-0 mb-2 text-muted">
            <i class="bi bi-arrow-left me-1"></i>Back to Banners
        </a>
        <h4 class="fw-bold mb-0">Edit Banner: {{ $banner->title ?? '#' . $banner->id }}</h4>
    </div>

    <form action="{{ route('admin.banners.update', $banner) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-4">Banner Content</h5>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Banner Title</label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $banner->title) }}" placeholder="Main headline">
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Subtitle / Description</label>
                            <input type="text" name="subtitle" class="form-control @error('subtitle') is-invalid @enderror" value="{{ old('subtitle', $banner->subtitle) }}" placeholder="Small text below headline">
                            @error('subtitle') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">CTA Button Text</label>
                                <input type="text" name="cta_text" class="form-control @error('cta_text') is-invalid @enderror" value="{{ old('cta_text', $banner->cta_text) }}" placeholder="e.g. Shop Now">
                                @error('cta_text') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">CTA Button Link</label>
                                <input type="text" name="cta_link" class="form-control @error('cta_link') is-invalid @enderror" value="{{ old('cta_link', $banner->cta_link) }}" placeholder="e.g. /products/shoes">
                                @error('cta_link') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-4">Media Assets</h5>
                        <div class="row g-4">
                            <div class="col-md-6">
                                @php
                                    $imageMedia = \App\Models\Media::where('path', $banner->image_path)->first();
                                @endphp
                                <x-backend.media-picker name="image_id" label="Banner Image" :value="$imageMedia?->id" />
                            </div>
                            <div class="col-md-6">
                                @php
                                    $videoMedia = \App\Models\Media::where('path', $banner->video_path)->first();
                                @endphp
                                <x-backend.media-picker name="video_id" label="Banner Video (Optional)" :value="$videoMedia?->id" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-4">Settings</h5>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Position</label>
                            <select name="position" class="form-select @error('position') is-invalid @enderror">
                                <option value="top" {{ old('position', $banner->position) == 'top' ? 'selected' : '' }}>Top Banner</option>
                                <option value="middle" {{ old('position', $banner->position) == 'middle' ? 'selected' : '' }}>Middle Section</option>
                                <option value="sidebar" {{ old('position', $banner->position) == 'sidebar' ? 'selected' : '' }}>Sidebar</option>
                                <option value="footer" {{ old('position', $banner->position) == 'footer' ? 'selected' : '' }}>Footer</option>
                            </select>
                            @error('position') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Target Device</label>
                            <select name="device" class="form-select @error('device') is-invalid @enderror">
                                <option value="all" {{ old('device', $banner->device) == 'all' ? 'selected' : '' }}>All Devices</option>
                                <option value="desktop" {{ old('device', $banner->device) == 'desktop' ? 'selected' : '' }}>Desktop Only</option>
                                <option value="mobile" {{ old('device', $banner->device) == 'mobile' ? 'selected' : '' }}>Mobile Only</option>
                            </select>
                            @error('device') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Page Type</label>
                            
                             <select name="page_id" class="form-select @error('page_id') is-invalid @enderror">
                                
                                @foreach ($pages as $item)
                                <option value="{{$item->id ?? ''}}" {{ old('page_id', $banner->page_id) == $item->id ? 'selected' : '' }}>{{$item->title ?? ''}}</option>
                                @endforeach

                            </select>
                            @error('page_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $banner->sort_order) }}">
                        </div>

                        <div class="form-check form-switch mb-4">
                            <input type="hidden" name="status" value="0">
                            <input class="form-check-input" type="checkbox" name="status" id="statusSwitch" value="1" {{ old('status', $banner->status) == '1' ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="statusSwitch">Active Status</label>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Update Banner</button>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-3">Scheduling</h5>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Start Date</label>
                            <input type="datetime-local" name="start_date" class="form-control" value="{{ old('start_date', $banner->start_date ? $banner->start_date->format('Y-m-d\TH:i') : '') }}">
                        </div>
                        <div class="mb-0">
                            <label class="form-label small fw-semibold">End Date</label>
                            <input type="datetime-local" name="end_date" class="form-control" value="{{ old('end_date', $banner->end_date ? $banner->end_date->format('Y-m-d\TH:i') : '') }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</x-layouts.backend>
