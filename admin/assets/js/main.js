/**
 * HRIS Admin Portal - Main JavaScript
 * Handles global functionality and utility functions
 */

// Global App Object
window.HRIS = window.HRIS || {};

// Configuration
HRIS.config = {
    baseUrl: window.location.origin,
    apiEndpoint: '/api',
    version: '1.0.0',
    debug: false
};

// Utility Functions
HRIS.utils = {
    
    /**
     * Format currency values
     */
    formatCurrency: function(amount, currency = 'PHP') {
        if (isNaN(amount)) return '₱0.00';
        
        const number = parseFloat(amount);
        const formatter = new Intl.NumberFormat('en-PH', {
            style: 'currency',
            currency: 'PHP',
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
        
        return formatter.format(number);
    },
    
    /**
     * Format numbers with thousands separator
     */
    formatNumber: function(number, decimals = 0) {
        if (isNaN(number)) return '0';
        
        return parseFloat(number).toLocaleString('en-PH', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals
        });
    },
    
    /**
     * Format dates
     */
    formatDate: function(dateString, format = 'short') {
        if (!dateString) return '';
        
        const date = new Date(dateString);
        const options = {
            short: { year: 'numeric', month: 'short', day: 'numeric' },
            long: { year: 'numeric', month: 'long', day: 'numeric' },
            datetime: { 
                year: 'numeric', 
                month: 'short', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            }
        };
        
        return date.toLocaleDateString('en-PH', options[format] || options.short);
    },
    
    /**
     * Get relative time (e.g., "2 hours ago")
     */
    getRelativeTime: function(dateString) {
        if (!dateString) return '';
        
        const date = new Date(dateString);
        const now = new Date();
        const diffMs = now - date;
        const diffSecs = Math.floor(diffMs / 1000);
        const diffMins = Math.floor(diffSecs / 60);
        const diffHours = Math.floor(diffMins / 60);
        const diffDays = Math.floor(diffHours / 24);
        
        if (diffSecs < 60) return 'Just now';
        if (diffMins < 60) return `${diffMins} minute${diffMins !== 1 ? 's' : ''} ago`;
        if (diffHours < 24) return `${diffHours} hour${diffHours !== 1 ? 's' : ''} ago`;
        if (diffDays < 7) return `${diffDays} day${diffDays !== 1 ? 's' : ''} ago`;
        
        return this.formatDate(dateString);
    },
    
    /**
     * Debounce function execution
     */
    debounce: function(func, wait, immediate) {
        let timeout;
        return function executedFunction() {
            const context = this;
            const args = arguments;
            
            const later = function() {
                timeout = null;
                if (!immediate) func.apply(context, args);
            };
            
            const callNow = immediate && !timeout;
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
            
            if (callNow) func.apply(context, args);
        };
    },
    
    /**
     * Generate random ID
     */
    generateId: function(prefix = 'id') {
        return prefix + '_' + Math.random().toString(36).substr(2, 9);
    },
    
    /**
     * Show toast notification
     */
    showToast: function(message, type = 'info', duration = 5000) {
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.innerHTML = `
            <div class="toast-content">
                <i class="toast-icon fas ${this.getToastIcon(type)}"></i>
                <span class="toast-message">${message}</span>
                <button class="toast-close" onclick="this.parentElement.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        
        // Create toast container if it doesn't exist
        let container = document.getElementById('toast-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toast-container';
            container.className = 'toast-container';
            document.body.appendChild(container);
        }
        
        container.appendChild(toast);
        
        // Auto remove after duration
        setTimeout(() => {
            if (toast.parentElement) {
                toast.classList.add('toast-fade-out');
                setTimeout(() => toast.remove(), 300);
            }
        }, duration);
        
        // Animate in
        setTimeout(() => toast.classList.add('toast-show'), 100);
    },
    
    /**
     * Get toast icon based on type
     */
    getToastIcon: function(type) {
        const icons = {
            success: 'fa-check-circle',
            error: 'fa-exclamation-circle',
            warning: 'fa-exclamation-triangle',
            info: 'fa-info-circle'
        };
        return icons[type] || icons.info;
    },
    
    /**
     * Confirm dialog
     */
    confirm: function(message, callback, options = {}) {
        const defaults = {
            title: 'Confirm Action',
            confirmText: 'Confirm',
            cancelText: 'Cancel',
            type: 'warning'
        };
        
        const settings = Object.assign(defaults, options);
        
        const modal = document.createElement('div');
        modal.className = 'modal modal-confirm';
        modal.innerHTML = `
            <div class="modal-backdrop"></div>
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">${settings.title}</h5>
                    </div>
                    <div class="modal-body">
                        <div class="confirm-icon confirm-${settings.type}">
                            <i class="fas ${this.getToastIcon(settings.type)}"></i>
                        </div>
                        <p>${message}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-action="cancel">
                            ${settings.cancelText}
                        </button>
                        <button type="button" class="btn btn-${settings.type === 'warning' ? 'danger' : 'primary'}" data-action="confirm">
                            ${settings.confirmText}
                        </button>
                    </div>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        
        // Handle button clicks
        modal.addEventListener('click', function(e) {
            const action = e.target.getAttribute('data-action');
            if (action === 'confirm') {
                callback(true);
                modal.remove();
            } else if (action === 'cancel' || e.target.classList.contains('modal-backdrop')) {
                callback(false);
                modal.remove();
            }
        });
        
        // Show modal
        setTimeout(() => modal.classList.add('show'), 100);
    },
    
    /**
     * Validate Philippine mobile number
     */
    isValidMobileNumber: function(number) {
        const mobileRegex = /^(\+639|639|09)\d{9}$/;
        return mobileRegex.test(number.replace(/\s|-/g, ''));
    },
    
    /**
     * Validate email address
     */
    isValidEmail: function(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    },
    
    /**
     * Format mobile number
     */
    formatMobileNumber: function(number) {
        const clean = number.replace(/\D/g, '');
        
        if (clean.startsWith('639')) {
            return `+${clean}`;
        } else if (clean.startsWith('09')) {
            return `+63${clean.substring(1)}`;
        }
        
        return number;
    },
    
    /**
     * Calculate age from birthdate
     */
    calculateAge: function(birthdate) {
        const birth = new Date(birthdate);
        const today = new Date();
        let age = today.getFullYear() - birth.getFullYear();
        const monthDiff = today.getMonth() - birth.getMonth();
        
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
            age--;
        }
        
        return age;
    }
};

