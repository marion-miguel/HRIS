/**
 * HRIS Employee Portal Forms JavaScript
 *
 * This file contains all form-related functionality including validation,
 * dynamic fields, file uploads, and specialized form components.
 *
 * @version 1.0
 * @author HRIS Development Team
 */

document.addEventListener('DOMContentLoaded', function() {
    initializeFormComponents();
    initializeFileUploads();
    initializeDatePickers();
    initializeTimePickers();
    initializeDynamicFields();
    setupLeaveRequestForm();
    setupAttendanceCorrectionForm();
    setupOvertimeForm();
    setupDocumentRequestForm();
    setupProfileUpdateForm();
    
    // Enable client-side validation hooks
    var forms = document.querySelectorAll('form');
    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            // simple HTML5 validation; prevent submit if invalid
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
                form.classList.add('was-validated');
            }
        }, false);
    });
});

/**
 * Initialize common form components
 */
function initializeFormComponents() {
    // Initialize select2 dropdowns if the library exists
    if (typeof $.fn.select2 !== 'undefined') {
        $('.select2').select2({
            width: '100%',
            placeholder: 'Select an option',
            allowClear: true
        });
    }
    
    // Initialize character counters for text areas
    const textareas = document.querySelectorAll('textarea[data-max-length]');
    textareas.forEach(textarea => {
        const maxLength = parseInt(textarea.getAttribute('data-max-length'), 10);
        const counterContainer = document.createElement('div');
        counterContainer.className = 'character-counter';
        counterContainer.textContent = `0/${maxLength} characters`;
        
        // Insert counter after textarea
        textarea.insertAdjacentElement('afterend', counterContainer);
        
        // Update counter on input
        textarea.addEventListener('input', function() {
            const currentLength = this.value.length;
            counterContainer.textContent = `${currentLength}/${maxLength} characters`;
            
            // Add warning class when approaching limit
            if (currentLength >= maxLength * 0.8 && currentLength < maxLength) {
                counterContainer.className = 'character-counter warning';
            } else if (currentLength >= maxLength) {
                counterContainer.className = 'character-counter danger';
            } else {
                counterContainer.className = 'character-counter';
            }
        });
    });
    
    // Initialize tooltips for form fields
    const helpIcons = document.querySelectorAll('.form-help-icon');
    helpIcons.forEach(icon => {
        const tooltipText = icon.getAttribute('data-tooltip');
        if (tooltipText) {
            // Create tooltip element
            const tooltip = document.createElement('span');
            tooltip.className = 'form-tooltip';
            tooltip.textContent = tooltipText;
            icon.appendChild(tooltip);
            
            // Show/hide tooltip
            icon.addEventListener('mouseenter', function() {
                tooltip.classList.add('show');
            });
            
            icon.addEventListener('mouseleave', function() {
                tooltip.classList.remove('show');
            });
        }
    });
    
    // Toggle password visibility
    const passwordToggles = document.querySelectorAll('.password-toggle');
    passwordToggles.forEach(toggle => {
        const passwordField = toggle.previousElementSibling;
        
        if (passwordField && passwordField.getAttribute('type') === 'password') {
            toggle.addEventListener('click', function() {
                const currentType = passwordField.getAttribute('type');
                passwordField.setAttribute('type', currentType === 'password' ? 'text' : 'password');
                
                // Toggle icon
                this.querySelector('i').classList.toggle('fa-eye');
                this.querySelector('i').classList.toggle('fa-eye-slash');
            });
        }
    });
}

/**
 * Initialize file upload components
 */
