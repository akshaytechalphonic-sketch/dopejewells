@props(['name', 'label' => 'Select Media', 'value' => null, 'preview' => true, 'multiple' => false])

<div class="media-picker-wrapper" id="mediaPicker_{{ $name }}">
    @if($label)
        <label class="form-label fw-semibold">{{ $label }}</label>
    @endif
    
    <div class="d-flex align-items-start gap-3">
        @if($preview)
            <div class="media-preview rounded border bg-light d-flex align-items-center justify-content-center overflow-hidden" 
                 style="width: 100px; height: 100px; cursor: pointer;"
                 onclick="openMediaPicker('{{ $name }}')">
                <div class="preview-container w-100 h-100 d-flex align-items-center justify-content-center">
                    @if($value)
                        @php
                            $media = \App\Models\Media::find($value);
                        @endphp
                        @if($media && Str::startsWith($media->mime_type, 'image/'))
                            <img src="{{ Storage::url($media->path) }}" class="img-fluid object-fit-cover w-100 h-100">
                        @elseif($media)
                            <i class="bi bi-file-earmark fs-2 text-muted"></i>
                        @else
                            <i class="bi bi-plus-lg fs-2 text-muted"></i>
                        @endif
                    @else
                        <i class="bi bi-plus-lg fs-2 text-muted"></i>
                    @endif
                </div>
            </div>
        @endif
        
        <div class="flex-grow-1">
            <div class="input-group">
                <input type="text" class="form-control bg-light" id="media_path_{{ $name }}" 
                       value="{{ $value ? (\App\Models\Media::find($value)?->filename ?? '') : '' }}" readonly>
                <input type="hidden" name="{{ $name }}" id="media_id_{{ $name }}" value="{{ $value }}">
                <button class="btn btn-outline-primary" type="button" onclick="openMediaPicker('{{ $name }}')">
                    <i class="bi bi-folder2-open me-1"></i>Browse
                </button>
            </div>
            @if($value)
                <button type="button" class="btn btn-link btn-sm text-danger p-0 mt-1" onclick="clearMediaSelection('{{ $name }}')">
                    <i class="bi bi-x-circle me-1"></i>Remove
                </button>
            @endif
        </div>
    </div>
</div>

