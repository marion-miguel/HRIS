/**
 * HRIS Employee Portal Main JavaScript File
 *
 * This file contains the core JavaScript functionality for the employee portal
 * including common utilities, AJAX functions, and shared behaviors.
 *
 * @version 1.0
 * @author HRIS Development Team
 */

// Wait for the DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    // Simple helper for elements
    window.$qs = function(sel, ctx) { return (ctx || document).querySelector(sel); };
    window.$qsa = function(sel, ctx) { return (ctx || document).querySelectorAll(sel); };
    
    // Initialize all components and functionality
    initializeDropdowns();
    initializeAlerts();
    initializeModals();
    initializeFormValidation();
    initializeTooltips();
    setupAjaxHeaders();
    handleForms();
});

/**
 * Initialize dropdown menus throughout the portal
 */
function initializeDropdowns() {
    const dropdowns = document.querySelectorAll('.dropdown');
    
    dropdowns.forEach(dropdown => {
        const toggle = dropdown.querySelector('.dropdown-toggle');
        const menu = dropdown.querySelector('.dropdown-menu');
        
        if (toggle && menu) {
            // Toggle dropdown on click
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                menu.classList.toggle('show');
            });
            
            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!dropdown.contains(e.target)) {
                    menu.classList.remove('show');
                }
            });
        }
    });
}

/**
 * Initialize dismissible alerts
 */
function initializeAlerts() {
    const alerts = document.querySelectorAll('.alert');
    
    alerts.forEach(alert => {
        const closeBtn = alert.querySelector('.close');
        
        if (closeBtn) {
            closeBtn.addEventListener('click', function() {
                alert.classList.add('fade-out');
                
                // Remove alert after animation completes
                setTimeout(() => {
                    alert.remove();
                }, 300);
            });
            
            // Auto-close alerts after 5 seconds if they have auto-close attribute
            if (alert.hasAttribute('data-auto-close')) {
                setTimeout(() => {
                    closeBtn.click();
                }, 5000);
            }
        }
    });
}

/**
 * Initialize modals
 */
function initializeModals() {
    // Modal triggers
    const modalTriggers = document.querySelectorAll('[data-toggle="modal"]');
    
    modalTriggers.forEach(trigger => {
        const targetId = trigger.getAttribute('data-target');
        const modal = document.querySelector(targetId);
        
        if (modal) {
            const closeButtons = modal.querySelectorAll('[data-dismiss="modal"]');
            const modalOverlay = modal.querySelector('.modal-overlay');
            
            // Open modal when trigger is clicked
            trigger.addEventListener('click', function(e) {
                e.preventDefault();
                modal.classList.add('show');
                document.body.classList.add('modal-open');
            });
            
            // Close modal when close button is clicked
            closeButtons.forEach(button => {
                button.addEventListener('click', function() {
                    modal.classList.remove('show');
                    document.body.classList.remove('modal-open');
                });
            });
            
            // Close modal when overlay is clicked
            if (modalOverlay) {
                modalOverlay.addEventListener('click', function() {
                    modal.classList.remove('show');
                    document.body.classList.remove('modal-open');
                });
            }
            
            // Close modal with ESC key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && modal.classList.contains('show')) {
                    modal.classList.remove('show');
                    document.body.classList.remove('modal-open');
                }
            });
        }
    });
}

/**
 * Initialize form validation
 */
function initializeFormValidation() {
    const forms = document.querySelectorAll('.needs-validation');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
                
                // Find first invalid field and focus it
                const invalidField = form.querySelector(':invalid');
                if (invalidField) {
                    invalidField.focus();
                    
                    // Scroll to invalid field if needed
                    const rect = invalidField.getBoundingClientRect();
                    if (rect.top < 0 || rect.bottom > window.innerHeight) {
                        invalidField.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    }
                }
            }
            
            form.classList.add('was-validated');
        }, false);
        
        // Custom validation messages
        const inputs = form.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            // Show validation messages on blur
            input.addEventListener('blur', function() {
                validateField(input);
            });
            
            // Remove validation message when user starts typing
            input.addEventListener('input', function() {
                input.classList.remove('is-invalid');
                input.classList.remove('is-valid');
            });
        });
    });
}

/**
 * Validate a single form field
 * 
 * @param {HTMLElement} field - The field to validate
 * @returns {boolean} - Whether the field is valid
 */
