// Main JavaScript for Car Rental System

document.addEventListener('DOMContentLoaded', function() {
    
    // 1. Prevent selecting past dates in the booking form
    const dateInputs = document.querySelectorAll('input[type="date"]');
    if (dateInputs.length > 0) {
        const today = new Date().toISOString().split('T')[0];
        dateInputs.forEach(input => {
            input.setAttribute('min', today);
        });
    }

    // 2. Simple confirmation for car deletion (if you add that feature)
    const deleteButtons = document.querySelectorAll('.btn-delete-car');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to remove this car from your fleet?')) {
                e.preventDefault();
            }
        });
    });

    // 3. Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

});