function initReportFilters() {
    const reportForm = document.getElementById('reportForm');
    if (!reportForm) return;

    const reportTypeSelect = document.getElementById('report_type');
    const dateRangeFields = document.getElementById('dateRangeFields');
    const memberField = document.getElementById('memberField');
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const memberIdSelect = document.getElementById('member_id');

    reportTypeSelect.addEventListener('change', function() {
        dateRangeFields.style.display = 'none';
        memberField.style.display = 'none';
        startDateInput.required = false;
        endDateInput.required = false;
        memberIdSelect.required = false;

        if (this.value === 'most_borrowed') {
            dateRangeFields.style.display = 'block';
            startDateInput.required = true;
            endDateInput.required = true;
        } else if (this.value === 'member_history') {
            memberField.style.display = 'block';
            memberIdSelect.required = true;
        }
    });
}

document.addEventListener('DOMContentLoaded', initReportFilters);