function validateField(field) {
    // Skip validation for disabled or readonly fields
    if (field.disabled || field.readOnly) {
        return true;
    }
    
    let isValid = field.checkValidity();
    
    // Custom validation based on data attributes
    if (isValid && field.hasAttribute('data-min-length')) {
        const minLength = parseInt(field.getAttribute('data-min-length'), 10);
        isValid = field.value.length >= minLength;
        
        if (!isValid) {
            const feedback = field.parentNode.querySelector('.invalid-feedback');
            if (feedback) {
                feedback.textContent = `This field must be at least ${minLength} characters long.`;
            }
        }
    }
    
    // Password strength validation
    if (isValid && field.getAttribute('type') === 'password' && field.hasAttribute('data-password-strength')) {
        isValid = validatePasswordStrength(field);
    }
    
    // Date validation
    if (isValid && field.getAttribute('type') === 'date' && field.hasAttribute('data-min-date')) {
        isValid = validateDate(field);
    }
    
    // Email validation (using a more comprehensive regex than the default HTML5 validation)
    if (isValid && field.getAttribute('type') === 'email') {
        const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        isValid = emailRegex.test(field.value);
    }
    
    // Update field classes based on validation result
    if (!isValid) {
        field.classList.add('is-invalid');
        field.classList.remove('is-valid');
    } else if (field.value.length > 0) {
        field.classList.add('is-valid');
        field.classList.remove('is-invalid');
    }
    
    return isValid;
}

/**
 * Validate password strength
 * 
 * @param {HTMLElement} field - The password field
 * @returns {boolean} - Whether the password meets strength requirements
 */
function validatePasswordStrength(field) {
    const password = field.value;
    const minLength = 8;
    
    // Basic password strength check
    const hasLowercase = /[a-z]/.test(password);
    const hasUppercase = /[A-Z]/.test(password);
    const hasNumbers = /\d/.test(password);
    const hasSpecial = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password);
    
    const isStrong = password.length >= minLength && 
                    hasLowercase && 
                    hasUppercase && 
                    hasNumbers && 
                    hasSpecial;
    
    if (!isStrong) {
        const feedback = field.parentNode.querySelector('.invalid-feedback');
        if (feedback) {
            feedback.innerHTML = `Password must be at least ${minLength} characters long and include:<br>
                                - Lowercase letter<br>
                                - Uppercase letter<br>
                                - Number<br>
                                - Special character`;
        }
    }
    
    return isStrong;
}

/**
 * Validate date fields
 * 
 * @param {HTMLElement} field - The date field
 * @returns {boolean} - Whether the date is valid
 */
function validateDate(field) {
    const dateValue = new Date(field.value);
    let isValid = true;
    
    // Check min date
    if (field.hasAttribute('data-min-date')) {
        const minDate = new Date(field.getAttribute('data-min-date'));
        isValid = dateValue >= minDate;
        
        if (!isValid) {
            const feedback = field.parentNode.querySelector('.invalid-feedback');
            if (feedback) {
                const formattedMinDate = minDate.toLocaleDateString();
                feedback.textContent = `Date must be on or after ${formattedMinDate}`;
            }
        }
    }
    
    // Check max date
    if (isValid && field.hasAttribute('data-max-date')) {
        const maxDate = new Date(field.getAttribute('data-max-date'));
        isValid = dateValue <= maxDate;
        
        if (!isValid) {
            const feedback = field.parentNode.querySelector('.invalid-feedback');
            if (feedback) {
                const formattedMaxDate = maxDate.toLocaleDateString();
                feedback.textContent = `Date must be on or before ${formattedMaxDate}`;
            }
        }
    }
    
    return isValid;
}

/**
 * Initialize tooltips
 */
function initializeTooltips() {
    const tooltipElements = document.querySelectorAll('[data-tooltip]');
    
    tooltipElements.forEach(element => {
        const tooltipText = element.getAttribute('data-tooltip');
        const tooltipPosition = element.getAttribute('data-tooltip-position') || 'top';
        
        // Create tooltip element
        const tooltip = document.createElement('div');
        tooltip.className = `tooltip tooltip-${tooltipPosition}`;
        tooltip.textContent = tooltipText;
        
        // Add tooltip to element
        element.appendChild(tooltip);
        
        // Show/hide tooltip on hover
        element.addEventListener('mouseenter', function() {
            tooltip.classList.add('show');
        });
        
        element.addEventListener('mouseleave', function() {
            tooltip.classList.remove('show');
        });
    });
}

/**
 * Setup AJAX request headers for CSRF protection
 */
function setupAjaxHeaders() {
    // Add CSRF token to all AJAX requests if it exists
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    
    if (csrfToken) {
        // Setup headers for fetch API
        window.fetchWithCsrf = function(url, options = {}) {
            const defaultOptions = {
                headers: {
                    'X-CSRF-Token': csrfToken.content,
                    'Content-Type': 'application/json'
                }
            };
            
            // Merge default options with provided options
            const mergedOptions = {
                ...defaultOptions,
                ...options,
                headers: {
                    ...defaultOptions.headers,
                    ...(options.headers || {})
                }
            };
            
            return fetch(url, mergedOptions);
        };
    }
}

