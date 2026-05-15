document.addEventListener('DOMContentLoaded', function() {
    const onboardingForm = document.getElementById('onboardingForm');
    const steps = document.querySelectorAll('.step-content');
    const progressBar = document.querySelector('.progress-fill');
    const stepLabel = document.querySelector('.step-label');
    const nextBtns = document.querySelectorAll('.btn-next');
    const prevBtns = document.querySelectorAll('.btn-prev');

    let currentStep = parseInt(document.getElementById('currentStep').value);

    function updateStep(step) {
        steps.forEach((s) => {
            s.classList.toggle('active', parseInt(s.dataset.step) === step);
        });

        // Update progress bar
        const totalStepsCount = 6; // Total steps in onboarding from 2 to 7
        const progress = ((step - 2) / (totalStepsCount - 1)) * 100;
        progressBar.style.width = `${progress}%`;
        stepLabel.innerText = `Step ${step - 1} of ${totalStepsCount}`;
        
        // Scroll to top of card
        document.querySelector('.wizard-card').scrollIntoView({ behavior: 'smooth' });
    }

    nextBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            if (validateStep(currentStep)) {
                saveStepData(currentStep, currentStep + 1);
            }
        });
    });

    prevBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            currentStep--;
            updateStep(currentStep);
        });
    });

    // Jump to step logic for edit buttons in Review step
    document.querySelectorAll('.btn-jump').forEach(btn => {
        btn.addEventListener('click', () => {
            const target = parseInt(btn.dataset.target);
            currentStep = target;
            updateStep(currentStep);
        });
    });

    function validateStep(step) {
        const stepElement = document.querySelector(`.step-content[data-step="${step}"]`);
        if (!stepElement) return true;

        const inputs = stepElement.querySelectorAll('input[required], select[required], textarea[required]');
        let valid = true;
        
        inputs.forEach(input => {
            if (!input.value) {
                input.classList.add('is-invalid');
                valid = false;
            } else {
                input.classList.remove('is-invalid');
            }
        });
        
        return valid;
    }

    function saveStepData(step, next) {
        const formData = new FormData(onboardingForm);
        formData.append('step', step);
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

        // Show loading state
        showToast('Saving progress...', 'info');

        fetch(onboardingForm.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                currentStep = next;
                updateStep(currentStep);
                showToast('Progress saved successfully');
            } else {
                showToast(data.message || 'Error saving progress', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Something went wrong', 'error');
        });
    }

    // File Upload Logic
    document.querySelectorAll('.file-input').forEach(input => {
        input.addEventListener('change', function(e) {
            const type = this.dataset.type;
            const file = e.target.files[0];
            if (file) {
                uploadFile(file, type);
            }
        });
    });

    function uploadFile(file, type) {
        const formData = new FormData();
        formData.append('file', file);
        formData.append('document_type', type);
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

        const uploadUrl = document.getElementById('uploadUrl').value;
        showToast('Uploading document...', 'info');

        fetch(uploadUrl, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updatePreview(type, data.file_url);
                showToast('Document uploaded successfully');
            } else {
                showToast('Upload failed', 'error');
            }
        });
    }

    function updatePreview(type, url) {
        const container = document.querySelector(`.preview-container[data-type="${type}"]`);
        if (!container) return;

        if (url.endsWith('.pdf')) {
            container.innerHTML = `<div class="p-3 bg-light border rounded text-center small"><i class="bi bi-file-pdf text-danger me-1"></i> PDF Uploaded</div>`;
        } else {
            container.innerHTML = `<img src="${url}" class="img-fluid rounded border mt-2" style="max-height: 150px; width: 100%; object-fit: cover;">`;
        }
    }

    function showToast(message, type = 'success') {
        const statusEl = document.getElementById('autosaveStatus');
        if (statusEl) {
            statusEl.innerText = message;
            statusEl.className = 'small fw-bold ' + 
                (type === 'error' ? 'text-danger' : 
                (type === 'info' ? 'text-info' : 'text-success'));
            
            if (type === 'success' || type === 'error') {
                setTimeout(() => {
                    statusEl.innerText = 'All changes saved';
                    statusEl.className = 'text-muted small';
                }, 3000);
            }
        }
    }

    // Initial load
    updateStep(currentStep);
});