// Loading States
HRIS.loading = {
    
    /**
     * Show loading spinner
     */
    show: function(element, message = 'Loading...') {
        if (typeof element === 'string') {
            element = document.querySelector(element);
        }
        
        if (!element) return;
        
        const overlay = document.createElement('div');
        overlay.className = 'loading-overlay';
        overlay.innerHTML = `
            <div class="loading-spinner">
                <div class="spinner"></div>
                <p class="loading-message">${message}</p>
            </div>
        `;
        
        element.style.position = 'relative';
        element.appendChild(overlay);
        
        return overlay;
    },
    
    /**
     * Hide loading spinner
     */
    hide: function(element) {
        if (typeof element === 'string') {
            element = document.querySelector(element);
        }
        
        if (!element) return;
        
        const overlay = element.querySelector('.loading-overlay');
        if (overlay) {
            overlay.remove();
        }
    }
};

// HTTP Request Handler
HRIS.http = {
    
    /**
     * Make AJAX request
     */
    request: function(url, options = {}) {
        const defaults = {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin'
        };
        
        const config = Object.assign(defaults, options);
        
        // Add CSRF token if available
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (csrfToken) {
            config.headers['X-CSRF-TOKEN'] = csrfToken.getAttribute('content');
        }
        
        return fetch(url, config)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .catch(error => {
                console.error('HTTP Request Error:', error);
                throw error;
            });
    },
    
    /**
     * GET request
     */
    get: function(url, params = {}) {
        const urlParams = new URLSearchParams(params);
        const fullUrl = url + (Object.keys(params).length ? '?' + urlParams : '');
        
        return this.request(fullUrl);
    },
    
    /**
     * POST request
     */
    post: function(url, data = {}) {
        return this.request(url, {
            method: 'POST',
            body: JSON.stringify(data)
        });
    },
    
    /**
     * PUT request
     */
    put: function(url, data = {}) {
        return this.request(url, {
            method: 'PUT',
            body: JSON.stringify(data)
        });
    },
    
    /**
     * DELETE request
     */
    delete: function(url) {
        return this.request(url, {
            method: 'DELETE'
        });
    }
};