/**
 * Handle form submissions with AJAX
 */
function handleForms() {
const ajaxForms = document.querySelectorAll('form[data-ajax="true"]');
    
    ajaxForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate form
            if (!form.checkValidity()) {
                form.classList.add('was-validated');
                
                // Find first invalid field and focus it
                const invalidField = form.querySelector(':invalid');
                if (invalidField) {
                    invalidField.focus();
                }
                
                return;
            }
            
            // Show loading indicator
            const submitBtn = form.querySelector('[type="submit"]');
            const originalBtnText = submitBtn ? submitBtn.innerHTML : '';
            
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            }
            
            // Get form data
            const formData = new FormData(form);
            const url = form.action;
            const method = form.method.toUpperCase() || 'POST';
            
            // Determine content type and body based on form attributes
            let fetchOptions = {
                method: method,
                headers: {}
            };
            
            // Add CSRF token if available
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (csrfToken) {
                fetchOptions.headers['X-CSRF-Token'] = csrfToken.content;
            }
            
            // Use JSON format if specified, otherwise use FormData
            if (form.getAttribute('data-json') === 'true') {
                const jsonData = {};
                formData.forEach((value, key) => {
                    jsonData[key] = value;
                });
                
                fetchOptions.headers['Content-Type'] = 'application/json';
                fetchOptions.body = JSON.stringify(jsonData);
            } else {
                fetchOptions.body = formData;
            }
            
            // Send request
            fetch(url, fetchOptions)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    // Handle success response
                    if (data.success) {
                        // Show success message if provided
                        if (data.message) {
                            showNotification(data.message, 'success');
                        }
                        
                        // Redirect if redirect URL is provided
                        if (data.redirectUrl) {
                            window.location.href = data.redirectUrl;
                            return;
                        }
                        
                        // Reset form if specified
                        if (form.getAttribute('data-reset-on-success') === 'true') {
                            form.reset();
                            form.classList.remove('was-validated');
                        }
                        
                        // Call custom success callback if specified
                        const successCallback = form.getAttribute('data-success-callback');
                        if (successCallback && typeof window[successCallback] === 'function') {
                            window[successCallback](data);
                        }
                    } else {
                        // Show error message
                        if (data.message) {
                            showNotification(data.message, 'error');
                        }
                        
                        // Show field-specific errors if provided
                        if (data.errors) {
                            for (const [field, errorMsg] of Object.entries(data.errors)) {
                                const fieldElement = form.querySelector(`[name="${field}"]`);
                                if (fieldElement) {
                                    fieldElement.classList.add('is-invalid');
                                    
                                    // Create or update error message
                                    let feedbackElement = form.querySelector(`[data-error-for="${field}"]`);
                                    if (!feedbackElement) {
                                        feedbackElement = document.createElement('div');
                                        feedbackElement.className = 'invalid-feedback';
                                        feedbackElement.setAttribute('data-error-for', field);
                                        fieldElement.parentNode.appendChild(feedbackElement);
                                    }
                                    
                                    feedbackElement.textContent = errorMsg;
                                }
                            }
                        }
                    }
                })
                .catch(error => {
                    // Show error notification
                    showNotification('An error occurred while processing your request. Please try again.', 'error');
                    console.error('Form submission error:', error);
                })
                .finally(() => {
                    // Reset submit button
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalBtnText;
                    }
                });
        });
    });
}

/**
 * Display a notification message to the user
 * 
 * @param {string} message - The message to display
 * @param {string} type - The notification type (success, error, warning, info)
 * @param {number} duration - How long to show the notification in ms (default 5000)
 */
