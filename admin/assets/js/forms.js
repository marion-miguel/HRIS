/**
 * HRIS Admin Portal - Forms JavaScript
 * Handles form validations, submissions, and dynamic form behaviors
 */

(function() {
    'use strict';
    
    // Form configuration
    const FORM_CONFIG = {
        validationDelay: 300,
        autoSaveDelay: 2000,
        maxFileSize: 10 * 1024 * 1024, // 10MB
        allowedFileTypes: ['.pdf', '.doc', '.docx', '.jpg', '.jpeg', '.png', '.xlsx', '.xls']
    };
    
    // Form validation rules
    const VALIDATION_RULES = {
        required: (value) => value.trim() !== '',
        email: (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value),
        mobile: (value) => /^(\+639|639|09)\d{9}$/.test(value.replace(/\s|-/g, '')),
        numeric: (value) => /^\d+$/.test(value),
        decimal: (value) => /^\d+(\.\d+)?$/.test(value),
        minLength: (value, min) => value.length >= parseInt(min),
        maxLength: (value, max) => value.length <= parseInt(max),
        min: (value, min) => parseFloat(value) >= parseFloat(min),
        max: (value, max) => parseFloat(value) <= parseFloat(max),
        date: (value) => !isNaN(Date.parse(value)),
        url: (value) => {
            try {
                new URL(value);
                return true;
            } catch {
                return false;
            }
        }
    };
    
    // Error messages
    const ERROR_MESSAGES = {
        required: 'This field is required',
        email: 'Please enter a valid email address',
        mobile: 'Please enter a valid Philippine mobile number',
        numeric: 'Please enter a valid number',
        decimal: 'Please enter a valid decimal number',
        minLength: 'Must be at least {min} characters long',
        maxLength: 'Must not exceed {max} characters',
        min: 'Value must be at least {min}',
        max: 'Value must not exceed {max}',
        date: 'Please enter a valid date',
        url: 'Please enter a valid URL'
    };
    
    // Main Forms object
    window.HRISForms = {
        
        /**
         * Initialize form handling
         */
        init: function() {
            this.setupValidation();
            this.setupDynamicForms();
            this.setupFileUploads();
            this.setupMultiStepForms();
            this.setupAutoSave();
            this.setupFormDependencies();
            
            console.log('HRIS Forms initialized');
        },
        
        /**
         * Setup form validation
         */
        setupValidation: function() {
            // Real-time validation
            document.addEventListener('input', this.debounce((e) => {
                if (e.target.hasAttribute('data-validate')) {
                    this.validateField(e.target);
                }
            }, FORM_CONFIG.validationDelay));
            
            // Validation on blur
            document.addEventListener('blur', (e) => {
                if (e.target.hasAttribute('data-validate')) {
                    this.validateField(e.target);
                }
            }, true);
            
            // Form submission validation
            document.addEventListener('submit', (e) => {
                if (e.target.hasAttribute('data-validate-form')) {
                    if (!this.validateForm(e.target)) {
                        e.preventDefault();
                        this.focusFirstError(e.target);
                    }
                }
            });
        },
        
        /**
         * Validate individual field
         */
        validateField: function(field) {
            const rules = field.getAttribute('data-validate').split('|');
            const value = field.value.trim();
            const fieldName = field.getAttribute('data-field-name') || field.name || 'Field';
            
            // Clear previous validation state
            this.clearFieldValidation(field);
            
            // Check each rule
            for (let rule of rules) {
                const [ruleName, ruleValue] = rule.split(':');
                
                if (!this.validateRule(value, ruleName, ruleValue)) {
                    const message = this.getErrorMessage(ruleName, fieldName, ruleValue);
                    this.showFieldError(field, message);
                    return false;
                }
            }
            
            // Field is valid
            this.showFieldSuccess(field);
            return true;
        },
        
        /**
         * Validate a single rule
         */
        validateRule: function(value, rule, ruleValue) {
            // Skip validation for empty optional fields
            if (value === '' && rule !== 'required') {
                return true;
            }
            
            if (VALIDATION_RULES[rule]) {
                return VALIDATION_RULES[rule](value, ruleValue);
            }
            
            return true;
        },
        
        /**
         * Get error message for rule
         */
        getErrorMessage: function(rule, fieldName, ruleValue) {
            let message = ERROR_MESSAGES[rule] || 'Invalid value';
            
            // Replace placeholders
            message = message.replace('{field}', fieldName);
            message = message.replace('{min}', ruleValue);
            message = message.replace('{max}', ruleValue);
            
            return message;
        },
        
        /**
         * Show field error
         */
        showFieldError: function(field, message) {
            field.classList.remove('is-valid');
            field.classList.add('is-invalid');
            
            let feedback = field.parentElement.querySelector('.invalid-feedback');
            if (!feedback) {
                feedback = document.createElement('div');
                feedback.className = 'invalid-feedback';
                field.parentElement.appendChild(feedback);
            }
            
            feedback.textContent = message;
        },
        
        /**
         * Show field success
         */
        showFieldSuccess: function(field) {
            field.classList.remove('is-invalid');
            field.classList.add('is-valid');
            
            const feedback = field.parentElement.querySelector('.invalid-feedback');
            if (feedback) {
                feedback.remove();
            }
        },
        
        /**
         * Clear field validation
         */
        clearFieldValidation: function(field) {
            field.classList.remove('is-invalid', 'is-valid');
            
            const feedback = field.parentElement.querySelector('.invalid-feedback');
            if (feedback) {
                feedback.remove();
            }
        },
        
        /**
         * Validate entire form
         */
        validateForm: function(form) {
            const fields = form.querySelectorAll('[data-validate]');
            let isValid = true;
            const errors = [];
            
            fields.forEach(field => {
                if (!this.validateField(field)) {
                    isValid = false;
                    const fieldName = field.getAttribute('data-field-name') || field.name;
                    const errorMessage = field.parentElement.querySelector('.invalid-feedback')?.textContent;
                    errors.push(`${fieldName}: ${errorMessage}`);
                }
            });
            
            // Show validation summary if there are errors
            if (!isValid) {
                this.showValidationSummary(form, errors);
            } else {
                this.hideValidationSummary(form);
            }
            
            return isValid;
        },
        
        /**
         * Show validation summary
         */
        showValidationSummary: function(form, errors) {
            let summary = form.querySelector('.validation-summary');
            
            if (!summary) {
                summary = document.createElement('div');
                summary.className = 'validation-summary alert alert-danger';
                form.insertBefore(summary, form.firstChild);
            }
            
            summary.innerHTML = `
                <div class="validation-summary-title">
                    <i class="fas fa-exclamation-triangle"></i>
                    Please correct the following errors:
                </div>
                <ul class="validation-summary-list">
                    ${errors.map(error => `<li>${error}</li>`).join('')}
                </ul>
            `;
            
            summary.scrollIntoView({ behavior: 'smooth', block: 'center' });
        },
        
        /**
         * Hide validation summary
         */
        hideValidationSummary: function(form) {
            const summary = form.querySelector('.validation-summary');
            if (summary) {
                summary.remove();
            }
        },
        
        /**
         * Focus first error field
         */
        focusFirstError: function(form) {
            const firstError = form.querySelector('.is-invalid');
            if (firstError) {
                firstError.focus();
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        },
        
        /**
         * Setup dynamic form behaviors
         */
        setupDynamicForms: function() {
            // Dynamic field additions
            document.addEventListener('click', (e) => {
                if (e.target.matches('[data-add-field]')) {
                    this.addDynamicField(e.target);
                }
                
                if (e.target.matches('[data-remove-field]')) {
                    this.removeDynamicField(e.target);
                }
            });
            
            // Conditional field display
            document.addEventListener('change', (e) => {
                if (e.target.hasAttribute('data-toggle-fields')) {
                    this.toggleConditionalFields(e.target);
                }
            });
        },
        
        /**
         * Add dynamic field
         */
        addDynamicField: function(button) {
            const template = button.getAttribute('data-add-field');
            const container = document.querySelector(template + '-container');
            const templateElement = document.querySelector(template);
            
            if (!container || !templateElement) return;
            
            const clone = templateElement.cloneNode(true);
            clone.style.display = 'block';
            
            // Update field names and IDs
            const index = container.children.length;
            clone.innerHTML = clone.innerHTML.replace(/\[__INDEX__\]/g, `[${index}]`);
            clone.innerHTML = clone.innerHTML.replace(/__INDEX__/g, index);
            
            container.appendChild(clone);
            
            // Initialize any plugins for new fields
            this.initializeNewFields(clone);
        },
        
        /**
         * Remove dynamic field
         */
        removeDynamicField: function(button) {
            const fieldRow = button.closest('.dynamic-field-row');
            if (fieldRow) {
                fieldRow.remove();
                this.reindexDynamicFields(button.closest('.dynamic-fields-container'));
            }
        },
        
        /**
         * Reindex dynamic fields after removal
         */
        reindexDynamicFields: function(container) {
            const rows = container.querySelectorAll('.dynamic-field-row');
            
            rows.forEach((row, index) => {
                // Update field names and IDs
                row.innerHTML = row.innerHTML.replace(/\[\d+\]/g, `[${index}]`);
                row.innerHTML = row.innerHTML.replace(/(_)\d+(_)/g, `_${index}_`);
            });
        },
        
        /**
         * Toggle conditional fields
         */
        toggleConditionalFields: function(trigger) {
            const toggleConfig = trigger.getAttribute('data-toggle-fields');
            const conditions = JSON.parse(toggleConfig);
            
            Object.keys(conditions).forEach(value => {
                const fieldsToShow = conditions[value];
                const shouldShow = trigger.value === value;
                
                fieldsToShow.forEach(fieldSelector => {
                    const field = document.querySelector(fieldSelector);
                    if (field) {
                        field.style.display = shouldShow ? 'block' : 'none';
                        
                        // Clear values when hiding
                        if (!shouldShow) {
                            const inputs = field.querySelectorAll('input, select, textarea');
                            inputs.forEach(input => {
                                input.value = '';
                                this.clearFieldValidation(input);
                            });
                        }
                    }
                });
            });
        },
        
        /**
         * Setup file upload handling
         */
        setupFileUploads: function() {
            const fileInputs = document.querySelectorAll('input[type="file"][data-enhanced]');
            
            fileInputs.forEach(input => {
                this.enhanceFileInput(input);
            });
        },
        
        /**
         * Enhance file input with drag-drop and validation
         */
        enhanceFileInput: function(input) {
            const wrapper = document.createElement('div');
            wrapper.className = 'file-upload-wrapper';
            
            const dropZone = document.createElement('div');
            dropZone.className = 'file-drop-zone';
            dropZone.innerHTML = `
                <div class="file-drop-content">
                    <i class="fas fa-cloud-upload-alt file-drop-icon"></i>
                    <p class="file-drop-text">Drop files here or click to browse</p>
                    <p class="file-drop-hint">Maximum file size: ${this.formatFileSize(FORM_CONFIG.maxFileSize)}</p>
                </div>
            `;
            
            // Replace input with enhanced version
            input.parentNode.insertBefore(wrapper, input);
            wrapper.appendChild(dropZone);
            wrapper.appendChild(input);
            
            input.style.opacity = '0';
            input.style.position = 'absolute';
            input.style.zIndex = '-1';
            
            // Setup drag and drop
            this.setupFileDragDrop(dropZone, input);
            
            // Click to browse
            dropZone.addEventListener('click', () => input.click());
            
            // File selection
            input.addEventListener('change', () => {
                this.handleFileSelection(input, dropZone);
            });
        },
        
        /**
         * Setup file drag and drop
         */
        setupFileDragDrop: function(dropZone, input) {
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, this.preventDefaults, false);
            });
            
            ['dragenter', 'dragover'].forEach(eventName => {
                dropZone.addEventListener(eventName, () => dropZone.classList.add('drag-over'), false);
            });
            
            ['dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, () => dropZone.classList.remove('drag-over'), false);
            });
            
            dropZone.addEventListener('drop', (e) => {
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    input.files = files;
                    this.handleFileSelection(input, dropZone);
                }
            });
        },
        
        /**
         * Handle file selection
         */
        handleFileSelection: function(input, dropZone) {
            const files = Array.from(input.files);
            const validFiles = [];
            const errors = [];
            
            files.forEach(file => {
                const validation = this.validateFile(file);
                if (validation.valid) {
                    validFiles.push(file);
                } else {
                    errors.push(`${file.name}: ${validation.error}`);
                }
            });
            
            // Update UI
            this.updateFileUploadUI(dropZone, validFiles, errors);
            
            // Trigger change event for valid files
            if (validFiles.length > 0) {
                const event = new Event('fileselected', { bubbles: true });
                event.files = validFiles;
                input.dispatchEvent(event);
            }
        },
        
        /**
         * Validate file
         */
        validateFile: function(file) {
            // Check file size
            if (file.size > FORM_CONFIG.maxFileSize) {
                return {
                    valid: false,
                    error: `File too large. Maximum size is ${this.formatFileSize(FORM_CONFIG.maxFileSize)}`
                };
            }
            
            // Check file type
            const extension = '.' + file.name.split('.').pop().toLowerCase();
            if (!FORM_CONFIG.allowedFileTypes.includes(extension)) {
                return {
                    valid: false,
                    error: `File type not allowed. Allowed types: ${FORM_CONFIG.allowedFileTypes.join(', ')}`
                };
            }
            
            return { valid: true };
        },
        
        /**
         * Update file upload UI
         */
        updateFileUploadUI: function(dropZone, validFiles, errors) {
            const content = dropZone.querySelector('.file-drop-content');
            
            if (validFiles.length > 0) {
                content.innerHTML = `
                    <div class="selected-files">
                        <i class="fas fa-file-check text-success"></i>
                        <p class="mb-1"><strong>${validFiles.length} file(s) selected</strong></p>
                        <ul class="file-list">
                            ${validFiles.map(file => `
                                <li>
                                    <span class="file-name">${file.name}</span>
                                    <span class="file-size text-muted">(${this.formatFileSize(file.size)})</span>
                                </li>
                            `).join('')}
                        </ul>
                    </div>
                `;
                
                dropZone.classList.add('has-files');
            }
            
            if (errors.length > 0) {
                const errorDiv = document.createElement('div');
                errorDiv.className = 'file-errors alert alert-warning mt-2';
                errorDiv.innerHTML = `
                    <small>
                        <strong>Some files were rejected:</strong><br>
                        ${errors.join('<br>')}
                    </small>
                `;
                content.appendChild(errorDiv);
            }
        },
        
        /**
         * Format file size
         */
        formatFileSize: function(bytes) {
            const units = ['B', 'KB', 'MB', 'GB'];
            let size = bytes;
            let unitIndex = 0;
            
            while (size >= 1024 && unitIndex < units.length - 1) {
                size /= 1024;
                unitIndex++;
            }
            
            return `${size.toFixed(1)} ${units[unitIndex]}`;
        },
        
        /**
         * Setup multi-step forms
         */
        setupMultiStepForms: function() {
            const multiStepForms = document.querySelectorAll('[data-multi-step]');
            
            multiStepForms.forEach(form => {
                this.initializeMultiStepForm(form);
            });
        },
        
        /**
         * Initialize multi-step form
         */
        initializeMultiStepForm: function(form) {
            const steps = form.querySelectorAll('.form-step');
            const stepIndicators = form.querySelectorAll('.step-indicator');
            let currentStep = 0;
            
            // Show first step
            this.showStep(steps, stepIndicators, currentStep);
            
            // Next/Previous button handlers
            form.addEventListener('click', (e) => {
                if (e.target.matches('[data-step-next]')) {
                    e.preventDefault();
                    if (this.validateCurrentStep(steps[currentStep])) {
                        currentStep++;
                        this.showStep(steps, stepIndicators, currentStep);
                    }
                }
                
                if (e.target.matches('[data-step-prev]')) {
                    e.preventDefault();
                    currentStep--;
                    this.showStep(steps, stepIndicators, currentStep);
                }
                
                if (e.target.matches('[data-step-goto]')) {
                    e.preventDefault();
                    const targetStep = parseInt(e.target.getAttribute('data-step-goto'));
                    
                    // Validate steps up to target
                    let canProceed = true;
                    for (let i = 0; i <= targetStep; i++) {
                        if (!this.validateCurrentStep(steps[i])) {
                            canProceed = false;
                            break;
                        }
                    }
                    
                    if (canProceed) {
                        currentStep = targetStep;
                        this.showStep(steps, stepIndicators, currentStep);
                    }
                }
            });
        },
        
        /**
         * Show specific step
         */
        showStep: function(steps, indicators, stepIndex) {
            // Hide all steps
            steps.forEach((step, index) => {
                step.style.display = index === stepIndex ? 'block' : 'none';
            });
            
            // Update step indicators
            indicators.forEach((indicator, index) => {
                indicator.classList.remove('active', 'completed');
                
                if (index < stepIndex) {
                    indicator.classList.add('completed');
                } else if (index === stepIndex) {
                    indicator.classList.add('active');
                }
            });
            
            // Update navigation buttons
            const prevBtn = document.querySelector('[data-step-prev]');
            const nextBtn = document.querySelector('[data-step-next]');
            const submitBtn = document.querySelector('[data-step-submit]');
            
            if (prevBtn) prevBtn.style.display = stepIndex > 0 ? 'block' : 'none';
            if (nextBtn) nextBtn.style.display = stepIndex < steps.length - 1 ? 'block' : 'none';
            if (submitBtn) submitBtn.style.display = stepIndex === steps.length - 1 ? 'block' : 'none';
        },
        
        /**
         * Validate current step
         */
        validateCurrentStep: function(step) {
            const fields = step.querySelectorAll('[data-validate]');
            let isValid = true;
            
            fields.forEach(field => {
                if (!this.validateField(field)) {
                    isValid = false;
                }
            });
            
            return isValid;
        },
        
        /**
         * Setup auto-save functionality
         */
        setupAutoSave: function() {
            const autoSaveForms = document.querySelectorAll('[data-auto-save]');
            
            autoSaveForms.forEach(form => {
                let saveTimeout;
                
                form.addEventListener('input', () => {
                    clearTimeout(saveTimeout);
                    saveTimeout = setTimeout(() => {
                        this.autoSaveForm(form);
                    }, FORM_CONFIG.autoSaveDelay);
                });
            });
        },
        
        /**
         * Auto-save form data
         */
        autoSaveForm: function(form) {
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());
            const formId = form.id || form.getAttribute('data-form-id');
            
            if (!formId) return;
            
            // Save to localStorage
            localStorage.setItem(`autosave_${formId}`, JSON.stringify(data));
            
            // Show auto-save indicator
            this.showAutoSaveIndicator(form);
        },
        
        /**
         * Show auto-save indicator
         */
        showAutoSaveIndicator: function(form) {
            let indicator = form.querySelector('.auto-save-indicator');
            
            if (!indicator) {
                indicator = document.createElement('div');
                indicator.className = 'auto-save-indicator';
                indicator.innerHTML = '<i class="fas fa-save"></i> Auto-saved';
                form.appendChild(indicator);
            }
            
            indicator.classList.add('show');
            
            setTimeout(() => {
                indicator.classList.remove('show');
            }, 2000);
        },
        
        /**
         * Setup form field dependencies
         */
        setupFormDependencies: function() {
            document.addEventListener('change', (e) => {
                const field = e.target;
                const dependencies = field.getAttribute('data-dependencies');
                
                if (dependencies) {
                    this.updateDependentFields(field, JSON.parse(dependencies));
                }
            });
        },
        
        /**
         * Update dependent fields based on selection
         */
        updateDependentFields: function(sourceField, dependencies) {
            const selectedValue = sourceField.value;
            
            Object.keys(dependencies).forEach(targetFieldSelector => {
                const targetField = document.querySelector(targetFieldSelector);
                if (!targetField) return;
                
                const options = dependencies[targetFieldSelector][selectedValue] || [];
                
                // Clear existing options
                targetField.innerHTML = '<option value="">Select...</option>';
                
                // Add new options
                options.forEach(option => {
                    const optionElement = document.createElement('option');
                    optionElement.value = option.value;
                    optionElement.textContent = option.label;
                    targetField.appendChild(optionElement);
                });
                
                // Reset dependent field value
                targetField.value = '';
                targetField.dispatchEvent(new Event('change'));
            });
        },
        
        /**
         * Initialize new fields (for dynamically added content)
         */
        initializeNewFields: function(container) {
            // Reinitialize validation
            const validateFields = container.querySelectorAll('[data-validate]');
            validateFields.forEach(field => {
                this.clearFieldValidation(field);
            });
            
            // Reinitialize file uploads
            const fileInputs = container.querySelectorAll('input[type="file"][data-enhanced]');
            fileInputs.forEach(input => {
                if (!input.parentElement.classList.contains('file-upload-wrapper')) {
                    this.enhanceFileInput(input);
                }
            });
        },
        
        /**
         * Utility: Debounce function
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
         * Utility: Prevent default events
         */
        preventDefaults: function(e) {
            e.preventDefault();
            e.stopPropagation();
        }
    };
    
    // Initialize when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        HRISForms.init();
    });
    
    // Export to global scope
    window.HRISForms = HRISForms;
    
})();