// Form Validation
HRIS.validation = {
    
    /**
     * Validate form
     */
    validateForm: function(form) {
        if (typeof form === 'string') {
            form = document.querySelector(form);
        }
        
        if (!form) return false;
        
        let isValid = true;
        const inputs = form.querySelectorAll('[data-validate]');
        
        inputs.forEach(input => {
            const rules = input.getAttribute('data-validate').split('|');
            const value = input.value.trim();
            const fieldName = input.getAttribute('data-field-name') || input.name || 'Field';
            
            // Clear previous validation
            this.clearValidation(input);
            
            // Check each rule
            rules.forEach(rule => {
                if (!isValid) return;
                
                const [ruleName, ruleValue] = rule.split(':');
                
                if (!this.validateRule(value, ruleName, ruleValue, fieldName)) {
                    this.showValidationError(input, this.getErrorMessage(ruleName, fieldName, ruleValue));
                    isValid = false;
                }
            });
        });
        
        return isValid;
    },
    
    /**
     * Validate individual rule
     */
    validateRule: function(value, rule, ruleValue, fieldName) {
        switch (rule) {
            case 'required':
                return value !== '';
                
            case 'email':
                return value === '' || HRIS.utils.isValidEmail(value);
                
            case 'mobile':
                return value === '' || HRIS.utils.isValidMobileNumber(value);
                
            case 'min':
                return value.length >= parseInt(ruleValue);
                
            case 'max':
                return value.length <= parseInt(ruleValue);
                
            case 'numeric':
                return value === '' || /^\d+$/.test(value);
                
            case 'decimal':
                return value === '' || /^\d+(\.\d+)?$/.test(value);
                
            default:
                return true;
        }
    },
    
    /**
     * Get error message for rule
     */
    getErrorMessage: function(rule, fieldName, ruleValue) {
        const messages = {
            required: `${fieldName} is required.`,
            email: `Please enter a valid email address.`,
            mobile: `Please enter a valid mobile number.`,
            min: `${fieldName} must be at least ${ruleValue} characters.`,
            max: `${fieldName} must not exceed ${ruleValue} characters.`,
            numeric: `${fieldName} must be a number.`,
            decimal: `${fieldName} must be a valid decimal number.`
        };
        
        return messages[rule] || `${fieldName} is invalid.`;
    },
    
    /**
     * Show validation error
     */
    showValidationError: function(input, message) {
        input.classList.add('is-invalid');
        
        let feedback = input.parentElement.querySelector('.invalid-feedback');
        if (!feedback) {
            feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            input.parentElement.appendChild(feedback);
        }
        
        feedback.textContent = message;
    },
    
    /**
     * Clear validation
     */
    clearValidation: function(input) {
        input.classList.remove('is-invalid', 'is-valid');
        const feedback = input.parentElement.querySelector('.invalid-feedback');
        if (feedback) {
            feedback.remove();
        }
    }
};

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    
    // Initialize tooltips
    const tooltipElements = document.querySelectorAll('[data-tooltip]');
    tooltipElements.forEach(element => {
        element.addEventListener('mouseenter', function() {
            HRIS.ui.showTooltip(this, this.getAttribute('data-tooltip'));
        });
        
        element.addEventListener('mouseleave', function() {
            HRIS.ui.hideTooltip();
        });
    });
    
    // Auto-format currency inputs
    const currencyInputs = document.querySelectorAll('[data-format="currency"]');
    currencyInputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value) {
                const value = parseFloat(this.value.replace(/[^\d.]/g, ''));
                if (!isNaN(value)) {
                    this.value = HRIS.utils.formatCurrency(value);
                }
            }
        });
    });
    
    // Auto-format number inputs
    const numberInputs = document.querySelectorAll('[data-format="number"]');
    numberInputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value) {
                const value = parseFloat(this.value.replace(/[^\d.]/g, ''));
                if (!isNaN(value)) {
                    const decimals = this.getAttribute('data-decimals') || 0;
                    this.value = HRIS.utils.formatNumber(value, parseInt(decimals));
                }
            }
        });
    });
    
    // Auto-format mobile number inputs
    const mobileInputs = document.querySelectorAll('[data-format="mobile"]');
    mobileInputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value) {
                this.value = HRIS.utils.formatMobileNumber(this.value);
            }
        });
    });
    
    // Initialize form validation
    const forms = document.querySelectorAll('[data-validate-form]');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (HRIS.validation.validateForm(this)) {
                // Form is valid, submit normally
                this.submit();
            }
        });
    });
    
    // Update relative times
    const timeElements = document.querySelectorAll('[data-time]');
    if (timeElements.length > 0) {
        setInterval(() => {
            timeElements.forEach(element => {
                const time = element.getAttribute('data-time');
                element.textContent = HRIS.utils.getRelativeTime(time);
            });
        }, 60000); // Update every minute
    }
    
    console.log('HRIS Admin Portal v' + HRIS.config.version + ' initialized');
});

// UI Components
HRIS.ui = {
    
    /**
     * Show tooltip
     */
    showTooltip: function(element, text) {
        const tooltip = document.createElement('div');
        tooltip.className = 'tooltip';
        tooltip.textContent = text;
        document.body.appendChild(tooltip);
        
        const rect = element.getBoundingClientRect();
        tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
        tooltip.style.top = rect.top - tooltip.offsetHeight - 8 + 'px';
        
        setTimeout(() => tooltip.classList.add('show'), 100);
    },
    
    /**
     * Hide tooltip
     */
    hideTooltip: function() {
        const tooltip = document.querySelector('.tooltip');
        if (tooltip) {
            tooltip.remove();
        }
    }
};

// Export to global scope
window.HRIS = HRIS;