function showNotification(message, type = 'info', duration = 5000) {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    
    // Add icon based on notification type
    let icon = '';
    switch (type) {
        case 'success':
            icon = '<i class="fas fa-check-circle"></i>';
            break;
        case 'error':
            icon = '<i class="fas fa-times-circle"></i>';
            break;
        case 'warning':
            icon = '<i class="fas fa-exclamation-triangle"></i>';
            break;
        case 'info':
        default:
            icon = '<i class="fas fa-info-circle"></i>';
            break;
    }
    
    // Set notification content
    notification.innerHTML = `
        <div class="notification-icon">${icon}</div>
        <div class="notification-content">${message}</div>
        <button class="notification-close"><i class="fas fa-times"></i></button>
    `;
    
    // Add to notifications container or create one if it doesn't exist
    let notificationsContainer = document.querySelector('.notifications-container');
    if (!notificationsContainer) {
        notificationsContainer = document.createElement('div');
        notificationsContainer.className = 'notifications-container';
        document.body.appendChild(notificationsContainer);
    }
    
    notificationsContainer.appendChild(notification);
    
    // Show notification with animation
    setTimeout(() => {
        notification.classList.add('show');
    }, 10);
    
    // Close notification when close button is clicked
    const closeBtn = notification.querySelector('.notification-close');
    if (closeBtn) {
        closeBtn.addEventListener('click', () => {
            closeNotification(notification);
        });
    }
    
    // Auto-close after duration
    if (duration > 0) {
        setTimeout(() => {
            closeNotification(notification);
        }, duration);
    }
}

/**
 * Close a notification with animation
 * 
 * @param {HTMLElement} notification - The notification element to close
 */
function closeNotification(notification) {
    notification.classList.remove('show');
    notification.classList.add('hiding');
    
    // Remove from DOM after animation completes
    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
            
            // Remove container if no more notifications
            const container = document.querySelector('.notifications-container');
            if (container && !container.hasChildNodes()) {
                container.parentNode.removeChild(container);
            }
        }
    }, 300);
}

/**
 * Format a date string to a readable format
 * 
 * @param {string|Date} dateInput - The date to format
 * @param {string} format - The format to use (default: 'full')
 * @returns {string} - The formatted date
 */
function formatDate(dateInput, format = 'full') {
    const date = new Date(dateInput);
    
    // Check if date is valid
    if (isNaN(date.getTime())) {
        return 'Invalid Date';
    }
    
    // Format options
    const options = {
        full: { year: 'numeric', month: 'long', day: 'numeric' },
        short: { year: 'numeric', month: 'short', day: 'numeric' },
        time: { hour: '2-digit', minute: '2-digit' },
        datetime: { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' }
    };
    
    return date.toLocaleDateString('en-US', options[format] || options.full);
}

/**
 * Format a number as currency (Philippine Peso)
 * 
 * @param {number} amount - The amount to format
 * @returns {string} - The formatted amount
 */
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP'
    }).format(amount);
}

/**
 * Format a number with commas as thousands separators
 * 
 * @param {number} number - The number to format
 * @returns {string} - The formatted number
 */
function formatNumber(number) {
    return new Intl.NumberFormat('en-US').format(number);
}

/**
 * Add days to a date
 * 
 * @param {Date} date - The starting date
 * @param {number} days - Number of days to add
 * @returns {Date} - The resulting date
 */
function addDays(date, days) {
    const result = new Date(date);
    result.setDate(result.getDate() + days);
    return result;
}

/**
 * Calculate the difference in days between two dates
 * 
 * @param {Date} date1 - First date
 * @param {Date} date2 - Second date
 * @returns {number} - Difference in days
 */
function daysBetween(date1, date2) {
    const oneDay = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
    const firstDate = new Date(date1);
    const secondDate = new Date(date2);
    
    // Set both dates to noon to avoid DST issues
    firstDate.setHours(12, 0, 0, 0);
    secondDate.setHours(12, 0, 0, 0);
    
    // Calculate difference in days
    return Math.round(Math.abs((firstDate - secondDate) / oneDay));
}

/**
 * Check if a date is a weekend (Saturday or Sunday)
 * 
 * @param {Date} date - The date to check
 * @returns {boolean} - True if date is a weekend
 */
function isWeekend(date) {
    const day = new Date(date).getDay();
    return day === 0 || day === 6; // 0 = Sunday, 6 = Saturday
}

/**
 * Convert 24-hour time format to 12-hour format
 * 
 * @param {string} time24 - Time in 24-hour format (HH:MM)
 * @returns {string} - Time in 12-hour format (HH:MM AM/PM)
 */
function convertTo12Hour(time24) {
    if (!time24 || time24.length !== 5) {
        return '';
    }
    
    const [hourStr, minute] = time24.split(':');
    const hour = parseInt(hourStr, 10);
    
    if (isNaN(hour) || hour > 23) {
        return '';
    }
    
    const period = hour >= 12 ? 'PM' : 'AM';
    const hour12 = hour === 0 ? 12 : hour > 12 ? hour - 12 : hour;
    
    return `${hour12}:${minute} ${period}`;
}

/**
 * Debounce function to limit how often a function can be called
 * 
 * @param {Function} func - The function to debounce
 * @param {number} wait - The debounce time in milliseconds
 * @returns {Function} - The debounced function
 */
function debounce(func, wait) {
    let timeout;
    
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}