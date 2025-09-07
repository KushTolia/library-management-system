function initReturnModal() {
    const returnModal = document.getElementById('returnModal');
    if (!returnModal) return; // Do nothing if the modal isn't on this page

    const returnForm = document.getElementById('returnForm');
    const standardReturnDiv = document.getElementById('standardReturn');
    const overdueReturnDiv = document.getElementById('overdueReturn');
    const standardBookTitle = document.getElementById('standardBookTitle');
    const overdueBookTitle = document.getElementById('overdueBookTitle');
    const lateFeeAmountSpan = document.getElementById('lateFeeAmount');
    const confirmReturnBtn = document.getElementById('confirmReturnBtn');
    const paymentReceivedBtn = document.getElementById('paymentReceivedBtn');

    returnModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const formAction = button.getAttribute('data-bs-form-action');
        const bookTitle = button.getAttribute('data-bs-book-title');
        const isOverdue = button.getAttribute('data-bs-is-overdue') === 'true';
        const lateFee = button.getAttribute('data-bs-late-fee');

        returnForm.action = formAction;

        if (isOverdue) {
            standardReturnDiv.classList.add('d-none');
            confirmReturnBtn.classList.add('d-none');
            overdueReturnDiv.classList.remove('d-none');
            paymentReceivedBtn.classList.remove('d-none');
            overdueBookTitle.textContent = bookTitle;
            lateFeeAmountSpan.textContent = lateFee;
        } else {
            overdueReturnDiv.classList.add('d-none');
            paymentReceivedBtn.classList.add('d-none');
            standardReturnDiv.classList.remove('d-none');
            confirmReturnBtn.classList.remove('d-none');
            standardBookTitle.textContent = bookTitle;
        }
    });
}

/**
 * Initializes the "smart" dropdown logic on the "Issue New Book" page.
 * It auto-selects the member if a book has a pending request.
 */
function initIssueForm() {
    const issueForm = document.getElementById('issueForm');
    if (!issueForm) return; // Do nothing if the form isn't on this page

    const bookSelect = document.getElementById('book_id');
    const memberSelect = document.getElementById('user_id');
    const pendingAlert = document.getElementById('pendingAlert');
    
    // The pending requests data is read from a data attribute on the form
    const pendingRequests = JSON.parse(issueForm.dataset.pendingRequests);

    function handleBookSelectionChange() {
        const selectedBookId = bookSelect.value;
        
        if (pendingRequests && pendingRequests[selectedBookId]) {
            const pendingData = pendingRequests[selectedBookId];
            const memberId = pendingData.user_id;
            const memberName = pendingData.member.name;
            
            memberSelect.value = memberId;
            pendingAlert.innerHTML = `<i class="bi bi-info-circle-fill me-1"></i> This book has a pending request for <strong>${memberName}</strong>.`;
            pendingAlert.classList.remove('d-none');
            memberSelect.disabled = true;
        } else {
            pendingAlert.classList.add('d-none');
            if (memberSelect.disabled) {
                memberSelect.value = '';
            }
            memberSelect.disabled = false;
        }
    }

    bookSelect.addEventListener('change', handleBookSelectionChange);

    if (bookSelect.value) {
        handleBookSelectionChange();
    }
}


// Run both initialization functions after the page has fully loaded.
document.addEventListener('DOMContentLoaded', function() {
    initReturnModal();
    initIssueForm();
});