function initializeFileUploads() {
    const fileInputs = document.querySelectorAll('.file-input-original');
    
    fileInputs.forEach(input => {
        const fileInputContainer = input.closest('.file-input');
        const filePreview = fileInputContainer.querySelector('.file-preview');
        const filePreviewName = fileInputContainer.querySelector('.file-preview-name span');
        const fileRemoveBtn = fileInputContainer.querySelector('.file-preview-remove');
        
        // Update file name on selection
        input.addEventListener('change', function() {
            if (this.files.length > 0) {
                const file = this.files[0];
                
                // Update file name in preview
                if (filePreviewName) {
                    filePreviewName.textContent = file.name;
                }
                
                // Show preview
                if (filePreview) {
                    filePreview.style.display = 'block';
                }
                
                // Set appropriate icon based on file type
                const iconElement = fileInputContainer.querySelector('.file-preview-name i');
                if (iconElement) {
                    let iconClass = 'fa-file';
                    
                    if (file.type.startsWith('image/')) {
                        iconClass = 'fa-file-image';
                    } else if (file.type === 'application/pdf') {
                        iconClass = 'fa-file-pdf';
                    } else if (file.type.includes('spreadsheet') || file.type.includes('excel')) {
                        iconClass = 'fa-file-excel';
                    } else if (file.type.includes('word') || file.type.includes('document')) {
                        iconClass = 'fa-file-word';
                    } else if (file.type.includes('presentation') || file.type.includes('powerpoint')) {
                        iconClass = 'fa-file-powerpoint';
                    } else if (file.type.startsWith('text/')) {
                        iconClass = 'fa-file-alt';
                    }
                    
                    // Remove existing classes and add new one
                    iconElement.className = '';
                    iconElement.classList.add('fas', iconClass);
                }
                
                // Create image preview if it's an image
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    
                    reader.onload = function(e) {
                        const imgPreviewContainer = fileInputContainer.querySelector('.file-image-preview');
                        
                        if (!imgPreviewContainer) {
                            const newImgPreview = document.createElement('div');
                            newImgPreview.className = 'file-image-preview';
                            newImgPreview.innerHTML = `<img src="${e.target.result}" alt="${file.name}">`;
                            filePreview.appendChild(newImgPreview);
                        } else {
                            imgPreviewContainer.innerHTML = `<img src="${e.target.result}" alt="${file.name}">`;
                        }
                    };
                    
                    reader.readAsDataURL(file);
                }
            }
        });
        
        // Remove file on button click
        if (fileRemoveBtn) {
            fileRemoveBtn.addEventListener('click', function() {
                // Clear input value
                input.value = '';
                
                // Hide preview
                if (filePreview) {
                    filePreview.style.display = 'none';
                }
                
                // Remove image preview if exists
                const imgPreviewContainer = fileInputContainer.querySelector('.file-image-preview');
                if (imgPreviewContainer) {
                    imgPreviewContainer.remove();
                }
                
                // Trigger change event to update validation
                const changeEvent = new Event('change', { bubbles: true });
                input.dispatchEvent(changeEvent);
            });
        }
        
        // Add drag and drop support
        const dropArea = fileInputContainer.querySelector('.file-input-label');
        
        if (dropArea) {
            // Prevent default browser behavior
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                dropArea.addEventListener(eventName, preventDefaults, false);
            });
            
            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }
            
            // Handle drop area highlighting
            ['dragenter', 'dragover'].forEach(eventName => {
                dropArea.addEventListener(eventName, function() {
                    dropArea.classList.add('highlight');
                }, false);
            });
            
            ['dragleave', 'drop'].forEach(eventName => {
                dropArea.addEventListener(eventName, function() {
                    dropArea.classList.remove('highlight');
                }, false);
            });
            
            // Handle dropped files
            dropArea.addEventListener('drop', function(e) {
                if (e.dataTransfer.files.length) {
                    input.files = e.dataTransfer.files;
                    
                    // Trigger change event
                    const changeEvent = new Event('change', { bubbles: true });
                    input.dispatchEvent(changeEvent);
                }
            }, false);
        }
    });
}

/**
 * Initialize date picker components
 */
