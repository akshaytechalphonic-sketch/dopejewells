<x-layouts.backend title="Media Library">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1 text-body-emphasis fw-bold">Media Library</h4>
            <p class="text-muted small mb-0">Manage all your images, videos, and documents in one place.</p>
        </div>
        <div>
            <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#uploadModal">
                <i class="bi bi-cloud-arrow-up me-2"></i>Upload Files
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-bottom py-3">
            <div class="row g-3 align-items-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0" id="mediaSearch" placeholder="Search files...">
                    </div>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-outline-secondary active" id="viewGrid"><i class="bi bi-grid-3x3-gap"></i></button>
                        <button type="button" class="btn btn-outline-secondary" id="viewList"><i class="bi bi-list-ul"></i></button>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body p-4">
            <div id="mediaContainer" class="row g-4">
                @forelse($media as $item)
                    <div class="col-6 col-sm-4 col-md-3 col-xl-2 media-item" data-id="{{ $item->id }}">
                        <div class="card h-100 border-0 shadow-sm hover-shadow transition-all position-relative">
                            <div class="ratio ratio-1x1 bg-light rounded overflow-hidden">
                                @if(Str::startsWith($item->mime_type, 'image/'))
                                    <img src="{{ Storage::url($item->path) }}" class="object-fit-cover" alt="{{ $item->filename }}">
                                @elseif(Str::startsWith($item->mime_type, 'video/'))
                                    <div class="d-flex align-items-center justify-content-center h-100">
                                        <i class="bi bi-play-btn fs-1 text-primary"></i>
                                    </div>
                                @else
                                    <div class="d-flex align-items-center justify-content-center h-100">
                                        <i class="bi bi-file-earmark fs-1 text-muted"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="card-body p-2">
                                <p class="card-text small text-truncate mb-0" title="{{ $item->filename }}">{{ $item->filename }}</p>
                                <span class="text-muted" style="font-size: 0.7rem;">{{ number_format($item->size / 1024, 2) }} KB</span>
                            </div>
                            <div class="position-absolute top-0 end-0 p-2 opacity-0 media-actions">
                                <button type="button" class="btn btn-danger btn-sm rounded-circle delete-media" data-id="{{ $item->id }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-images fs-1 text-muted mb-3 d-block"></i>
                        <p class="text-muted">No media files found. Start by uploading some.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-4">
                {{ $media->links() }}
            </div>
        </div>
    </div>

    <!-- Upload Modal -->
    <div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom py-3">
                    <h5 class="modal-title fw-bold">Upload Files</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="{{ route('admin.media.upload') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                        @csrf
                        <div class="upload-dropzone border-2 border-dashed border-primary rounded-3 p-5 text-center mb-3 bg-light transition-all cursor-pointer" id="dropzone">
                            <i class="bi bi-cloud-arrow-up text-primary fs-1 mb-3 d-block"></i>
                            <h5 class="fw-bold">Drag and drop files here</h5>
                            <p class="text-muted small mb-0">Or click to browse from your computer (Max 10MB per file)</p>
                            <input type="file" name="files[]" id="fileInput" multiple class="d-none" accept="image/*,video/*,.pdf,.doc,.docx">
                        </div>
                        <div id="fileList" class="mb-3"></div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary" id="startUpload" disabled>
                                <i class="bi bi-upload me-2"></i>Start Upload
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .hover-shadow:hover {
            box-shadow: 0 .5rem 1.5rem rgba(0,0,0,.1) !important;
            transform: translateY(-2px);
        }
        .transition-all {
            transition: all 0.2s ease-in-out;
        }
        .media-item:hover .media-actions {
            opacity: 1 !important;
        }
        .upload-dropzone:hover {
            background-color: var(--bs-primary-bg-subtle) !important;
            border-color: var(--bs-primary) !important;
        }
        .cursor-pointer {
            cursor: pointer;
        }
    </style>
    @endpush

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const dropzone = document.getElementById('dropzone');
            const fileInput = document.getElementById('fileInput');
            const fileList = document.getElementById('fileList');
            const uploadBtn = document.getElementById('startUpload');
            const uploadForm = document.getElementById('uploadForm');

            dropzone.addEventListener('click', () => fileInput.click());

            fileInput.addEventListener('change', () => {
                handleFiles(fileInput.files);
            });

            dropzone.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropzone.classList.add('border-primary');
            });

            dropzone.addEventListener('dragleave', () => {
                dropzone.classList.remove('border-primary');
            });

            dropzone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropzone.classList.remove('border-primary');
                fileInput.files = e.dataTransfer.files;
                handleFiles(fileInput.files);
            });

            function handleFiles(files) {
                fileList.innerHTML = '';
                if (files.length > 0) {
                    uploadBtn.disabled = false;
                    const ul = document.createElement('ul');
                    ul.className = 'list-group list-group-flush small';
                    Array.from(files).forEach(file => {
                        const li = document.createElement('li');
                        li.className = 'list-group-item d-flex justify-content-between align-items-center bg-transparent px-0';
                        li.innerHTML = `<span><i class="bi bi-file-earmark me-2"></i>${file.name}</span> <span class="badge bg-secondary rounded-pill">${(file.size / 1024).toFixed(2)} KB</span>`;
                        ul.appendChild(li);
                    });
                    fileList.appendChild(ul);
                } else {
                    uploadBtn.disabled = true;
                }
            }

            uploadForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const formData = new FormData(uploadForm);
                uploadBtn.disabled = true;
                uploadBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Uploading...';

                try {
                    const response = await fetch(uploadForm.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });

                    const result = await response.json();
                    if (response.ok) {
                        location.reload();
                    } else {
                        alert(result.message || 'Upload failed');
                        uploadBtn.disabled = false;
                        uploadBtn.innerHTML = '<i class="bi bi-upload me-2"></i>Start Upload';
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('An error occurred during upload.');
                    uploadBtn.disabled = false;
                    uploadBtn.innerHTML = '<i class="bi bi-upload me-2"></i>Start Upload';
                }
            });

            // Delete logic
            document.querySelectorAll('.delete-media').forEach(btn => {
                btn.addEventListener('click', async () => {
                    if (confirm('Are you sure you want to delete this file?')) {
                        const id = btn.dataset.id;
                        try {
                            const response = await fetch(`/admin/media/${id}`, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                    'Content-Type': 'application/json'
                                }
                            });
                            if (response.ok) {
                                document.querySelector(`.media-item[data-id="${id}"]`).remove();
                            } else {
                                alert('Failed to delete media');
                            }
                        } catch (error) {
                            console.error('Error:', error);
                            alert('An error occurred.');
                        }
                    }
                });
            });
        });
    </script>
    @endpush
</x-layouts.backend>
