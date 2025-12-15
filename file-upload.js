// File Upload Preview and Validation
document.addEventListener('DOMContentLoaded', function() {
    const fileInputs = document.querySelectorAll('input[type="file"]');
    
    fileInputs.forEach(input => {
        input.addEventListener('change', function(e) {
            const previewId = this.id + '_preview';
            const preview = document.getElementById(previewId);
            const maxSize = parseInt(this.getAttribute('data-max-size')) * 1024 * 1024;
            
            preview.innerHTML = '';
            
            // Handle multiple files
            const files = Array.from(this.files);
            
            files.forEach(file => {
                // Validate file size
                if (file.size > maxSize) {
                    alert(`File ${file.name} exceeds maximum size of ${maxSize/1024/1024}MB`);
                    this.value = '';
                    return;
                }
                
                // Validate file type
                const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'];
                if (!validTypes.includes(file.type)) {
                    alert(`File ${file.name} has invalid format. Please upload JPG, PNG, or PDF files.`);
                    this.value = '';
                    return;
                }
                
                // Create preview
                const previewItem = document.createElement('div');
                previewItem.className = 'preview-item';
                
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        previewItem.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                } else {
                    // PDF or other document
                    previewItem.innerHTML = `
                        <i class="fas fa-file-pdf"></i>
                        <span>${file.name}</span>
                    `;
                }
                
                // Add file info
                const fileInfo = document.createElement('div');
                fileInfo.className = 'file-info';
                fileInfo.innerHTML = `
                    <span>${file.name}</span>
                    <small>${formatFileSize(file.size)}</small>
                `;
                
                previewItem.appendChild(fileInfo);
                preview.appendChild(previewItem);
            });
        });
    });
    
    // Mobile-specific file handling
    if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
        // Add camera capture option for mobile
        fileInputs.forEach(input => {
            if (input.accept.includes('image')) {
                input.setAttribute('capture', 'environment');
            }
        });
        
        // Adjust UI for mobile
        document.querySelectorAll('.upload-item').forEach(item => {
            item.classList.add('mobile-upload');
        });
    }
});

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

// Progress bar for uploads
function showUploadProgress(formId) {
    const form = document.getElementById(formId);
    const progressBar = document.createElement('div');
    progressBar.className = 'upload-progress';
    progressBar.innerHTML = `
        <div class="progress-bar">
            <div class="progress-fill"></div>
        </div>
        <span class="progress-text">Uploading...</span>
    `;
    
    form.appendChild(progressBar);
    
    // Simulate progress (in real app, use XMLHttpRequest with progress event)
    let width = 0;
    const interval = setInterval(() => {
        if (width >= 100) {
            clearInterval(interval);
            progressBar.querySelector('.progress-text').textContent = 'Upload Complete!';
        } else {
            width += 10;
            progressBar.querySelector('.progress-fill').style.width = width + '%';
        }
    }, 200);
}