function initializeDatePickers() {
    // Check if flatpickr library exists
    if (typeof flatpickr !== 'undefined') {
        // Initialize date pickers with default config
        flatpickr('.date-picker', {
            dateFormat: 'Y-m-d',
            allowInput: true,
            disableMobile: true,
            locale: {
                firstDayOfWeek: 1 // Monday as first day
            }
        });
        
        // Special date picker configurations
        
        // Future dates only (for leave requests)
        flatpickr('.date-future-only', {
            dateFormat: 'Y-m-d',
            allowInput: true,
            disableMobile: true,
            minDate: 'today',
            locale: {
                firstDayOfWeek: 1
            }
        });
        
        // Past dates only (for attendance corrections)
        flatpickr('.date-past-only', {
            dateFormat: 'Y-m-d',
            allowInput: true,
            disableMobile: true,
            maxDate: 'today',
            locale: {
                firstDayOfWeek: 1
            }
        });
        
        // Date range picker (for leave periods)
        flatpickr('.date-range', {
            dateFormat: 'Y-m-d',
            allowInput: true,
            disableMobile: true,
            mode: 'range',
            locale: {
                firstDayOfWeek: 1
            },
            onClose: function(selectedDates) {
                if (selectedDates.length === 2) {
                    // Calculate number of days
                    const startDate = selectedDates[0];
                    const endDate = selectedDates[1];
                    const dayCount = calculateWorkingDays(startDate, endDate);
                    
                    // Update days count field if it exists
                    const daysCountField = document.getElementById('leave_days');
                    if (daysCountField) {
                        daysCountField.value = dayCount;
                        
                        // Trigger change event to update validation
                        const changeEvent = new Event('change', { bubbles: true });
                        daysCountField.dispatchEvent(changeEvent);
                    }
                }
            }
        });
    } else {
        // Fallback to native date inputs
        const dateInputs = document.querySelectorAll('input[type="date"]');
        dateInputs.forEach(input => {
            // Apply specific date restrictions
            if (input.classList.contains('date-future-only')) {
                const today = new Date().toISOString().split('T')[0];
                input.setAttribute('min', today);
            } else if (input.classList.contains('date-past-only')) {
                const today = new Date().toISOString().split('T')[0];
                input.setAttribute('max', today);
            }
            
            // For range pickers, create two separate inputs
            if (input.classList.contains('date-range')) {
                // Create end date input
                const endDateInput = document.createElement('input');
                endDateInput.type = 'date';
                endDateInput.name = input.name.replace('start', 'end');
                endDateInput.id = input.id.replace('start', 'end');
                endDateInput.className = input.className;
                
                // Insert end date input after start date
                input.insertAdjacentElement('afterend', endDateInput);
                
                // Add separator
                const separator = document.createElement('span');
                separator.className = 'date-range-separator';
                separator.textContent = 'to';
                input.insertAdjacentElement('afterend', separator);
                
                // Rename original input to start date
                input.name = input.name.replace('range', 'start');
                input.id = input.id.replace('range', 'start');
                
                // Calculate days when dates change
                [input, endDateInput].forEach(dateInput => {
                    dateInput.addEventListener('change', function() {
                        const startDate = new Date(input.value);
                        const endDate = new Date(endDateInput.value);
                        
                        if (!isNaN(startDate.getTime()) && !isNaN(endDate.getTime())) {
                            const dayCount = calculateWorkingDays(startDate, endDate);
                            
                            // Update days count field if it exists
                            const daysCountField = document.getElementById('leave_days');
                            if (daysCountField) {
                                daysCountField.value = dayCount;
                            }
                        }
                    });
                });
            }
        });
    }
}

/**
 * Calculate working days between two dates (excluding weekends)
 * 
 * @param {Date} startDate - Start date
 * @param {Date} endDate - End date
 * @returns {number} - Number of working days
 */
function calculateWorkingDays(startDate, endDate) {
    let count = 0;
    const curDate = new Date(startDate.getTime());
    
    while (curDate <= endDate) {
        const dayOfWeek = curDate.getDay();
        
        // Skip weekends (0 = Sunday, 6 = Saturday)
        if (dayOfWeek !== 0 && dayOfWeek !== 6) {
            count++;
        }
        
        curDate.setDate(curDate.getDate() + 1);
    }
    
    return count;
}

/**
 * Initialize time picker components
 */
