// resources/js/request-modals.js

/**
 * Initializes the event listeners for the "Approve" and "Reject" modals
 * on the borrowing requests page.
 */
function initRequestModals() {
    // --- Approve Modal Logic ---
    const approveModal = document.getElementById('approveModal');
    if (approveModal) {
        const approveForm = approveModal.querySelector('#approveForm');
        const approveBookTitle = approveModal.querySelector('#approveBookTitle');
        const actionTemplate = approveModal.dataset.actionTemplate; // Get the URL template from the data attribute

        approveModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const borrowingId = button.getAttribute('data-borrowing-id');
            const bookTitle = button.getAttribute('data-book-title');
            
            // Create the final URL by replacing the placeholder
            approveForm.action = actionTemplate.replace(':id', borrowingId);
            
            approveBookTitle.textContent = bookTitle;
            approveForm.classList.remove('was-validated');
        });
    }

    // --- Reject Modal Logic with Client-Side Validation ---
    const rejectModal = document.getElementById('rejectModal');
    if (rejectModal) {
        const rejectForm = rejectModal.querySelector('#rejectForm');
        const reasonTextarea = rejectModal.querySelector('#rejection_reason');
        const reasonErrorDiv = rejectModal.querySelector('#reasonError');
        const rejectBookTitle = rejectModal.querySelector('#rejectBookTitle');
        const actionTemplate = rejectModal.dataset.actionTemplate; // Get the URL template

        rejectModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const borrowingId = button.getAttribute('data-borrowing-id');
            const bookTitle = button.getAttribute('data-book-title');
            
            rejectForm.action = actionTemplate.replace(':id', borrowingId);

            rejectBookTitle.textContent = bookTitle;
            rejectForm.classList.remove('was-validated');
            reasonTextarea.setCustomValidity('');
            reasonTextarea.value = ''; // Clear previous reasons
        });

        rejectForm.addEventListener('submit', function(event) {
            const reason = reasonTextarea.value.trim();
            const numericOnlyRegex = /^[0-9]+$/;
            
            reasonTextarea.setCustomValidity(''); // Reset previous custom errors

            if (reason && numericOnlyRegex.test(reason)) {
                const errorMessage = 'The reason must contain letters and cannot be only numbers.';
                reasonTextarea.setCustomValidity(errorMessage);
                reasonErrorDiv.textContent = errorMessage;
            } else {
                reasonErrorDiv.textContent = 'A reason for rejection is required.';
            }
        });
    }
}

// Run our initialization function after the page has fully loaded.
document.addEventListener('DOMContentLoaded', initRequestModals);