/**
 * Form-specific enhancements and plugins
 */

// Employee form enhancements
(function() {
    'use strict';
    
    document.addEventListener('DOMContentLoaded', function() {
        const employeeForm = document.getElementById('employee-form');
        if (!employeeForm) return;
        
        // Auto-generate employee ID based on site
        const siteSelect = employeeForm.querySelector('[name="site_id"]');
        const employeeIdField = employeeForm.querySelector('[name="employee_id"]');
        
        if (siteSelect && employeeIdField) {
            siteSelect.addEventListener('change', function() {
                if (this.value && !employeeIdField.value) {
                    generateEmployeeId(this.value, employeeIdField);
                }
            });
        }
        
        // Calculate age from birthdate
        const birthdateField = employeeForm.querySelector('[name="birthdate"]');
        const ageField = employeeForm.querySelector('[name="age"]');
        
        if (birthdateField && ageField) {
            birthdateField.addEventListener('change', function() {
                if (this.value) {
                    const age = HRIS.utils.calculateAge(this.value);
                    ageField.value = age;
                }
            });
        }
    });
    
    function generateEmployeeId(siteId, field) {
        // This would typically call an API to generate the next available ID
        // For now, we'll use a placeholder format
        const siteCode = getSiteCode(siteId);
        const timestamp = Date.now().toString().slice(-4);
        field.value = siteCode + timestamp;
    }
    
    function getSiteCode(siteId) {
        const siteCodes = {
            '1': '800', // CAO
            '2': '200', // AMC NE
            '3': '300'  // Example site
        };
        return siteCodes[siteId] || '999';
    }
    
})();

// Salary calculation enhancements
(function() {
    'use strict';
    
    document.addEventListener('DOMContentLoaded', function() {
        const salaryFields = document.querySelectorAll('[data-salary-calculation]');
        
        salaryFields.forEach(field => {
            field.addEventListener('input', function() {
                calculateSalaryBreakdown(this);
            });
        });
    });
    
    function calculateSalaryBreakdown(field) {
        const form = field.closest('form');
        const monthlySalary = parseFloat(field.value) || 0;
        
        // Calculate breakdown
        const dailyRate = monthlySalary / 30;
        const hourlyRate = dailyRate / 8;
        
        // Update display fields
        const dailyRateField = form.querySelector('[data-display="daily-rate"]');
        const hourlyRateField = form.querySelector('[data-display="hourly-rate"]');
        
        if (dailyRateField) {
            dailyRateField.textContent = HRIS.utils.formatCurrency(dailyRate);
        }
        
        if (hourlyRateField) {
            hourlyRateField.textContent = HRIS.utils.formatCurrency(hourlyRate);
        }
    }
    
})();