function initializeTimePickers() {
    // Check if flatpickr library exists
    if (typeof flatpickr !== 'undefined') {
        // Initialize time pickers
        flatpickr('.time-picker', {
            enableTime: true,
            noCalendar: true,
            dateFormat: 'H:i',
            time_24hr: true,
            minuteIncrement: 1
        });
    } else {
        // Fallback to native time inputs
        const timeInputs = document.querySelectorAll('input.time-picker');
        timeInputs.forEach(input => {
            input.type = 'time';
            input.step = 60; // 1 minute increments
        });
    }
}

/**
 * Initialize dynamic fields (add/remove rows)
 */
function initializeDynamicFields() {
    const dynamicFieldSets = document.querySelectorAll('.dynamic-fields');
    
    dynamicFieldSets.forEach(fieldSet => {
        const addButton = fieldSet.querySelector('.add-field-row');
        
        if (addButton) {
            addButton.addEventListener('click', function() {
                // Get template row
                const templateRow = fieldSet.querySelector('.field-row-template');
                
                if (templateRow) {
                    // Clone template
                    const newRow = templateRow.cloneNode(true);
                    newRow.classList.remove('field-row-template');
                    newRow.classList.add('field-row');
                    newRow.style.display = 'flex';
                    
                    // Update input names and IDs
                    const rowCount = fieldSet.querySelectorAll('.field-row').length;
                    const inputs = newRow.querySelectorAll('input, select, textarea');
                    
                    inputs.forEach(input => {
                        const currentName = input.getAttribute('name');
                        if (currentName) {
                            // Replace index placeholders with actual index
                            const newName = currentName.replace('[index]', `[${rowCount}]`);
                            input.setAttribute('name', newName);
                            
                            // Update ID if it exists
                            if (input.id) {
                                input.id = input.id.replace('_index_', `_${rowCount}_`);
                            }
                            
                            // Clear value
                            input.value = '';
                        }
                    });
                    
                    // Setup remove button
                    const removeButton = newRow.querySelector('.remove-field-row');
                    if (removeButton) {
                        removeButton.addEventListener('click', function() {
                            newRow.remove();
                        });
                    }
                    
                    // Append new row
                    const rowsContainer = fieldSet.querySelector('.field-rows');
                    if (rowsContainer) {
                        rowsContainer.appendChild(newRow);
                    } else {
                        fieldSet.insertBefore(newRow, addButton);
                    }
                    
                    // Initialize any special components in the new row
                    const newDatePickers = newRow.querySelectorAll('.date-picker, .date-future-only, .date-past-only');
                    if (typeof flatpickr !== 'undefined' && newDatePickers.length > 0) {
                        newDatePickers.forEach(picker => {
                            flatpickr(picker, {
                                dateFormat: 'Y-m-d',
                                allowInput: true,
                                disableMobile: true
                            });
                        });
                    }
                    
                    const newTimePickers = newRow.querySelectorAll('.time-picker');
                    if (typeof flatpickr !== 'undefined' && newTimePickers.length > 0) {
                        newTimePickers.forEach(picker => {
                            flatpickr(picker, {
                                enableTime: true,
                                noCalendar: true,
                                dateFormat: 'H:i',
                                time_24hr: true,
                                minuteIncrement: 1
                            });
                        });
                    }
                }
            });
        }
        
        // Setup existing remove buttons
        const removeButtons = fieldSet.querySelectorAll('.field-row .remove-field-row');
        removeButtons.forEach(button => {
            button.addEventListener('click', function() {
                const row = button.closest('.field-row');
                if (row) {
                    row.remove();
                }
            });
        });
    });
}

/**
 * Setup leave request form functionality
 */
