/**
 * HRIS Admin Portal - Attendance Management JavaScript
 * Handles attendance tracking, biometric uploads, time corrections, and reporting
 */

(function() {
    'use strict';
    
    // Attendance configuration
    const ATTENDANCE_CONFIG = {
        workingHours: {
            standard: { start: '08:00', end: '17:00', break: 1 }, // 8 hours + 1 hour break
            flexible: { start: '07:00', end: '19:00', required: 8 }
        },
        overtime: {
            threshold: 8, // Hours before overtime kicks in
            rates: {
                regular: 1.25,
                night: 1.375,
                holiday: 2.0
            }
        },
        lateThreshold: 15, // Minutes before considered late
        undertimeThreshold: 15, // Minutes before considered undertime
        nightShift: { start: '22:00', end: '06:00' }
    };
    
    // Attendance Calculator
    window.AttendanceCalculator = {
        
        /**
         * Calculate daily time record from time in/out
         */
        calculateDTR: function(timeIn, timeOut, breakDuration = 1) {
            if (!timeIn || !timeOut) {
                return {
                    hoursWorked: 0,
                    regularHours: 0,
                    overtimeHours: 0,
                    undertimeHours: 0,
                    lateMinutes: 0,
                    nightDifferentialHours: 0
                };
            }
            
            const timeInDate = this.parseTime(timeIn);
            const timeOutDate = this.parseTime(timeOut);
            
            // Handle overnight shifts
            if (timeOutDate < timeInDate) {
                timeOutDate.setDate(timeOutDate.getDate() + 1);
            }
            
            const totalMinutes = (timeOutDate - timeInDate) / (1000 * 60);
            const hoursWorked = Math.max(0, (totalMinutes - (breakDuration * 60)) / 60);
            
            const regularHours = Math.min(hoursWorked, 8);
            const overtimeHours = Math.max(0, hoursWorked - 8);
            
            // Calculate late minutes
            const scheduledStart = this.parseTime('08:00');
            const lateMinutes = timeInDate > scheduledStart ? 
                (timeInDate - scheduledStart) / (1000 * 60) : 0;
            
            // Calculate undertime
            const scheduledEnd = this.parseTime('17:00');
            const undertimeMinutes = timeOutDate < scheduledEnd ? 
                (scheduledEnd - timeOutDate) / (1000 * 60) : 0;
            const undertimeHours = Math.max(0, undertimeMinutes / 60);
            
            // Calculate night differential hours
            const nightDifferentialHours = this.calculateNightDifferential(timeInDate, timeOutDate);
            
            return {
                hoursWorked: Math.round(hoursWorked * 100) / 100,
                regularHours: Math.round(regularHours * 100) / 100,
                overtimeHours: Math.round(overtimeHours * 100) / 100,
                undertimeHours: Math.round(undertimeHours * 100) / 100,
                lateMinutes: Math.round(lateMinutes),
                nightDifferentialHours: Math.round(nightDifferentialHours * 100) / 100
            };
        },
        
        /**
         * Calculate night differential hours
         */
        calculateNightDifferential: function(timeIn, timeOut) {
            const nightStart = this.parseTime('22:00');
            const nightEnd = this.parseTime('06:00');
            nightEnd.setDate(nightEnd.getDate() + 1); // Next day
            
            let nightHours = 0;
            
            // Check if work period overlaps with night shift
            if (timeIn <= nightEnd || timeOut >= nightStart) {
                const workStart = new Date(Math.max(timeIn, nightStart));
                const workEnd = new Date(Math.min(timeOut, nightEnd));
                
                if (workEnd > workStart) {
                    nightHours = (workEnd - workStart) / (1000 * 60 * 60);
                }
            }
            
            return nightHours;
        },
        
        /**
         * Parse time string to Date object
         */
        parseTime: function(timeString, baseDate = null) {
            if (!baseDate) {
                baseDate = new Date();
                baseDate.setHours(0, 0, 0, 0);
            }
            
            const [hours, minutes] = timeString.split(':').map(Number);
            const date = new Date(baseDate);
            date.setHours(hours, minutes, 0, 0);
            
            return date;
        },
        
        /**
         * Format hours to HH:MM format
         */
        formatHours: function(hours) {
            const h = Math.floor(hours);
            const m = Math.round((hours - h) * 60);
            return `${h.toString().padStart(2, '0')}:${m.toString().padStart(2, '0')}`;
        },
        
        /**
         * Calculate monthly attendance summary
         */
        calculateMonthlySummary: function(dailyRecords) {
            const summary = {
                totalDays: dailyRecords.length,
                presentDays: 0,
                absentDays: 0,
                lateDays: 0,
                undertimeDays: 0,
                overtimeDays: 0,
                totalHours: 0,
                totalRegularHours: 0,
                totalOvertimeHours: 0,
                totalLateMinutes: 0,
                totalUndertimeHours: 0,
                totalNightDifferentialHours: 0
            };
            
            dailyRecords.forEach(record => {
                if (record.hoursWorked > 0) {
                    summary.presentDays++;
                } else {
                    summary.absentDays++;
                }
                
                if (record.lateMinutes > ATTENDANCE_CONFIG.lateThreshold) {
                    summary.lateDays++;
                }
                
                if (record.undertimeHours > (ATTENDANCE_CONFIG.undertimeThreshold / 60)) {
                    summary.undertimeDays++;
                }
                
                if (record.overtimeHours > 0) {
                    summary.overtimeDays++;
                }
                
                summary.totalHours += record.hoursWorked;
                summary.totalRegularHours += record.regularHours;
                summary.totalOvertimeHours += record.overtimeHours;
                summary.totalLateMinutes += record.lateMinutes;
                summary.totalUndertimeHours += record.undertimeHours;
                summary.totalNightDifferentialHours += record.nightDifferentialHours;
            });
            
            return summary;
        }
    };
    
    // Attendance UI Management
    window.AttendanceUI = {
        
        /**
         * Initialize attendance management UI
         */
        init: function() {
            this.setupTimeCalculations();
            this.setupBiometricUpload();
            this.setupTimeCorrections();
            this.setupFilters();
            this.setupBulkActions();
            this.initializeCalendar();
            
            console.log('Attendance UI initialized');
        },
        
        /**
         * Setup real-time time calculations
         */
        setupTimeCalculations: function() {
            document.addEventListener('input', function(e) {
                if (e.target.matches('[data-calculate="dtr"]')) {
                    AttendanceUI.calculateDTRPreview(e.target);
                }
            });
            
            document.addEventListener('change', function(e) {
                if (e.target.matches('input[type="time"]')) {
                    AttendanceUI.updateTimeCalculation(e.target);
                }
            });
        },
        
        /**
         * Calculate DTR preview
         */
        calculateDTRPreview: function(input) {
            const form = input.closest('form, .attendance-form');
            if (!form) return;
            
            const timeIn = form.querySelector('[name="time_in"]').value;
            const timeOut = form.querySelector('[name="time_out"]').value;
            const breakDuration = parseFloat(form.querySelector('[name="break_duration"]')?.value) || 1;
            
            if (!timeIn || !timeOut) return;
            
            const dtr = AttendanceCalculator.calculateDTR(timeIn, timeOut, breakDuration);
            
            // Update preview elements
            this.updateDTRPreview(form, dtr);
        },
        
        /**
         * Update DTR preview display
         */
        updateDTRPreview: function(container, dtr) {
            const previews = {
                'hours-worked': AttendanceCalculator.formatHours(dtr.hoursWorked),
                'regular-hours': AttendanceCalculator.formatHours(dtr.regularHours),
                'overtime-hours': AttendanceCalculator.formatHours(dtr.overtimeHours),
                'late-minutes': dtr.lateMinutes + ' min',
                'undertime-hours': AttendanceCalculator.formatHours(dtr.undertimeHours),
                'night-diff-hours': AttendanceCalculator.formatHours(dtr.nightDifferentialHours)
            };
            
            Object.keys(previews).forEach(key => {
                const element = container.querySelector(`[data-preview="${key}"]`);
                if (element) {
                    element.textContent = previews[key];
                    
                    // Add warning classes
                    if (key === 'late-minutes' && dtr.lateMinutes > ATTENDANCE_CONFIG.lateThreshold) {
                        element.classList.add('text-warning');
                    }
                    if (key === 'undertime-hours' && dtr.undertimeHours > 0) {
                        element.classList.add('text-danger');
                    }
                    if (key === 'overtime-hours' && dtr.overtimeHours > 0) {
                        element.classList.add('text-info');
                    }
                }
            });
        },
        
        /**
         * Update time calculation for specific input
         */
        updateTimeCalculation: function(input) {
            const row = input.closest('tr, .attendance-row');
            if (!row) return;
            
            const timeIn = row.querySelector('[data-field="time_in"]').value;
            const timeOut = row.querySelector('[data-field="time_out"]').value;
            
            if (timeIn && timeOut) {
                const dtr = AttendanceCalculator.calculateDTR(timeIn, timeOut);
                
                // Update calculated fields
                const hoursWorkedCell = row.querySelector('[data-field="hours_worked"]');
                if (hoursWorkedCell) {
                    hoursWorkedCell.textContent = AttendanceCalculator.formatHours(dtr.hoursWorked);
                }
                
                const overtimeCell = row.querySelector('[data-field="overtime_hours"]');
                if (overtimeCell) {
                    overtimeCell.textContent = AttendanceCalculator.formatHours(dtr.overtimeHours);
                    overtimeCell.classList.toggle('text-info', dtr.overtimeHours > 0);
                }
                
                const lateCell = row.querySelector('[data-field="late_minutes"]');
                if (lateCell) {
                    lateCell.textContent = dtr.lateMinutes + ' min';
                    lateCell.classList.toggle('text-warning', dtr.lateMinutes > ATTENDANCE_CONFIG.lateThreshold);
                }
            }
        },
        
        /**
         * Setup biometric file upload functionality
         */
        setupBiometricUpload: function() {
            const uploadForm = document.getElementById('biometric-upload-form');
            if (!uploadForm) return;
            
            const fileInput = uploadForm.querySelector('input[type="file"]');
            const uploadArea = uploadForm.querySelector('.upload-area');
            
            if (fileInput && uploadArea) {
                this.setupDragAndDrop(uploadArea, fileInput);
                this.setupFileValidation(fileInput);
            }
            
            uploadForm.addEventListener('submit', this.handleBiometricUpload.bind(this));
        },
        
        /**
         * Setup drag and drop for file upload
         */
        setupDragAndDrop: function(uploadArea, fileInput) {
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                uploadArea.addEventListener(eventName, this.preventDefaults, false);
            });
            
            ['dragenter', 'dragover'].forEach(eventName => {
                uploadArea.addEventListener(eventName, () => uploadArea.classList.add('drag-over'), false);
            });
            
            ['dragleave', 'drop'].forEach(eventName => {
                uploadArea.addEventListener(eventName, () => uploadArea.classList.remove('drag-over'), false);
            });
            
            uploadArea.addEventListener('drop', (e) => {
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    fileInput.files = files;
                    this.handleFileSelect(files[0]);
                }
            });
            
            uploadArea.addEventListener('click', () => fileInput.click());
            fileInput.addEventListener('change', (e) => {
                if (e.target.files.length > 0) {
                    this.handleFileSelect(e.target.files[0]);
                }
            });
        },
        
        /**
         * Prevent default drag behaviors
         */
        preventDefaults: function(e) {
            e.preventDefault();
            e.stopPropagation();
        },
        
        /**
         * Handle file selection
         */
        handleFileSelect: function(file) {
            const fileName = document.querySelector('.selected-file-name');
            const fileSize = document.querySelector('.selected-file-size');
            const fileInfo = document.querySelector('.file-info');
            
            if (fileName) fileName.textContent = file.name;
            if (fileSize) fileSize.textContent = this.formatFileSize(file.size);
            if (fileInfo) fileInfo.style.display = 'block';
            
            // Validate file
            this.validateFile(file);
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
         * Setup file validation
         */
        setupFileValidation: function(fileInput) {
            fileInput.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    AttendanceUI.validateFile(file);
                }
            });
        },
        
        /**
         * Validate uploaded file
         */
        validateFile: function(file) {
            const allowedTypes = ['.xlsx', '.xls', '.csv'];
            const maxSize = 10 * 1024 * 1024; // 10MB
            
            const fileExtension = '.' + file.name.split('.').pop().toLowerCase();
            const validationResult = document.querySelector('.file-validation');
            
            let isValid = true;
            let messages = [];
            
            if (!allowedTypes.includes(fileExtension)) {
                messages.push('Invalid file type. Only Excel (.xlsx, .xls) and CSV files are allowed.');
                isValid = false;
            }
            
            if (file.size > maxSize) {
                messages.push('File size too large. Maximum size is 10MB.');
                isValid = false;
            }
            
            if (validationResult) {
                if (isValid) {
                    validationResult.innerHTML = '<span class="text-success"><i class="fas fa-check"></i> File is valid and ready for upload</span>';
                } else {
                    validationResult.innerHTML = '<span class="text-danger"><i class="fas fa-exclamation-triangle"></i> ' + messages.join('<br>') + '</span>';
                }
                validationResult.style.display = 'block';
            }
            
            // Enable/disable upload button
            const uploadButton = document.querySelector('#upload-button');
            if (uploadButton) {
                uploadButton.disabled = !isValid;
            }
            
            return isValid;
        },
        
        /**
         * Handle biometric file upload
         */
        handleBiometricUpload: function(e) {
            e.preventDefault();
            
            const form = e.target;
            const fileInput = form.querySelector('input[type="file"]');
            const file = fileInput.files[0];
            
            if (!file || !this.validateFile(file)) {
                HRIS.utils.showToast('Please select a valid file', 'error');
                return;
            }
            
            const formData = new FormData();
            formData.append('biometric_file', file);
            formData.append('upload_date', form.querySelector('[name="upload_date"]').value);
            formData.append('site_id', form.querySelector('[name="site_id"]').value);
            
            const uploadProgress = document.querySelector('.upload-progress');
            const progressBar = document.querySelector('.progress-bar');
            
            if (uploadProgress) uploadProgress.style.display = 'block';
            
            // Simulate upload progress (replace with actual progress tracking)
            let progress = 0;
            const progressInterval = setInterval(() => {
                progress += Math.random() * 15;
                if (progress >= 90) {
                    clearInterval(progressInterval);
                }
                if (progressBar) {
                    progressBar.style.width = Math.min(progress, 90) + '%';
                }
            }, 200);
            
            fetch('/admin/attendance/upload-biometric', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                clearInterval(progressInterval);
                if (progressBar) progressBar.style.width = '100%';
                
                if (data.success) {
                    HRIS.utils.showToast('Biometric data uploaded successfully', 'success');
                    this.displayUploadResults(data.results);
                    form.reset();
                } else {
                    HRIS.utils.showToast(data.message || 'Upload failed', 'error');
                }
            })
            .catch(error => {
                clearInterval(progressInterval);
                HRIS.utils.showToast('Upload failed: ' + error.message, 'error');
                console.error('Upload error:', error);
            })
            .finally(() => {
                setTimeout(() => {
                    if (uploadProgress) uploadProgress.style.display = 'none';
                    if (progressBar) progressBar.style.width = '0%';
                }, 1000);
            });
        },
        
        /**
         * Display upload results
         */
        displayUploadResults: function(results) {
            const resultsContainer = document.querySelector('.upload-results');
            if (!resultsContainer || !results) return;
            
            resultsContainer.innerHTML = `
                <div class="alert alert-success">
                    <h6><i class="fas fa-check-circle"></i> Upload Complete</h6>
                    <ul class="mb-0">
                        <li>Records processed: ${results.processed || 0}</li>
                        <li>Records imported: ${results.imported || 0}</li>
                        <li>Records updated: ${results.updated || 0}</li>
                        <li>Records skipped: ${results.skipped || 0}</li>
                    </ul>
                </div>
            `;
            
            if (results.errors && results.errors.length > 0) {
                resultsContainer.innerHTML += `
                    <div class="alert alert-warning">
                        <h6><i class="fas fa-exclamation-triangle"></i> Issues Found</h6>
                        <ul class="mb-0">
                            ${results.errors.map(error => `<li>${error}</li>`).join('')}
                        </ul>
                    </div>
                `;
            }
            
            resultsContainer.style.display = 'block';
        },
        
        /**
         * Setup time corrections functionality
         */
        setupTimeCorrections: function() {
            const correctionButtons = document.querySelectorAll('[data-action="time-correction"]');
            
            correctionButtons.forEach(button => {
                button.addEventListener('click', this.openTimeCorrectionModal.bind(this));
            });
            
            // Handle correction form submissions
            document.addEventListener('submit', function(e) {
                if (e.target.matches('[data-correction-form]')) {
                    e.preventDefault();
                    AttendanceUI.submitTimeCorrection(e.target);
                }
            });
        },
        
        /**
         * Open time correction modal
         */
        openTimeCorrectionModal: function(e) {
            const button = e.currentTarget;
            const employeeId = button.getAttribute('data-employee-id');
            const date = button.getAttribute('data-date');
            const currentTimeIn = button.getAttribute('data-time-in');
            const currentTimeOut = button.getAttribute('data-time-out');
            
            const modal = document.getElementById('time-correction-modal');
            if (!modal) return;
            
            // Populate modal form
            modal.querySelector('[name="employee_id"]').value = employeeId;
            modal.querySelector('[name="correction_date"]').value = date;
            modal.querySelector('[name="current_time_in"]').value = currentTimeIn || '';
            modal.querySelector('[name="current_time_out"]').value = currentTimeOut || '';
            modal.querySelector('[name="corrected_time_in"]').value = currentTimeIn || '';
            modal.querySelector('[name="corrected_time_out"]').value = currentTimeOut || '';
            
            // Show modal (assuming Bootstrap or similar modal system)
            if (typeof bootstrap !== 'undefined') {
                new bootstrap.Modal(modal).show();
            } else {
                modal.classList.add('show');
                modal.style.display = 'block';
            }
        },
        
        /**
         * Submit time correction
         */
        submitTimeCorrection: function(form) {
            const formData = new FormData(form);
            
            HRIS.http.post('/admin/attendance/time-correction', Object.fromEntries(formData))
                .then(response => {
                    if (response.success) {
                        HRIS.utils.showToast('Time correction submitted successfully', 'success');
                        
                        // Close modal
                        const modal = form.closest('.modal');
                        if (modal) {
                            modal.classList.remove('show');
                            modal.style.display = 'none';
                        }
                        
                        // Refresh attendance table
                        this.refreshAttendanceTable();
                    } else {
                        HRIS.utils.showToast(response.message || 'Failed to submit correction', 'error');
                    }
                })
                .catch(error => {
                    HRIS.utils.showToast('Error submitting correction', 'error');
                    console.error('Time correction error:', error);
                });
        },
        
        /**
         * Setup attendance filters
         */
        setupFilters: function() {
            const dateFilter = document.querySelector('[data-filter="date"]');
            const siteFilter = document.querySelector('[data-filter="site"]');
            const statusFilter = document.querySelector('[data-filter="status"]');
            
            [dateFilter, siteFilter, statusFilter].forEach(filter => {
                if (filter) {
                    filter.addEventListener('change', this.applyFilters.bind(this));
                }
            });
            
            // Reset filters button
            const resetButton = document.querySelector('[data-action="reset-filters"]');
            if (resetButton) {
                resetButton.addEventListener('click', this.resetFilters.bind(this));