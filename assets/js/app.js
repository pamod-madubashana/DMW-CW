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

// Mobile Navigation Toggle
function initMobileNav() {
    const navToggle = document.querySelector('.nav__toggle');
    const navLinks = document.querySelector('.nav__links');
    
    if (navToggle && navLinks) {
        navToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            navToggle.textContent = navLinks.classList.contains('active') ? '✕' : '☰';
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!navToggle.contains(e.target) && !navLinks.contains(e.target)) {
                navLinks.classList.remove('active');
                navToggle.textContent = '☰';
            }
        });
        
        // Close menu when resizing to desktop
        window.addEventListener('resize', () => {
            if (window.innerWidth > 768) {
                navLinks.classList.remove('active');
                navToggle.textContent = '☰';
            }
        });
    }
}

// Toast Notification System
function showToast(message, type = 'info', duration = 5000) {
    // Remove existing toasts
    const existingToasts = document.querySelectorAll('.toast');
    existingToasts.forEach(toast => toast.remove());
    
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `toast toast--${type}`;
    toast.innerHTML = `
        <div class="toast__content">
            <span class="toast__message">${message}</span>
            <button class="toast__close" aria-label="Close">×</button>
        </div>
    `;
    
    // Add to document
    document.body.appendChild(toast);
    
    // Trigger entrance animation
    setTimeout(() => {
        toast.classList.add('toast--visible');
    }, 10);
    
    // Auto dismiss
    if (duration > 0) {
        setTimeout(() => {
            hideToast(toast);
        }, duration);
    }
    
    // Close button handler
    const closeBtn = toast.querySelector('.toast__close');
    closeBtn.addEventListener('click', () => {
        hideToast(toast);
    });
    
    return toast;
}

function hideToast(toast) {
    toast.classList.remove('toast--visible');
    setTimeout(() => {
        if (toast.parentNode) {
            toast.parentNode.removeChild(toast);
        }
    }, 300);
}

(function () {
  // Fade in when page is ready
  window.addEventListener("DOMContentLoaded", function () {
    document.body.classList.add("page-ready");
  });

  // Fade out before navigating
  document.addEventListener("click", function (e) {
    const a = e.target.closest("a");
    if (!a) return;

    const href = a.getAttribute("href");
    if (!href) return;

    // ignore: new tab, downloads, hash links, JS links, external links
    if (a.target === "_blank") return;
    if (href.startsWith("#")) return;
    if (href.startsWith("javascript:")) return;
    if (a.hasAttribute("download")) return;
    if (href.startsWith("http") && !href.startsWith(location.origin)) return;

    // allow ctrl/cmd click
    if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;

    e.preventDefault();
    document.body.classList.remove("page-ready");
    document.body.classList.add("page-leave");

    setTimeout(function () {
      window.location.href = href;
    }, 200);
  });
})();

// Initialize components when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initMobileNav();
    
    // Auto-show toasts for alert messages
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        const message = alert.textContent.trim();
        if (message) {
            let type = 'info';
            if (alert.classList.contains('alert-success')) type = 'success';
            if (alert.classList.contains('alert-error')) type = 'error';
            if (alert.classList.contains('alert-warning')) type = 'warning';
            
            showToast(message, type, 4000);
            alert.style.display = 'none'; // Hide original alert
        }
    });
});