function setupLeaveRequestForm() {
    const leaveForm = document.getElementById('leaveRequestForm');
    
    if (leaveForm) {
        // Handle leave type change
        const leaveTypeSelect = leaveForm.querySelector('#leave_type');
        const leaveBalanceDisplay = leaveForm.querySelector('#leave_balance_display');
        
        if (leaveTypeSelect && leaveBalanceDisplay) {
            leaveTypeSelect.addEventListener('change', function() {
                const leaveType = this.value;
                
                // Get balance for selected leave type
                if (leaveType) {
                    // Show loading indicator
                    leaveBalanceDisplay.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading balance...';
                    
                    // Fetch leave balance using AJAX
                    fetch(`/employee/leave/getBalance?type=${leaveType}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Update balance display
                            leaveBalanceDisplay.innerHTML = `Available Balance: <strong>${data.balance} day(s)</strong>`;
                            
                            // Store balance for validation
                            leaveForm.setAttribute('data-balance', data.balance);
                        } else {
                            leaveBalanceDisplay.innerHTML = 'Error loading balance';
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching leave balance:', error);
                        leaveBalanceDisplay.innerHTML = 'Error loading balance';
                    });
                } else {
                    leaveBalanceDisplay.innerHTML = '';
                    leaveForm.removeAttribute('data-balance');
                }
            });
        }
        
        // Validate leave days against balance
        leaveForm.addEventListener('submit', function(e) {
            const leaveType = leaveTypeSelect ? leaveTypeSelect.value : '';
            const leaveDays = document.getElementById('leave_days') ? parseFloat(document.getElementById('leave_days').value) : 0;
            const availableBalance = parseFloat(leaveForm.getAttribute('data-balance') || 0);
            
            // Skip validation for certain leave types (like unpaid leave)
            const skipBalanceCheck = ['unpaid', 'emergency', 'bereavement'].includes(leaveType);
            
            if (!skipBalanceCheck && leaveDays > availableBalance) {
                e.preventDefault();
                
                // Show error message
                const errorContainer = leaveForm.querySelector('.form-error') || document.createElement('div');
                errorContainer.className = 'alert alert-danger form-error';
                errorContainer.textContent = `Requested leave days (${leaveDays}) exceed your available balance (${availableBalance} days).`;
                
                // Add error to form if not already present
                if (!leaveForm.querySelector('.form-error')) {
                    leaveForm.prepend(errorContainer);
                }
                
                // Scroll to error
                errorContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    }
}

/**
 * Setup attendance correction form
 */
function setupAttendanceCorrectionForm() {
    const correctionForm = document.getElementById('attendanceCorrectionForm');
    
    if (correctionForm) {
        // Handle correction type change
        const correctionTypeSelect = correctionForm.querySelector('#correction_type');
        const timeInGroup = correctionForm.querySelector('#time_in_group');
        const timeOutGroup = correctionForm.querySelector('#time_out_group');
        
        if (correctionTypeSelect && timeInGroup && timeOutGroup) {
            correctionTypeSelect.addEventListener('change', function() {
                const type = this.value;
                
                // Show/hide appropriate fields based on correction type
                if (type === 'time_in') {
                    timeInGroup.style.display = 'block';
                    timeOutGroup.style.display = 'none';
                } else if (type === 'time_out') {
                    timeInGroup.style.display = 'none';
                    timeOutGroup.style.display = 'block';
                } else if (type === 'both') {
                    timeInGroup.style.display = 'block';
                    timeOutGroup.style.display = 'block';
                } else {
                    timeInGroup.style.display = 'none';
                    timeOutGroup.style.display = 'none';
                }
            });
            
            // Trigger change event to set initial state
            const changeEvent = new Event('change');
            correctionTypeSelect.dispatchEvent(changeEvent);
        }
    }
}

/**
 * Setup overtime request form
 */
function setupOvertimeForm() {
    const overtimeForm = document.getElementById('overtimeRequestForm');
    
    if (overtimeForm) {
        // Calculate overtime hours
        const startTimeInput = overtimeForm.querySelector('#overtime_start');
        const endTimeInput = overtimeForm.querySelector('#overtime_end');
        const hoursInput = overtimeForm.querySelector('#overtime_hours');
        
        if (startTimeInput && endTimeInput && hoursInput) {
            // Calculate hours when times change
            [startTimeInput, endTimeInput].forEach(input => {
                input.addEventListener('change', calculateOvertimeHours);
            });
            
            function calculateOvertimeHours() {
                const startTime = startTimeInput.value;
                const endTime = endTimeInput.value;
                
                if (startTime && endTime) {
                    // Parse times (format: HH:MM)
                    const [startHour, startMinute] = startTime.split(':').map(Number);
                    const [endHour, endMinute] = endTime.split(':').map(Number);
                    
                    // Convert to minutes since midnight
                    const startMinutes = startHour * 60 + startMinute;
                    let endMinutes = endHour * 60 + endMinute;
                    
                    // Handle overnight overtime
                    if (endMinutes < startMinutes) {
                        endMinutes += 24 * 60; // Add 24 hours
                    }
                    
                    // Calculate difference in hours
                    const overtimeMinutes = endMinutes - startMinutes;
                    const overtimeHours = Math.round((overtimeMinutes / 60) * 100) / 100;
                    
                    // Update hours input
                    hoursInput.value = overtimeHours;
                }
            }
        }
    }
}

/**
 * Setup document request form
 */
function setupDocumentRequestForm() {
    const documentForm = document.getElementById('documentRequestForm');
    
    if (documentForm) {
        // Handle document type change
        const documentTypeSelect = documentForm.querySelector('#document_type');
        const purposeField = documentForm.querySelector('#purpose_group');
        const additionalInfoField = documentForm.querySelector('#additional_info_group');
        
        if (documentTypeSelect) {
            documentTypeSelect.addEventListener('change', function() {
                const type = this.value;
                
                // Show/hide fields based on document type
                if (type === 'certificate' || type === 'salary') {
                    if (purposeField) purposeField.style.display = 'block';
                    if (additionalInfoField) additionalInfoField.style.display = 'none';
                } else if (type === 'clearance') {
                    if (purposeField) purposeField.style.display = 'block';
                    if (additionalInfoField) additionalInfoField.style.display = 'block';
                } else {
                    if (purposeField) purposeField.style.display = 'none';
                    if (additionalInfoField) additionalInfoField.style.display = 'none';
                }
            });
            
            // Trigger change event to set initial state
            const changeEvent = new Event('change');
            documentTypeSelect.dispatchEvent(changeEvent);
        }
    }
}

/**
 * Setup profile update form
 */
function setupProfileUpdateForm() {
    const profileForm = document.getElementById('profileUpdateForm');
    
    if (profileForm) {
        // Handle profile picture preview
        const profilePicInput = profileForm.querySelector('#profile_picture');
        const profilePreview = profileForm.querySelector('.profile-picture-preview');
        
        if (profilePicInput && profilePreview) {
            profilePicInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const file = this.files[0];
                    
                    // Check if file is an image
                    if (file.type.match('image.*')) {
                        const reader = new FileReader();
                        
                        reader.onload = function(e) {
                            profilePreview.style.backgroundImage = `url(${e.target.result})`;
                            profilePreview.classList.add('has-image');
                        };
                        
                        reader.readAsDataURL(file);
                    }
                }
            });
        }
        
        // Handle address same as permanent checkbox
        const sameAddressCheckbox = profileForm.querySelector('#same_as_permanent');
        const presentAddressGroup = profileForm.querySelector('#present_address_group');
        
        if (sameAddressCheckbox && presentAddressGroup) {
            sameAddressCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    presentAddressGroup.style.display = 'none';
                    
                    // Copy permanent address values to present address fields
                    const permanentFields = profileForm.querySelectorAll('[id^="permanent_"]');
                    permanentFields.forEach(field => {
                        const fieldName = field.id.replace('permanent_', '');
                        const presentField = profileForm.querySelector(`#present_${fieldName}`);
                        
                        if (presentField) {
                            presentField.value = field.value;
                        }
                    });
                } else {
                    presentAddressGroup.style.display = 'block';
                }
            });
            
            // Trigger change event to set initial state
            if (sameAddressCheckbox.checked) {
                const changeEvent = new Event('change');
                sameAddressCheckbox.dispatchEvent(changeEvent);
            }
        }
    }
}