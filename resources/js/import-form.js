function initImportForm() {
    const importForm = document.getElementById('importForm');
    
    // If the import form doesn't exist on the current page, do nothing.
    if (!importForm) {
        return;
    }

    const importTypeSelect = document.getElementById('import_type');
    const fileInput = document.getElementById('import_file');
    const fileHelpText = document.getElementById('fileHelpText');
    const instructionsBooks = document.getElementById('instructionsBooks');
    const instructionsMembers = document.getElementById('instructionsMembers');
    const alertContainer = document.getElementById('validationAlertContainer');

    function showAlert(message, type = 'danger') {
        alertContainer.innerHTML = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
    }

    // --- Logic for dynamically changing instructions and accepted file types ---
    importTypeSelect.addEventListener('change', function() {
        instructionsBooks.classList.add('d-none');
        instructionsMembers.classList.add('d-none');
        alertContainer.innerHTML = ''; // Clear alerts when the type changes
        fileInput.value = ''; // Clear file input so user must re-select

        if (this.value === 'books') {
            fileInput.setAttribute('accept', '.zip');
            fileHelpText.textContent = 'Please select a ZIP file.';
            instructionsBooks.classList.remove('d-none');
        } else if (this.value === 'members') {
            fileInput.setAttribute('accept', '.csv, .txt');
            fileHelpText.textContent = 'Please select a CSV file.';
            instructionsMembers.classList.remove('d-none');
        }
    });

    // --- Logic to validate the file type before submitting the form ---
    importForm.addEventListener('submit', function(event) {
        alertContainer.innerHTML = ''; // Clear previous alerts

        const importType = importTypeSelect.value;
        const file = fileInput.files[0];
        let isValid = true;
        let errorMessage = '';

        if (!file) { return; }

        const fileName = file.name.toLowerCase();

        if (importType === 'books' && !fileName.endsWith('.zip')) {
            isValid = false;
            errorMessage = '<strong>Invalid File Type:</strong> For "Books (with Images)" import, you must upload a single <strong>.zip</strong> archive.';
        } else if (importType === 'members' && !fileName.endsWith('.csv') && !fileName.endsWith('.txt')) {
            isValid = false;
            errorMessage = '<strong>Invalid File Type:</strong> For "Members" import, you must upload a <strong>.csv</strong> file.';
        }

        if (!isValid) {
            event.preventDefault();
            showAlert(errorMessage);
        }
    });
}

// Run our initialization function after the page has fully loaded.
document.addEventListener('DOMContentLoaded', initImportForm);