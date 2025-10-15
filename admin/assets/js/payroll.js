/**
 * HRIS Admin Portal - Payroll Management JavaScript
 * Handles payroll calculations, processing, and management functions
 */

(function() {
    'use strict';
    
    // Payroll configuration
    const PAYROLL_CONFIG = {
        periods: {
            P1: { start: 11, end: 25, payoutDay: 30 }, // 11th-25th, payout last day of month
            P2: { start: 26, end: 10, payoutDay: 15 }  // 26th-10th, payout 15th
        },
        government: {
            sss: { employee: 0.045, employer: 0.085, ceiling: 25000 },
            philhealth: { employee: 0.0175, employer: 0.0175, ceiling: 70000 },
            pagibig: { employee: 100, employer: 100, ceiling: 5000 } // Fixed amounts for basic
        },
        tax: {
            brackets: [
                { min: 0, max: 250000, rate: 0, base: 0 },
                { min: 250000, max: 400000, rate: 0.20, base: 0 },
                { min: 400000, max: 800000, rate: 0.25, base: 30000 },
                { min: 800000, max: 2000000, rate: 0.30, base: 130000 },
                { min: 2000000, max: 8000000, rate: 0.32, base: 490000 },
                { min: 8000000, max: Infinity, rate: 0.35, base: 2410000 }
            ]
        }
    };
    
    // Payroll calculator object
    window.PayrollCalculator = {
        
        /**
         * Calculate basic pay for a period
         */
        calculateBasicPay: function(monthlySalary, daysWorked, totalDaysInPeriod = 15) {
            if (!monthlySalary || !daysWorked) return 0;
            
            const dailyRate = monthlySalary / 30; // Assuming 30-day month
            const periodRate = dailyRate * totalDaysInPeriod;
            const actualPay = dailyRate * daysWorked;
            
            return Math.min(actualPay, periodRate);
        },
        
        /**
         * Calculate overtime pay
         */
        calculateOvertimePay: function(dailyRate, overtimeHours, overtimeType = 'regular') {
            if (!dailyRate || !overtimeHours) return 0;
            
            const hourlyRate = dailyRate / 8;
            const overtimeRates = {
                regular: 1.25,      // 125% for regular OT
                night: 1.375,       // 137.5% for night differential
                holiday: 2.0,       // 200% for regular holiday
                specialHoliday: 1.3 // 130% for special holiday
            };
            
            const rate = overtimeRates[overtimeType] || overtimeRates.regular;
            return hourlyRate * overtimeHours * rate;
        },
        
        /**
         * Calculate night differential
         */
        calculateNightDifferential: function(dailyRate, nightHours) {
            if (!dailyRate || !nightHours) return 0;
            
            const hourlyRate = dailyRate / 8;
            return hourlyRate * nightHours * 0.10; // 10% night differential
        },
        
        /**
         * Calculate holiday pay
         */
        calculateHolidayPay: function(dailyRate, holidayType = 'regular') {
            if (!dailyRate) return 0;
            
            const holidayRates = {
                regular: 2.0,    // 200% for regular holiday
                special: 1.3     // 130% for special non-working holiday
            };
            
            const rate = holidayRates[holidayType] || holidayRates.regular;
            return dailyRate * rate;
        },
        
        /**
         * Calculate SSS contribution
         */
        calculateSSS: function(monthlySalary) {
            const salary = Math.min(monthlySalary, PAYROLL_CONFIG.government.sss.ceiling);
            const employeeShare = salary * PAYROLL_CONFIG.government.sss.employee;
            const employerShare = salary * PAYROLL_CONFIG.government.sss.employer;
            
            return {
                employee: Math.round(employeeShare * 100) / 100,
                employer: Math.round(employerShare * 100) / 100,
                total: Math.round((employeeShare + employerShare) * 100) / 100
            };
        },
        
        /**
         * Calculate PhilHealth contribution
         */
        calculatePhilHealth: function(monthlySalary) {
            const salary = Math.min(monthlySalary, PAYROLL_CONFIG.government.philhealth.ceiling);
            const employeeShare = salary * PAYROLL_CONFIG.government.philhealth.employee;
            const employerShare = salary * PAYROLL_CONFIG.government.philhealth.employer;
            
            return {
                employee: Math.round(employeeShare * 100) / 100,
                employer: Math.round(employerShare * 100) / 100,
                total: Math.round((employeeShare + employerShare) * 100) / 100
            };
        },
        
        /**
         * Calculate Pag-IBIG contribution
         */
        calculatePagIBIG: function(monthlySalary) {
            const salary = Math.min(monthlySalary, PAYROLL_CONFIG.government.pagibig.ceiling);
            let employeeShare, employerShare;
            
            if (salary <= 1500) {
                employeeShare = salary * 0.01; // 1%
                employerShare = salary * 0.02; // 2%
            } else {
                employeeShare = Math.min(salary * 0.02, 100); // 2% capped at 100
                employerShare = Math.min(salary * 0.02, 100); // 2% capped at 100
            }
            
            return {
                employee: Math.round(employeeShare * 100) / 100,
                employer: Math.round(employerShare * 100) / 100,
                total: Math.round((employeeShare + employerShare) * 100) / 100
            };
        },
        
        /**
         * Calculate withholding tax
         */
        calculateWithholdingTax: function(annualSalary, exemptions = 0) {
            const taxableIncome = Math.max(0, annualSalary - (exemptions * 50000)); // 50k per exemption
            
            let tax = 0;
            for (let bracket of PAYROLL_CONFIG.tax.brackets) {
                if (taxableIncome > bracket.min) {
                    const taxableAmount = Math.min(taxableIncome, bracket.max) - bracket.min;
                    tax = bracket.base + (taxableAmount * bracket.rate);
                } else {
                    break;
                }
            }
            
            return Math.round(tax * 100) / 100;
        },
        
        /**
         * Calculate 13th month pay
         */
        calculate13thMonth: function(totalBasicPay) {
            return Math.round(totalBasicPay * 100) / 100;
        },
        
        /**
         * Calculate Service Incentive Leave (SIL) monetization
         */
        calculateSIL: function(dailyRate, unusedSILDays) {
            if (!dailyRate || !unusedSILDays) return 0;
            return dailyRate * unusedSILDays;
        },
        
        /**
         * Calculate final pay/backpay
         */
        calculateFinalPay: function(employee, resignationDate) {
            const dailyRate = employee.monthlySalary / 30;
            const lastWorkingDay = new Date(resignationDate);
            const payPeriodStart = this.getPayPeriodStart(lastWorkingDay);
            const daysWorked = this.calculateDaysWorked(payPeriodStart, lastWorkingDay);
            
            const basicPay = this.calculateBasicPay(employee.monthlySalary, daysWorked);
            const overtimePay = employee.overtimeHours ? this.calculateOvertimePay(dailyRate, employee.overtimeHours) : 0;
            const unusedLeave = employee.unusedLeave ? this.calculateSIL(dailyRate, employee.unusedLeave) : 0;
            
            const grossPay = basicPay + overtimePay + unusedLeave;
            const deductions = this.calculateDeductions(employee.monthlySalary, employee.loans || 0);
            
            return {
                basicPay: basicPay,
                overtimePay: overtimePay,
                unusedLeave: unusedLeave,
                grossPay: grossPay,
                deductions: deductions,
                netPay: grossPay - deductions.total
            };
        },
        
        /**
         * Calculate all deductions
         */
        calculateDeductions: function(monthlySalary, loans = 0) {
            const sss = this.calculateSSS(monthlySalary);
            const philhealth = this.calculatePhilHealth(monthlySalary);
            const pagibig = this.calculatePagIBIG(monthlySalary);
            const withholdingTax = this.calculateWithholdingTax(monthlySalary * 12) / 24; // Semi-monthly
            
            return {
                sss: sss.employee,
                philhealth: philhealth.employee,
                pagibig: pagibig.employee,
                withholdingTax: withholdingTax,
                loans: loans,
                total: sss.employee + philhealth.employee + pagibig.employee + withholdingTax + loans
            };
        },
        
        /**
         * Get pay period start date
         */
        getPayPeriodStart: function(date) {
            const day = date.getDate();
            let periodStart;
            
            if (day >= 11 && day <= 25) {
                // P1 period
                periodStart = new Date(date.getFullYear(), date.getMonth(), 11);
            } else if (day >= 26) {
                // P2 period (current month)
                periodStart = new Date(date.getFullYear(), date.getMonth(), 26);
            } else {
                // P2 period (previous month)
                periodStart = new Date(date.getFullYear(), date.getMonth() - 1, 26);
            }
            
            return periodStart;
        },
        
        /**
         * Calculate days worked between two dates
         */
        calculateDaysWorked: function(startDate, endDate) {
            const start = new Date(startDate);
            const end = new Date(endDate);
            const diffTime = Math.abs(end - start);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1; // Include both start and end dates
            
            return diffDays;
        },
        
        /**
         * Get next payout date
         */
        getNextPayoutDate: function(period) {
            const today = new Date();
            const currentMonth = today.getMonth();
            const currentYear = today.getFullYear();
            let payoutDate;
            
            if (period === 'P1') {
                // Last day of current month
                payoutDate = new Date(currentYear, currentMonth + 1, 0);
            } else {
                // 15th of current month
                payoutDate = new Date(currentYear, currentMonth, 15);
            }
            
            // Adjust for weekends and holidays
            payoutDate = this.adjustForBusinessDay(payoutDate);
            
            return payoutDate;
        },
        
        /**
         * Adjust date to previous business day if it falls on weekend/holiday
         */
        adjustForBusinessDay: function(date) {
            const day = date.getDay();
            
            // If Sunday (0), move to Friday
            if (day === 0) {
                date.setDate(date.getDate() - 2);
            }
            // If Saturday (6), move to Friday
            else if (day === 6) {
                date.setDate(date.getDate() - 1);
            }
            
            // TODO: Check against holiday calendar
            
            return date;
        }
    };
    
    // Payroll UI handlers
    window.PayrollUI = {
        
        /**
         * Initialize payroll forms and handlers
         */
        init: function() {
            this.setupCalculationHandlers();
            this.setupFormValidation();
            this.setupBulkActions();
            this.setupSiteSelection();
            this.setupCAOAllocation();
            
            console.log('Payroll UI initialized');
        },
        
        /**
         * Setup real-time calculation handlers
         */
        setupCalculationHandlers: function() {
            // Basic salary calculation
            document.addEventListener('input', function(e) {
                if (e.target.matches('[data-calculate="basic-pay"]')) {
                    PayrollUI.calculateBasicPayPreview(e.target);
                }
                
                if (e.target.matches('[data-calculate="overtime"]')) {
                    PayrollUI.calculateOvertimePreview(e.target);
                }
                
                if (e.target.matches('[data-calculate="deductions"]')) {
                    PayrollUI.calculateDeductionsPreview(e.target);
                }
            });
        },
        
        /**
         * Calculate basic pay preview
         */
        calculateBasicPayPreview: function(input) {
            const form = input.closest('form');
            const salary = parseFloat(form.querySelector('[name="monthly_salary"]').value) || 0;
            const daysWorked = parseFloat(form.querySelector('[name="days_worked"]').value) || 0;
            
            const basicPay = PayrollCalculator.calculateBasicPay(salary, daysWorked);
            const preview = form.querySelector('[data-preview="basic-pay"]');
            
            if (preview) {
                preview.textContent = HRIS.utils.formatCurrency(basicPay);
            }
        },
        
        /**
         * Calculate overtime preview
         */
        calculateOvertimePreview: function(input) {
            const form = input.closest('form');
            const salary = parseFloat(form.querySelector('[name="monthly_salary"]').value) || 0;
            const overtimeHours = parseFloat(form.querySelector('[name="overtime_hours"]').value) || 0;
            const overtimeType = form.querySelector('[name="overtime_type"]').value || 'regular';
            
            const dailyRate = salary / 30;
            const overtimePay = PayrollCalculator.calculateOvertimePay(dailyRate, overtimeHours, overtimeType);
            const preview = form.querySelector('[data-preview="overtime-pay"]');
            
            if (preview) {
                preview.textContent = HRIS.utils.formatCurrency(overtimePay);
            }
        },
        
        /**
         * Calculate deductions preview
         */
        calculateDeductionsPreview: function(input) {
            const form = input.closest('form');
            const salary = parseFloat(form.querySelector('[name="monthly_salary"]').value) || 0;
            const loans = parseFloat(form.querySelector('[name="loans"]').value) || 0;
            
            const deductions = PayrollCalculator.calculateDeductions(salary, loans);
            
            // Update individual deduction previews
            const previews = {
                'sss': deductions.sss,
                'philhealth': deductions.philhealth,
                'pagibig': deductions.pagibig,
                'tax': deductions.withholdingTax,
                'loans': deductions.loans,
                'total': deductions.total
            };
            
            Object.keys(previews).forEach(key => {
                const preview = form.querySelector(`[data-preview="${key}-deduction"]`);
                if (preview) {
                    preview.textContent = HRIS.utils.formatCurrency(previews[key]);
                }
            });
        },
        
        /**
         * Setup form validation
         */
        setupFormValidation: function() {
            const payrollForms = document.querySelectorAll('[data-payroll-form]');
            
            payrollForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    if (!PayrollUI.validatePayrollForm(this)) {
                        e.preventDefault();
                    }
                });
            });
        },
        
        /**
         * Validate payroll form
         */
        validatePayrollForm: function(form) {
            let isValid = true;
            const requiredFields = form.querySelectorAll('[data-required]');
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    this.showFieldError(field, 'This field is required');
                    isValid = false;
                } else {
                    this.clearFieldError(field);
                }
            });
            
            // Validate salary ranges
            const salaryField = form.querySelector('[name="monthly_salary"]');
            if (salaryField && salaryField.value) {
                const salary = parseFloat(salaryField.value);
                if (salary < 0) {
                    this.showFieldError(salaryField, 'Salary cannot be negative');
                    isValid = false;
                } else if (salary > 1000000) {
                    this.showFieldError(salaryField, 'Please verify this salary amount');
                }
            }
            
            // Validate days worked
            const daysField = form.querySelector('[name="days_worked"]');
            if (daysField && daysField.value) {
                const days = parseFloat(daysField.value);
                if (days < 0 || days > 31) {
                    this.showFieldError(daysField, 'Days worked must be between 0 and 31');
                    isValid = false;
                }
            }
            
            return isValid;
        },
        
        /**
         * Show field error
         */
        showFieldError: function(field, message) {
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
         * Clear field error
         */
        clearFieldError: function(field) {
            field.classList.remove('is-invalid');
            const feedback = field.parentElement.querySelector('.invalid-feedback');
            if (feedback) {
                feedback.remove();
            }
        },
        
        /**
         * Setup bulk actions for payroll processing
         */
        setupBulkActions: function() {
            const bulkCheckboxes = document.querySelectorAll('[data-bulk-select]');
            const bulkActions = document.querySelector('[data-bulk-actions]');
            
            if (bulkCheckboxes.length === 0 || !bulkActions) return;
            
            // Master checkbox handler
            const masterCheckbox = document.querySelector('[data-bulk-select-all]');
            if (masterCheckbox) {
                masterCheckbox.addEventListener('change', function() {
                    bulkCheckboxes.forEach(checkbox => {
                        checkbox.checked = this.checked;
                    });
                    PayrollUI.updateBulkActions();
                });
            }
            
            // Individual checkbox handlers
            bulkCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    PayrollUI.updateBulkActions();
                });
            });
        },
        
        /**
         * Update bulk actions visibility and count
         */
        updateBulkActions: function() {
            const selectedCheckboxes = document.querySelectorAll('[data-bulk-select]:checked');
            const bulkActions = document.querySelector('[data-bulk-actions]');
            const countElement = document.querySelector('[data-selected-count]');
            
            if (!bulkActions) return;
            
            if (selectedCheckboxes.length > 0) {
                bulkActions.classList.add('show');
                if (countElement) {
                    countElement.textContent = selectedCheckboxes.length;
                }
            } else {
                bulkActions.classList.remove('show');
            }
        },
        
        /**
         * Setup site selection functionality
         */
        setupSiteSelection: function() {
            const siteSelector = document.querySelector('[data-site-selector]');
            if (!siteSelector) return;
            
            siteSelector.addEventListener('change', function() {
                const siteId = this.value;
                PayrollUI.loadSitePayrollData(siteId);
            });
        },
        
        /**
         * Load payroll data for specific site
         */
        loadSitePayrollData: function(siteId) {
            if (!siteId) return;
            
            const container = document.querySelector('[data-site-payroll-container]');
            if (!container) return;
            
            HRIS.loading.show(container, 'Loading payroll data...');
            
            HRIS.http.get('/admin/payroll/site/' + siteId)
                .then(response => {
                    this.renderSitePayrollData(response.data);
                })
                .catch(error => {
                    HRIS.utils.showToast('Error loading payroll data', 'error');
                    console.error('Payroll data error:', error);
                })
                .finally(() => {
                    HRIS.loading.hide(container);
                });
        },
        
        /**
         * Render site payroll data
         */
        renderSitePayrollData: function(data) {
            const container = document.querySelector('[data-site-payroll-container]');
            if (!container || !data) return;
            
            // Update employee count
            const employeeCount = container.querySelector('[data-employee-count]');
            if (employeeCount) {
                employeeCount.textContent = data.employees ? data.employees.length : 0;
            }
            
            // Update total amount
            const totalAmount = container.querySelector('[data-total-amount]');
            if (totalAmount && data.totalAmount) {
                totalAmount.textContent = HRIS.utils.formatCurrency(data.totalAmount);
            }
            
            // Update status
            const status = container.querySelector('[data-payroll-status]');
            if (status && data.status) {
                status.textContent = data.status;
                status.className = `status-indicator ${data.status.toLowerCase()}`;
            }
        },
        
        /**
         * Setup CAO allocation functionality
         */
        setupCAOAllocation: function() {
            const allocationInputs = document.querySelectorAll('[data-cao-allocation]');
            
            allocationInputs.forEach(input => {
                input.addEventListener('input', function() {
                    PayrollUI.validateAllocationTotal();
                    PayrollUI.updateAllocationDisplay();
                });
            });
        },
        
        /**
         * Validate that allocation totals 100%
         */
        validateAllocationTotal: function() {
            const inputs = document.querySelectorAll('[data-cao-allocation]');
            let total = 0;
            
            inputs.forEach(input => {
                const value = parseFloat(input.value) || 0;
                total += value;
            });
            
            const totalDisplay = document.querySelector('[data-allocation-total]');
            if (totalDisplay) {
                totalDisplay.textContent = total.toFixed(1) + '%';
                
                if (Math.abs(total - 100) < 0.1) {
                    totalDisplay.classList.remove('text-danger', 'text-warning');
                    totalDisplay.classList.add('text-success');
                } else if (total > 100) {
                    totalDisplay.classList.remove('text-success', 'text-warning');
                    totalDisplay.classList.add('text-danger');
                } else {
                    totalDisplay.classList.remove('text-success', 'text-danger');
                    totalDisplay.classList.add('text-warning');
                }
            }
            
            return Math.abs(total - 100) < 0.1;
        },
        
        /**
         * Update allocation display bars
         */
        updateAllocationDisplay: function() {
            const inputs = document.querySelectorAll('[data-cao-allocation]');
            
            inputs.forEach(input => {
                const percentage = parseFloat(input.value) || 0;
                const bar = input.closest('tr').querySelector('.percentage-fill');
                const display = input.closest('tr').querySelector('.percentage-value');
                
                if (bar) {
                    bar.style.width = Math.min(percentage, 100) + '%';
                }
                
                if (display) {
                    display.textContent = percentage.toFixed(1) + '%';
                }
            });
        }
    };
    
    // Initialize when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        if (document.body.classList.contains('payroll-page')) {
            PayrollUI.init();
        }
    });
    
    // Export to global scope
    window.PayrollCalculator = PayrollCalculator;
    window.PayrollUI = PayrollUI;
    
})();