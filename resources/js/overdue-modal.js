function initOverdueReturnModal() {
    const returnModal = document.getElementById('returnModal');
    
    // If the return modal doesn't exist on the current page, do nothing.
    if (!returnModal) {
        return;
    }

    const returnForm = document.getElementById('returnForm');
    const overdueBookTitle = document.getElementById('overdueBookTitle');
    const lateFeeAmountSpan = document.getElementById('lateFeeAmount');

    returnModal.addEventListener('show.bs.modal', function(event) {
        // Get the button that triggered the modal
        const button = event.relatedTarget;
        
        // Extract the data from the button's data-* attributes
        const formAction = button.getAttribute('data-bs-form-action');
        const bookTitle = button.getAttribute('data-bs-book-title');
        const lateFee = button.getAttribute('data-bs-late-fee');
        
        // Set the form's 'action' attribute and the modal's content
        if (returnForm) {
            returnForm.action = formAction;
        }
        if (overdueBookTitle) {
            overdueBookTitle.textContent = bookTitle;
        }
        if (lateFeeAmountSpan) {
            lateFeeAmountSpan.textContent = lateFee;
        }
    });
}

// Run our initialization function after the page has fully loaded.
document.addEventListener('DOMContentLoaded', initOverdueReturnModal);