@once
    @push('styles')
    <style>
        .media-picker-item.selected {
            border: 3px solid var(--bs-primary) !important;
            box-shadow: 0 0 0 .25rem rgba(13, 110, 253, .25);
        }
        .media-picker-item .item-check {
            display: none;
        }
        .media-picker-item.selected .item-check {
            display: block;
        }
    </style>
    @endpush

    <!-- Media Picker Modal -->
    <div class="modal fade" id="mediaPickerModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom py-3">
                    <h5 class="modal-title fw-bold"><i class="bi bi-images me-2"></i>Select Media</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 bg-light">
                    <div class="row g-3 mb-4">
                        <div class="col-md-8">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                                <input type="text" class="form-control border-start-0" id="mediaPickerSearch" placeholder="Search files...">
                            </div>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <button type="button" class="btn btn-primary w-100" onclick="document.getElementById('pickerUploadInput').click()">
                                <i class="bi bi-upload me-2"></i>Upload New
                            </button>
                            <input type="file" id="pickerUploadInput" multiple class="d-none" onchange="uploadFromPicker(this)">
                        </div>
                    </div>
                    
                    <div id="mediaPickerLoader" class="text-center py-5 d-none">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>

                    <div id="mediaPickerGrid" class="row g-3 min-vh-50">
                        <!-- Media items will be loaded here via AJAX -->
                    </div>
                </div>
                <div class="modal-footer border-top bg-white py-3">
                    <div class="me-auto text-muted small" id="mediaPickerSelectionInfo">No item selected</div>
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary px-4" id="mediaPickerConfirm" disabled>Select Item</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        let currentPickerName = null;
        let selectedMedia = null;
        let hiddenModalId = null;

        function openMediaPicker(name) {
            currentPickerName = name;
            selectedMedia = null;
            
            const modalEl = document.getElementById('mediaPickerModal');
            if (!modalEl) return;

            const pModal = bootstrap.Modal.getOrCreateInstance(modalEl);
            if (!pModal) return;

            // check if there is another modal open
            const openedModalEl = document.querySelector('.modal.show');
            if (openedModalEl && openedModalEl.id !== 'mediaPickerModal') {
                hiddenModalId = openedModalEl.id;
                const openedModal = bootstrap.Modal.getOrCreateInstance(openedModalEl);
                openedModal.hide();
            }

            // Small delay for smooth transition and avoiding race conditions with backdrops
            setTimeout(() => {
                pModal.show();
                loadMediaForPicker();
            }, 300);
        }

        const modalEl = document.getElementById('mediaPickerModal');
        if (modalEl) {
            modalEl.addEventListener('hidden.bs.modal', function () {
                // If we hid a modal, show it back
                if (hiddenModalId) {
                    const hModalEl = document.getElementById(hiddenModalId);
                    if (hModalEl) {
                        const hModal = bootstrap.Modal.getOrCreateInstance(hModalEl);
                        setTimeout(() => hModal.show(), 400); // Small delay for smooth transition
                    }
                    hiddenModalId = null;
                }
            });
        }

        async function loadMediaForPicker(search = '') {
            const grid = document.getElementById('mediaPickerGrid');
            const loader = document.getElementById('mediaPickerLoader');
            
            grid.innerHTML = '';
            loader.classList.remove('d-none');

            try {
                const response = await fetch(`{{ route('admin.media.list') }}?search=${search}`);
                const result = await response.json();
                
                loader.classList.add('d-none');
                
                if (result.data.length === 0) {
                    grid.innerHTML = '<div class="col-12 text-center py-5 text-muted">No media found</div>';
                    return;
                }

                result.data.forEach(item => {
                    const col = document.createElement('div');
                    col.className = 'col-4 col-sm-3 col-md-2 h-100';
                    
                    const isImage = item.mime_type.startsWith('image/');
                    const previewHtml = isImage 
                        ? `<img src="${item.url}" class="object-fit-cover w-100 h-100 rounded">`
                        : `<div class="d-flex align-items-center justify-content-center h-100 bg-white rounded"><i class="bi bi-file-earmark fs-3 text-muted"></i></div>`;

                    col.innerHTML = `
                        <div class="card h-100 border-0 shadow-sm transition-all media-picker-item cursor-pointer position-relative" 
                             onclick="selectMediaItem(this, ${JSON.stringify(item).replace(/"/g, '&quot;')})">
                            <div class="ratio ratio-1x1 bg-white rounded overflow-hidden">
                                ${previewHtml}
                                <div class="position-absolute top-0 end-0 p-1 item-check">
                                    <span class="badge bg-primary rounded-circle"><i class="bi bi-check"></i></span>
                                </div>
                            </div>
                            <div class="p-1">
                                <p class="small text-truncate mb-0" style="font-size: 0.7rem;">${item.filename}</p>
                            </div>
                        </div>
                    `;
                    grid.appendChild(col);
                });
            } catch (error) {
                console.error('Error loading media:', error);
                grid.innerHTML = '<div class="col-12 text-center py-5 text-danger">Failed to load media</div>';
            }
        }

        function selectMediaItem(element, item) {
            document.querySelectorAll('.media-picker-item').forEach(el => el.classList.remove('selected'));
            element.classList.add('selected');
            selectedMedia = item;
            document.getElementById('mediaPickerConfirm').disabled = false;
            document.getElementById('mediaPickerSelectionInfo').innerText = `Selected: ${item.filename}`;
        }

        document.getElementById('mediaPickerConfirm').addEventListener('click', () => {
            if (selectedMedia && currentPickerName) {
                const idInput = document.getElementById(`media_id_${currentPickerName}`);
                const pathInput = document.getElementById(`media_path_${currentPickerName}`);
                const displayInput = document.getElementById(`media_display_${currentPickerName}`);
                const previewContainer = document.querySelector(`#mediaPicker_${currentPickerName} .preview-container`);

                if (idInput) idInput.value = selectedMedia.id;
                if (pathInput) pathInput.value = selectedMedia.url;
                if (displayInput) displayInput.value = selectedMedia.filename;

                if (previewContainer) {
                    if (selectedMedia.mime_type.startsWith('image/')) {
                        previewContainer.innerHTML = `<img src="${selectedMedia.url}" class="img-fluid object-fit-cover w-100 h-100">`;
                    } else {
                        previewContainer.innerHTML = `<i class="bi bi-file-earmark fs-2 text-muted"></i>`;
                    }
                }

                bootstrap.Modal.getOrCreateInstance(document.getElementById('mediaPickerModal')).hide();
            }
        });

        function clearMediaSelection(name) {
            document.getElementById(`media_id_${name}`).value = '';
            document.getElementById(`media_path_${name}`).value = '';
            const previewContainer = document.querySelector(`#mediaPicker_${name} .preview-container`);
            if (previewContainer) {
                previewContainer.innerHTML = `<i class="bi bi-plus-lg fs-2 text-muted"></i>`;
            }
        }

        document.getElementById('mediaPickerSearch').addEventListener('input', (e) => {
            loadMediaForPicker(e.target.value);
        });

        async function uploadFromPicker(input) {
            if (input.files.length === 0) return;
            
            const formData = new FormData();
            Array.from(input.files).forEach(file => formData.append('files[]', file));

            try {
                const response = await fetch(`{{ route('admin.media.upload') }}`, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                
                if (response.ok) {
                    loadMediaForPicker();
                } else {
                    alert('Upload failed');
                }
            } catch (error) {
                console.error('Error uploading:', error);
                alert('An error occurred.');
            }
        }
    </script>
    @endpush
@endonce
