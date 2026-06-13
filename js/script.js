/**
 * Job Portal JavaScript Functions
 */

// Form validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            showError(input, 'This field is required');
            isValid = false;
        } else {
            clearError(input);
        }
    });
    
    return isValid;
}

// Email validation
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Password validation
function validatePassword(password) {
    return password.length >= 6;
}

// Show error message
function showError(input, message) {
    clearError(input);
    
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.style.color = '#e74c3c';
    errorDiv.style.fontSize = '14px';
    errorDiv.style.marginTop = '5px';
    errorDiv.textContent = message;
    
    input.parentNode.appendChild(errorDiv);
    input.style.borderColor = '#e74c3c';
}

// Clear error message
function clearError(input) {
    const errorMessage = input.parentNode.querySelector('.error-message');
    if (errorMessage) {
        errorMessage.remove();
    }
    input.style.borderColor = '#ddd';
}

// Registration form validation
function validateRegistration() {
    const form = document.getElementById('registerForm');
    if (!form) return true;
    
    const name = document.getElementById('name');
    const email = document.getElementById('email');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');
    
    let isValid = true;
    
    // Name validation
    if (!name.value.trim()) {
        showError(name, 'Name is required');
        isValid = false;
    } else {
        clearError(name);
    }
    
    // Email validation
    if (!email.value.trim()) {
        showError(email, 'Email is required');
        isValid = false;
    } else if (!validateEmail(email.value)) {
        showError(email, 'Please enter a valid email');
        isValid = false;
    } else {
        clearError(email);
    }
    
    // Password validation
    if (!password.value) {
        showError(password, 'Password is required');
        isValid = false;
    } else if (!validatePassword(password.value)) {
        showError(password, 'Password must be at least 6 characters');
        isValid = false;
    } else {
        clearError(password);
    }
    
    // Confirm password validation
    if (confirmPassword && confirmPassword.value !== password.value) {
        showError(confirmPassword, 'Passwords do not match');
        isValid = false;
    } else if (confirmPassword) {
        clearError(confirmPassword);
    }
    
    return isValid;
}

// Login form validation
function validateLogin() {
    const form = document.getElementById('loginForm');
    if (!form) return true;
    
    const email = document.getElementById('email');
    const password = document.getElementById('password');
    
    let isValid = true;
    
    if (!email.value.trim()) {
        showError(email, 'Email is required');
        isValid = false;
    } else if (!validateEmail(email.value)) {
        showError(email, 'Please enter a valid email');
        isValid = false;
    } else {
        clearError(email);
    }
    
    if (!password.value) {
        showError(password, 'Password is required');
        isValid = false;
    } else {
        clearError(password);
    }
    
    return isValid;
}

// Job posting form validation
function validateJobPost() {
    const form = document.getElementById('jobForm');
    if (!form) return true;
    
    const title = document.getElementById('title');
    const location = document.getElementById('location');
    const description = document.getElementById('description');
    
    let isValid = true;
    
    if (!title.value.trim()) {
        showError(title, 'Job title is required');
        isValid = false;
    } else {
        clearError(title);
    }
    
    if (!location.value.trim()) {
        showError(location, 'Location is required');
        isValid = false;
    } else {
        clearError(location);
    }
    
    if (!description.value.trim()) {
        showError(description, 'Job description is required');
        isValid = false;
    } else {
        clearError(description);
    }
    
    return isValid;
}

// File upload validation
function validateFileUpload(input) {
    const file = input.files[0];
    
    if (!file) {
        showError(input, 'Please select a file');
        return false;
    }
    
    // Check file type
    if (file.type !== 'application/pdf') {
        showError(input, 'Only PDF files are allowed');
        return false;
    }
    
    // Check file size (5MB)
    if (file.size > 5000000) {
        showError(input, 'File size must be less than 5MB');
        return false;
    }
    
    clearError(input);
    return true;
}

// Confirm delete action
function confirmDelete(message) {
    return confirm(message || 'Are you sure you want to delete this item?');
}

// Auto-hide messages
function autoHideMessages() {
    const messages = document.querySelectorAll('.message');
    messages.forEach(message => {
        setTimeout(() => {
            message.style.opacity = '0';
            setTimeout(() => {
                message.remove();
            }, 300);
        }, 5000);
    });
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide messages
    autoHideMessages();
    
    // Add form validation listeners
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            if (!validateRegistration()) {
                e.preventDefault();
            }
        });
    }
    
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            if (!validateLogin()) {
                e.preventDefault();
            }
        });
    }
    
    const jobForm = document.getElementById('jobForm');
    if (jobForm) {
        jobForm.addEventListener('submit', function(e) {
            if (!validateJobPost()) {
                e.preventDefault();
            }
        });
    }
    
    // File upload validation
    const fileInputs = document.querySelectorAll('input[type="file"]');
    fileInputs.forEach(input => {
        input.addEventListener('change', function() {
            validateFileUpload(this);
        });
    });
    
    // Confirm delete buttons
    const deleteButtons = document.querySelectorAll('.btn-danger[onclick*="delete"]');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirmDelete()) {
                e.preventDefault();
            }
        });
    });
});

// Utility functions
function showLoading(element) {
    element.innerHTML = '<div class="loading">Loading...</div>';
}

function hideLoading(element) {
    const loading = element.querySelector('.loading');
    if (loading) {
        loading.remove();
    }
}