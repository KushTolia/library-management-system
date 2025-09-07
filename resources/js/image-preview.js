function initImagePreview() {
    const fileInput = document.getElementById('cover_image');
    const imagePreview = document.getElementById('image-preview');
    const errorDiv = document.getElementById('coverImageError');

    // If the necessary elements don't exist on this page, do nothing.
    if (!fileInput || !imagePreview || !errorDiv) {
        return;
    }

    fileInput.addEventListener('change', function() {
        const file = this.files[0];

        // Reset previous validation state
        this.classList.remove('is-invalid');
        errorDiv.textContent = 'Please select a valid cover image.';
        imagePreview.classList.add('d-none');
        imagePreview.src = '#';

        if (file) {
            // --- Client-Side Validation ---
            const allowedExtensions = ['jpeg', 'jpg', 'png', 'gif'];
            const fileName = file.name.toLowerCase();
            const fileExtension = fileName.split('.').pop();

            if (!allowedExtensions.includes(fileExtension)) {
                // If the file type is invalid:
                errorDiv.textContent = 'Invalid file type. Please select a JPEG, PNG, or GIF image.';
                this.classList.add('is-invalid'); // Show red border
                this.value = ''; // Clear the invalid file from the input
                return; // Stop the function here
            }
            // --- End of Validation ---

            // If validation passes, show the preview
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                imagePreview.classList.remove('d-none');
            }
            reader.readAsDataURL(file);
        }
    });
}

// Run our initialization function after the page has fully loaded.
document.addEventListener('DOMContentLoaded', initImagePreview);