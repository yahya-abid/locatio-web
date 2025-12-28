// Car Rental Management System - Main JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    // Date validation for reservation forms
    const pickupDateInputs = document.querySelectorAll('input[name="pickup_date"]');
    const returnDateInputs = document.querySelectorAll('input[name="return_date"]');

    pickupDateInputs.forEach(function(pickupInput) {
        pickupInput.addEventListener('change', function() {
            const pickupDate = new Date(this.value);
            const minReturnDate = new Date(pickupDate);
            minReturnDate.setDate(minReturnDate.getDate() + 1);
            
            returnDateInputs.forEach(function(returnInput) {
                if (returnInput.closest('form') === pickupInput.closest('form')) {
                    returnInput.min = minReturnDate.toISOString().split('T')[0];
                    if (returnInput.value && new Date(returnInput.value) <= pickupDate) {
                        returnInput.value = minReturnDate.toISOString().split('T')[0];
                    }
                }
            });
        });
    });

    // Confirm delete actions
    const deleteForms = document.querySelectorAll('form[onsubmit*="confirm"]');
    deleteForms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            if (!confirm('Are you sure you want to proceed?')) {
                e.preventDefault();
            }
        });
    });

    // Auto-calculate total on reservation form
    const reservationForms = document.querySelectorAll('form[action*="create-reservation"]');
    reservationForms.forEach(function(form) {
        const pickupDate = form.querySelector('input[name="pickup_date"]');
        const returnDate = form.querySelector('input[name="return_date"]');
        const dailyRate = parseFloat(form.dataset.dailyRate || 0);

        function calculateTotal() {
            if (pickupDate && returnDate && pickupDate.value && returnDate.value) {
                const start = new Date(pickupDate.value);
                const end = new Date(returnDate.value);
                const days = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
                
                if (days > 0 && dailyRate > 0) {
                    const total = days * dailyRate;
                    const totalElement = form.querySelector('.total-amount');
                    if (totalElement) {
                        totalElement.textContent = '$' + total.toFixed(2);
                    }
                }
            }
        }

        if (pickupDate) pickupDate.addEventListener('change', calculateTotal);
        if (returnDate) returnDate.addEventListener('change', calculateTotal);
    });

    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize popovers
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function(popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
});

// Utility function to format currency
function formatCurrency(amount) {
    return '$' + parseFloat(amount).toFixed(2);
}

// Utility function to format date
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

