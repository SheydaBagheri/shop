/**
 * Admin Panel JavaScript
 * Common utilities and scripts
 */

// Utility: Show flash messages
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.3s';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
});

// Utility: Confirm deletion
function confirmDelete(message = 'Are you sure you want to delete this item?') {
    return confirm(message);
}

// Utility: Format currency
function formatCurrency(amount) {
    return new Intl.NumberFormat('fa-IR', {
        style: 'currency',
        currency: 'IRR'
    }).format(amount);
}

// Utility: Handle form submission
function handleFormSubmit(form) {
    return new Promise((resolve, reject) => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(form);
            const action = form.getAttribute('action');
            
            try {
                const response = await fetch(action, {
                    method: 'POST',
                    body: formData
                });
                
                if (response.ok) {
                    resolve(response);
                } else {
                    reject(response);
                }
            } catch (error) {
                reject(error);
            }
        });
    });
}

// Utility: Show loader
function showLoader() {
    const loader = document.createElement('div');
    loader.id = 'loader';
    loader.innerHTML = '<div class="spinner"></div>';
    document.body.appendChild(loader);
}

// Utility: Hide loader
function hideLoader() {
    const loader = document.getElementById('loader');
    if (loader) {
        loader.remove();
    }
}

// Export functions for use in other scripts
window.AdminUtils = {
    confirmDelete,
    formatCurrency,
    handleFormSubmit,
    showLoader,
    hideLoader
};
