/**
 * BookHaven Library Management System - JavaScript Functions
 */

// Form validation functions
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) {
        console.error('Form with ID ' + formId + ' not found');
        return false;
    }
    
    let isValid = true;
    const errors = {};

    // Clear previous error messages
    clearErrors(form);

    // Common validation rules
    const inputs = form.querySelectorAll('[data-validate]');
    
    inputs.forEach(input => {
        const rules = (input.getAttribute('data-validate') || '').split(',');
        const value = input.value.trim();
        
        rules.forEach(rule => {
            rule = rule.trim();
            
            if (rule === 'required' && !value) {
                errors[input.name] = 'This field is required.';
                isValid = false;
            }
            
            if (rule === 'email' && value) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(value)) {
                    errors[input.name] = 'Please enter a valid email address.';
                    isValid = false;
                }
            }
            
            if (rule === 'numeric' && value && isNaN(value)) {
                errors[input.name] = 'Please enter a valid number.';
                isValid = false;
            }
            
            if (rule === 'positive' && value && (isNaN(value) || parseFloat(value) <= 0)) {
                errors[input.name] = 'Please enter a positive number.';
                isValid = false;
            }
        });
    });

    // Display errors if any
    if (!isValid) {
        displayErrors(errors, form);
    }

    return isValid;
}

// Clear error messages
function clearErrors(form) {
    if (!form) {
        console.error('Cannot clear errors: form is null');
        return;
    }
    
    const errorElements = form.querySelectorAll('.error-message');
    errorElements.forEach(element => element.remove());

    const invalidInputs = form.querySelectorAll('.form-control');
    invalidInputs.forEach(input => input.classList.remove('is-invalid'));
}

// Display error messages
function displayErrors(errors, form) {
    if (!form) {
        console.error('Cannot display errors: form is null');
        return;
    }
    
    for (const fieldName in errors) {
        const input = form.querySelector(`[name="${fieldName}"]`);
        if (input) {
            input.classList.add('is-invalid');
            
            const errorDiv = document.createElement('div');
            errorDiv.className = 'error-message';
            errorDiv.textContent = errors[fieldName];
            
            // Insert after the input
            input.parentNode.insertBefore(errorDiv, input.nextSibling);
        }
    }
}

// AJAX function for form submissions
function submitFormWithAjax(formId, successCallback, errorCallback) {
    const form = document.getElementById(formId);
    
    if (!validateForm(formId)) {
        return false;
    }

    const formData = new FormData(form);
    const xhr = new XMLHttpRequest();
    
    xhr.open('POST', form.action, true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                const response = JSON.parse(xhr.responseText);
                if (successCallback) successCallback(response);
            } else {
                if (errorCallback) errorCallback(xhr);
            }
        }
    };
    
    xhr.send(formData);
    return false; // Prevent default form submission
}

// Search functionality for books page
function initBookSearch() {
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    const authorFilter = document.getElementById('authorFilter');
    const availableOnlyCheckbox = document.getElementById('availableOnly');
    
    if (!searchInput && !categoryFilter && !authorFilter && !availableOnlyCheckbox) {
        return; // Exit if not on books page
    }
    
    // Debounce function to limit API calls
    let debounceTimer;
    function debounce(func, timeout = 300) {
        return function (...args) {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => func.apply(this, args), timeout);
        };
    }
    
    const performSearch = debounce(function() {
        const searchValue = searchInput ? searchInput.value.toLowerCase() : '';
        const categoryValue = categoryFilter ? categoryFilter.value : '';
        const authorValue = authorFilter ? authorFilter.value.toLowerCase() : '';
        const availableOnly = availableOnlyCheckbox ? availableOnlyCheckbox.checked : false;
        
        // In a real implementation, this would make an AJAX call
        // For now, we'll just reload the page with query parameters
        let params = new URLSearchParams();
        if (searchValue) params.append('search', searchValue);
        if (categoryValue) params.append('category', categoryValue);
        if (authorValue) params.append('author', authorValue);
        if (availableOnly) params.append('available_only', '1');
        
        window.location.search = params.toString();
    });
    
    // Attach event listeners
    if (searchInput) searchInput.addEventListener('input', performSearch);
    if (categoryFilter) categoryFilter.addEventListener('change', performSearch);
    if (authorFilter) authorFilter.addEventListener('change', performSearch);
    if (availableOnlyCheckbox) availableOnlyCheckbox.addEventListener('change', performSearch);
}

// Reservation functionality
function reserveBook(bookId) {
    if (!confirm('Are you sure you want to reserve this book?')) {
        return;
    }
    
    const formData = new FormData();
    formData.append('book_id', bookId);
    formData.append('action', 'reserve');
    
    fetch('book.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Book reserved successfully!');
            location.reload(); // Refresh the page to show updated status
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while reserving the book.');
    });
}

// Cancel reservation
function cancelReservation(reservationId) {
    if (!confirm('Are you sure you want to cancel this reservation?')) {
        return;
    }
    
    const formData = new FormData();
    formData.append('reservation_id', reservationId);
    formData.append('action', 'cancel_reservation');
    
    fetch('my_reservations.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Reservation cancelled successfully!');
            location.reload(); // Refresh the page to show updated status
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while cancelling the reservation.');
    });
}

// Dynamic form validation on input
document.addEventListener('DOMContentLoaded', function() {
    // Initialize search functionality if on books page
    initBookSearch();
    
    // Add real-time validation to forms
    const forms = document.querySelectorAll('form[data-validate="true"]');
    forms.forEach(form => {
        // Assign a temporary ID if none exists
        if (!form.id) {
            form.id = 'auto-form-' + Date.now() + Math.floor(Math.random() * 1000);
        }
        
        const inputs = form.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateForm(form.id);
            });
        });
    });
    
    // Add loading indicators to forms
    forms.forEach(form => {
        // Ensure form has an ID for validation
        if (!form.id) {
            form.id = 'auto-form-submit-' + Date.now() + Math.floor(Math.random() * 1000);
        }
        
        form.addEventListener('submit', function(e) {
            // Don't prevent default for login/register forms that use traditional PHP submission
            const currentPage = window.location.pathname.split('/').pop();
            if (currentPage === 'login.php' || currentPage === 'register.php') {
                return true; // Allow normal form submission
            }
            
            e.preventDefault(); // For AJAX forms
            
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner"></span> Processing...';
                
                // Re-enable after 3 seconds in case of error
                setTimeout(() => {
                    if (submitBtn.disabled) {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = submitBtn.getAttribute('data-original-text') || 'Submit';
                    }
                }, 3000);
            }
        });
    });
});

// Show/hide password toggle
function togglePassword(fieldId, toggleElement) {
    const field = document.getElementById(fieldId);
    if (field.type === 'password') {
        field.type = 'text';
        toggleElement.textContent = 'Hide';
    } else {
        field.type = 'password';
        toggleElement.textContent = 'Show';
    }
}

// Format currency/numbers if needed
function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});