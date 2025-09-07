function initDeleteModal() {
    const deleteModal = document.getElementById('deleteModal');
    
    // If no delete modal exists on the current page, do nothing.
    if (!deleteModal) {
        return;
    }

    deleteModal.addEventListener('show.bs.modal', function(event) {
        // Get the button that triggered the modal
        const button = event.relatedTarget;
        
        // Extract the URL from the button's data-bs-form-action attribute
        const formAction = button.getAttribute('data-bs-form-action');
        
        // Find the form inside the modal
        const form = document.getElementById('deleteForm');
        
        // Set the form's 'action' attribute to the correct URL
        if (form) {
            form.action = formAction;
        }
    });
}

// Run our initialization function after the page has fully loaded.
document.addEventListener('DOMContentLoaded', initDeleteModal);