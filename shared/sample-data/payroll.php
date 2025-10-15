<?php
/**
 * Sample Payroll Data
 * 
 * This file contains sample data for payroll.
 * Used for development and testing purposes.
 * 
 * @package HRIS
 * @subpackage SampleData
 * @version 1.0.0
 */

// Prevent direct script access
if (!defined('HRIS_SYSTEM')) {
    die('Direct access to this file is not allowed.');
}

/**
 * Sample Payroll Records Array
 */
return [
    // First payroll period (period 1: 11-25) for CAO employees
    [
        'id' => 1,
        'payroll_reference' => 'PR-20250911-CAO-P1',
        'employee_id' => 1, // Juan Dela Cruz (CEO)
        'site_id' => 1, // CAO
        'pay_period' => 1, // 11-25
        'pay_month' => 9,
        'pay_year' => 2025,
        'start_date' => '2025-09-11',
        'end_date' => '2025-09-25',
        'payout_date' => '2025-09-30',
        'days_worked' => 11,
        'basic_salary' => 75000.00, // Half-month basic salary
        'gross_pay' => 87500.00, // Basic salary + allowance
        'allowance' => 12500.00, // Half-month allowance
        'overtime_hours' => 0,
        'overtime_pay' => 0.00,
        'sss_contribution' => 1375.00,
        'philhealth_contribution' => 900.00,
        'pagibig_contribution' => 100.00,
        'tax_withheld' => 12500.00,
        'other_deductions' => 0.00,
        'loan_deductions' => 0.00,
        'net_pay' => 72625.00,
        'status' => 'processed',
        'processed_by' => 'System',
        'processed_at' => '2025-09-26 10:00:00',
        'remarks' => '',
        'cost_allocation' => [
            ['site_id' => 2, 'percentage' => 20, 'amount' => 14525.00], // AMC-NE
            ['site_id' => 3, 'percentage' => 20, 'amount' => 14525.00], // WB-LUC
            ['site_id' => 4, 'percentage' => 20, 'amount' => 14525.00], // WC-MLB
            ['site_id' => 5, 'percentage' => 20, 'amount' => 14525.00], // BRV-CAA
            ['site_id' => 6, 'percentage' => 20, 'amount' => 14525.00], // PRM-QZN
        ]
    ],
    [
        'id' => 2,
        'payroll_reference' => 'PR-20250911-CAO-P1',
        'employee_id' => 2, // Maria Santos (CFO)
        'site_id' => 1, // CAO
        'pay_period' => 1, // 11-25
        'pay_month' => 9,
        'pay_year' => 2025,
        'start_date' => '2025-09-11',
        'end_date' => '2025-09-25',
        'payout_date' => '2025-09-30',
        'days_worked' => 11,
        'basic_salary' => 65000.00, // Half-month basic salary
        'gross_pay' => 75000.00, // Basic salary + allowance
        'allowance' => 10000.00, // Half-month allowance
        'overtime_hours' => 0,
        'overtime_pay' => 0.00,
        'sss_contribution' => 1275.00,
        'philhealth_contribution' => 825.00,
        'pagibig_contribution' => 100.00,
        'tax_withheld' => 10500.00,
        'other_deductions' => 0.00,
        'loan_deductions' => 0.00,
        'net_pay' => 62300.00,
        'status' => 'processed',
        'processed_by' => 'System',
        'processed_at' => '2025-09-26 10:00:00',
        'remarks' => '',
        'cost_allocation' => [
            ['site_id' => 7, 'percentage' => 25, 'amount' => 15575.00], // ELT-CAV
            ['site_id' => 8, 'percentage' => 25, 'amount' => 15575.00], // APX-BTG
            ['site_id' => 9, 'percentage' => 25, 'amount' => 15575.00], // VGD-BUL
            ['site_id' => 10, 'percentage' => 25, 'amount' => 15575.00], // SMT-LGN
        ]
    ],
    [
        'id' => 3,
        'payroll_reference' => 'PR-20250911-CAO-P1',
        'employee_id' => 3, // Roberto Reyes (HR Manager)
        'site_id' => 1, // CAO
        'pay_period' => 1, // 11-25
        'pay_month' => 9,
        'pay_year' => 2025,
        'start_date' => '2025-09-11',
        'end_date' => '2025-09-25',
        'payout_date' => '2025-09-30',
        'days_worked' => 11,
        'basic_salary' => 47500.00, // Half-month basic salary
        'gross_pay' => 55000.00, // Basic salary + allowance
        'allowance' => 7500.00, // Half-month allowance
        'overtime_hours' => 0,
        'overtime_pay' => 0.00,
        'sss_contribution' => 1075.00,
        'philhealth_contribution' => 687.50,
        'pagibig_contribution' => 100.00,
        'tax_withheld' => 6500.00,
        'other_deductions' => 0.00,
        'loan_deductions' => 0.00,
        'net_pay' => 46637.50,
        'status' => 'processed',
        'processed_by' => 'System',
        'processed_at' => '2025-09-26 10:00:00',
        'remarks' => '',
        'cost_allocation' => [
            ['site_id' => 11, 'percentage' => 50, 'amount' => 23318.75], // PTR-RZL
            ['site_id' => 12, 'percentage' => 50, 'amount' => 23318.75], // XCL-PMP
        ]
    ],
    
    // First payroll period (period 1: 11-25) for site employees (AMC-NE)
    [
        'id' => 4,
        'payroll_reference' => 'PR-20250911-AMCNE-P1',
        'employee_id' => 11, // John Cruz (Site Supervisor)
        'site_id' => 2, // AMC-NE
        'pay_period' => 1, // 11-25
        'pay_month' => 9,
        'pay_year' => 2025,
        'start_date' => '2025-09-11',
        'end_date' => '2025-09-25',
        'payout_date' => '2025-09-30',
        'days_worked' => 11,
        'basic_salary' => 17500.00, // Half-month basic salary
        'gross_pay' => 19000.00, // Basic salary + allowance
        'allowance' => 1500.00, // Half-month allowance
        'overtime_hours' => 2,
        'overtime_pay' => 266.30, // Based on hourly rate and 1.25 multiplier
        'sss_contribution' => 581.30,
        'philhealth_contribution' => 312.50,
        'pagibig_contribution' => 100.00,
        'tax_withheld' => 1325.00,
        'other_deductions' => 0.00,
        'loan_deductions' => 1000.00,
        'net_pay' => 15947.50,
        'status' => 'processed',
        'processed_by' => 'System',
        'processed_at' => '2025-09-26 10:00:00',
        'remarks' => '',
        'cost_allocation' => []
    ],
    [
        'id' => 5,
        'payroll_reference' => 'PR-20250911-AMCNE-P1',
        'employee_id' => 12, // Sarah Reyes (Administrative Assistant)
        'site_id' => 2, // AMC-NE
        'pay_period' => 1, // 11-25
        'pay_month' => 9,
        'pay_year' => 2025,
        'start_date' => '2025-09-11',
        'end_date' => '2025-09-25',
        'payout_date' => '2025-09-30',
        'days_worked' => 9, // Took 2 days leave
        'basic_salary' => 11363.64, // Prorated for days worked
        'gross_pay' => 12272.73, // Prorated basic salary + allowance
        'allowance' => 909.09, // Prorated allowance
        'overtime_hours' => 0,
        'overtime_pay' => 0.00,
        'sss_contribution' => 400.00,
        'philhealth_contribution' => 225.00,
        'pagibig_contribution' => 100.00,
        'tax_withheld' => 650.00,
        'other_deductions' => 0.00,
        'loan_deductions' => 0.00,
        'net_pay' => 10897.73,
        'status' => 'processed',
        'processed_by' => 'System',
        'processed_at' => '2025-09-26 10:00:00',
        'remarks' => '2 days SIL taken',
        'cost_allocation' => []
    ],
    [
        'id' => 6,
        'payroll_reference' => 'PR-20250911-AMCNE-P1',
        'employee_id' => 13, // Michael Santos (Sales Agent)
        'site_id' => 2, // AMC-NE
        'pay_period' => 1, // 11-25
        'pay_month' => 9,
        'pay_year' => 2025,
        'start_date' => '2025-09-11',
        'end_date' => '2025-09-25',
        'payout_date' => '2025-09-30',
        'days_worked' => 11,
        'basic_salary' => 10000.00, // Half-month basic salary
        'gross_pay' => 12500.00, // Basic salary + allowance
        'allowance' => 2500.00, // Half-month allowance
        'overtime_hours' => 5,
        'overtime_pay' => 379.55, // Based on hourly rate and 1.25 multiplier
        'sss_contribution' => 359.30,
        'philhealth_contribution' => 218.75,
        'pagibig_contribution' => 100.00,
        'tax_withheld' => 450.00,
        'other_deductions' => 0.00,
        'loan_deductions' => 500.00,
        'net_pay' => 11251.50,
        'status' => 'processed',
        'processed_by' => 'System',
        'processed_at' => '2025-09-26 10:00:00',
        'remarks' => '',
        'cost_allocation' => []
    ],
    
    // Second payroll period (period 2: 26-10) for CAO employees
    [
        'id' => 7,
        'payroll_reference' => 'PR-20250926-CAO-P2',
        'employee_id' => 1, // Juan Dela Cruz (CEO)
        'site_id' => 1, // CAO
        'pay_period' => 2, // 26-10
        'pay_month' => 9,
        'pay_year' => 2025,
        'start_date' => '2025-09-26',
        'end_date' => '2025-10-10',
        'payout_date' => '2025-10-15',
        'days_worked' => 10,
        'basic_salary' => 75000.00, // Half-month basic salary
        'gross_pay' => 87500.00, // Basic salary + allowance
        'allowance' => 12500.00, // Half-month allowance
        'overtime_hours' => 0,
        'overtime_pay' => 0.00,
        'sss_contribution' => 1375.00,
        'philhealth_contribution' => 900.00,
        'pagibig_contribution' => 100.00,
        'tax_withheld' => 12500.00,
        'other_deductions' => 0.00,
        'loan_deductions' => 0.00,
        'net_pay' => 72625.00,
        'status' => 'processed',
        'processed_by' => 'System',
        'processed_at' => '2025-10-11 10:00:00',
        'remarks' => '',
        'cost_allocation' => [
            ['site_id' => 2, 'percentage' => 20, 'amount' => 14525.00], // AMC-NE
            ['site_id' => 3, 'percentage' => 20, 'amount' => 14525.00], // WB-LUC
            ['site_id' => 4, 'percentage' => 20, 'amount' => 14525.00], // WC-MLB
            ['site_id' => 5, 'percentage' => 20, 'amount' => 14525.00], // BRV-CAA
            ['site_id' => 6, 'percentage' => 20, 'amount' => 14525.00], // PRM-QZN
        ]
    ],
    [
        'id' => 8,
        'payroll_reference' => 'PR-20250926-CAO-P2',
        'employee_id' => 2, // Maria Santos (CFO)
        'site_id' => 1, // CAO
        'pay_period' => 2, // 26-10
        'pay_month' => 9,
        'pay_year' => 2025,
        'start_date' => '2025-09-26',
        'end_date' => '2025-10-10',
        'payout_date' => '2025-10-15',
        'days_worked' => 10,
        'basic_salary' => 65000.00, // Half-month basic salary
        'gross_pay' => 75000.00, // Basic salary + allowance
        'allowance' => 10000.00, // Half-month allowance
        'overtime_hours' => 0,
        'overtime_pay' => 0.00,
        'sss_contribution' => 1275.00,
        'philhealth_contribution' => 825.00,
        'pagibig_contribution' => 100.00,
        'tax_withheld' => 10500.00,
        'other_deductions' => 0.00,
        'loan_deductions' => 0.00,
        'net_pay' => 62300.00,
        'status' => 'processed',
        'processed_by' => 'System',
        'processed_at' => '2025-10-11 10:00:00',
        'remarks' => '',
        'cost_allocation' => [
            ['site_id' => 7, 'percentage' => 25, 'amount' => 15575.00], // ELT-CAV
            ['site_id' => 8, 'percentage' => 25, 'amount' => 15575.00], // APX-BTG
            ['site_id' => 9, 'percentage' => 25, 'amount' => 15575.00], // VGD-BUL
            ['site_id' => 10, 'percentage' => 25, 'amount' => 15575.00], // SMT-LGN
        ]
    ],
    
    // Second payroll period (period 2: 26-10) for site employees (AMC-NE)
    [
        'id' => 9,
        'payroll_reference' => 'PR-20250926-AMCNE-P2',
        'employee_id' => 11, // John Cruz (Site Supervisor)
        'site_id' => 2, // AMC-NE
        'pay_period' => 2, // 26-10
        'pay_month' => 9,
        'pay_year' => 2025,
        'start_date' => '2025-09-26',
        'end_date' => '2025-10-10',
        'payout_date' => '2025-10-15',
        'days_worked' => 10,
        'basic_salary' => 17500.00, // Half-month basic salary
        'gross_pay' => 19000.00, // Basic salary + allowance
        'allowance' => 1500.00, // Half-month allowance
        'overtime_hours' => 3,
        'overtime_pay' => 399.45, // Based on hourly rate and 1.25 multiplier
        'sss_contribution' => 581.30,
        'philhealth_contribution' => 312.50,
        'pagibig_contribution' => 100.00,
        'tax_withheld' => 1325.00,
        'other_deductions' => 0.00,
        'loan_deductions' => 1000.00,
        'net_pay' => 16080.65,
        'status' => 'processed',
        'processed_by' => 'System',
        'processed_at' => '2025-10-11 10:00:00',
        'remarks' => '',
        'cost_allocation' => []
    ],
    [
        'id' => 10,
        'payroll_reference' => 'PR-20250926-AMCNE-P2',
        'employee_id' => 12, // Sarah Reyes (Administrative Assistant)
        'site_id' => 2, // AMC-NE
        'pay_period' => 2, // 26-10
        'pay_month' => 9,
        'pay_year' => 2025,
        'start_date' => '2025-09-26',
        'end_date' => '2025-10-10',
        'payout_date' => '2025-10-15',
        'days_worked' => 10,
        'basic_salary' => 12500.00, // Half-month basic salary
        'gross_pay' => 13500.00, // Basic salary + allowance
        'allowance' => 1000.00, // Half-month allowance
        'overtime_hours' => 0,
        'overtime_pay' => 0.00,
        'sss_contribution' => 400.00,
        'philhealth_contribution' => 225.00,
        'pagibig_contribution' => 100.00,
        'tax_withheld' => 650.00,
        'other_deductions' => 0.00,
        'loan_deductions' => 0.00,
        'net_pay' => 12125.00,
        'status' => 'processed',
        'processed_by' => 'System',
        'processed_at' => '2025-10-11 10:00:00',
        'remarks' => '',
        'cost_allocation' => []
    ],
    
    // 13th Month Pay for South batch
    [
        'id' => 11,
        'payroll_reference' => 'PR-202511-13TH-SOUTH',
        'employee_id' => 16, // Ricardo Lim (Site Supervisor at WB-LUC)
        'site_id' => 3, // WB-LUC
        'pay_period' => 0, // Special period for 13th month
        'pay_month' => 11,
        'pay_year' => 2025,
        'start_date' => '2025-01-01',
        'end_date' => '2025-10-31',
        'payout_date' => '2025-11-15',
        'days_worked' => 0, // Not applicable for 13th month
        'basic_salary' => 0.00,
        'gross_pay' => 32083.33, // 10/12 of annual basic salary
        'allowance' => 0.00,
        'overtime_hours' => 0,
        'overtime_pay' => 0.00,
        'sss_contribution' => 0.00, // No contributions on 13th month pay
        'philhealth_contribution' => 0.00,
        'pagibig_contribution' => 0.00,
        'tax_withheld' => 1541.67, // Only amount over 90,000 is taxable
        'other_deductions' => 0.00,
        'loan_deductions' => 0.00,
        'net_pay' => 30541.66,
        'status' => 'processed',
        'processed_by' => 'System',
        'processed_at' => '2025-11-10 10:00:00',
        'remarks' => '13th Month Pay (South Batch)',
        'cost_allocation' => []
    ],
    [
        'id' => 12,
        'payroll_reference' => 'PR-202511-13TH-SOUTH',
        'employee_id' => 17, // Patricia Reyes (Administrative Assistant at WB-LUC)
        'site_id' => 3, // WB-LUC
        'pay_period' => 0, // Special period for 13th month
        'pay_month' => 11,
        'pay_year' => 2025,
        'start_date' => '2025-01-01',
        'end_date' => '2025-10-31',
        'payout_date' => '2025-11-15',
        'days_worked' => 0, // Not applicable for 13th month
        'basic_salary' => 0.00,
        'gross_pay' => 22916.67, // 10/12 of annual basic salary
        'allowance' => 0.00,
        'overtime_hours' => 0,
        'overtime_pay' => 0.00,
        'sss_contribution' => 0.00, // No contributions on 13th month pay
        'philhealth_contribution' => 0.00,
        'pagibig_contribution' => 0.00,
        'tax_withheld' => 0.00, // Below 90,000 threshold is tax-exempt
        'other_deductions' => 0.00,
        'loan_deductions' => 0.00,
        'net_pay' => 22916.67,
        'status' => 'processed',
        'processed_by' => 'System',
        'processed_at' => '2025-11-10 10:00:00',
        'remarks' => '13th Month Pay (South Batch)',
        'cost_allocation' => []
    ],
    
    // Final Pay for a resigned employee
    [
        'id' => 13,
        'payroll_reference' => 'PR-202512-FINAL-G24002',
        'employee_id' => 24, // Gabriel Diaz (Resigned Sales Agent at WC-MLB)
        'site_id' => 4, // WC-MLB
        'pay_period' => 0, // Special period for final pay
        'pay_month' => 12,
        'pay_year' => 2025,
        'start_date' => '2025-12-01',
        'end_date' => '2025-12-15',
        'payout_date' => '2026-01-15', // One month after resignation
        'days_worked' => 10, // Worked 10 days in December
        'basic_salary' => 8333.33, // Prorated basic salary for days worked
        'gross_pay' => 12500.00, // Basic salary + allowance + unused leave
        'allowance' => 2083.33, // Prorated allowance for days worked
        'overtime_hours' => 0,
        'overtime_pay' => 0.00,
        'unused_leave_credits' => 2.5, // Unused leave credits
        'unused_leave_pay' => 2083.34, // Monetary value of unused leave
        'sss_contribution' => 330.00,
        'philhealth_contribution' => 200.00,
        'pagibig_contribution' => 100.00,
        'tax_withheld' => 400.00,
        'other_deductions' => 0.00,
        'loan_deductions' => 1500.00, // Outstanding loan balance
        'net_pay' => 9970.00,
        'status' => 'processed',
        'processed_by' => 'System',
        'processed_at' => '2026-01-10 10:00:00',
        'remarks' => 'Final Pay (Resigned: 2024-12-15)',
        'cost_allocation' => []
    ],
    
    // Sample current payroll period (period 1: 11-25) for CAO employees
    [
        'id' => 14,
        'payroll_reference' => 'PR-20251011-CAO-P1',
        'employee_id' => 1, // Juan Dela Cruz (CEO)
        'site_id' => 1, // CAO
        'pay_period' => 1, // 11-25
        'pay_month' => 10,
        'pay_year' => 2025,
        'start_date' => '2025-10-11',
        'end_date' => '2025-10-25',
        'payout_date' => '2025-10-30',
        'days_worked' => 11,
        'basic_salary' => 75000.00, // Half-month basic salary
        'gross_pay' => 87500.00, // Basic salary + allowance
        'allowance' => 12500.00, // Half-month allowance
        'overtime_hours' => 0,
        'overtime_pay' => 0.00,
        'sss_contribution' => 1375.00,
        'philhealth_contribution' => 900.00,
        'pagibig_contribution' => 100.00,
        'tax_withheld' => 12500.00,
        'other_deductions' => 0.00,
        'loan_deductions' => 0.00,
        'net_pay' => 72625.00,
        'status' => 'pending', // Current period, not yet processed
        'processed_by' => null,
        'processed_at' => null,
        'remarks' => '',
        'cost_allocation' => [
            ['site_id' => 2, 'percentage' => 20, 'amount' => 14525.00], // AMC-NE
            ['site_id' => 3, 'percentage' => 20, 'amount' => 14525.00], // WB-LUC
            ['site_id' => 4, 'percentage' => 20, 'amount' => 14525.00], // WC-MLB
            ['site_id' => 5, 'percentage' => 20, 'amount' => 14525.00], // BRV-CAA
            ['site_id' => 6, 'percentage' => 20, 'amount' => 14525.00], // PRM-QZN
        ]
    ],
    
    // Add incentive payment records
    [
        'id' => 15,
        'payroll_reference' => 'PR-202508-INC-SALES',
        'employee_id' => 13, // Michael Santos (Sales Agent at AMC-NE)
        'site_id' => 2, // AMC-NE
        'pay_period' => 0, // Special period for incentives
        'pay_month' => 8,
        'pay_year' => 2025,
        'start_date' => '2025-08-01',
        'end_date' => '2025-08-31',
        'payout_date' => '2025-09-05',
        'days_worked' => 0, // Not applicable for incentives
        'basic_salary' => 0.00,
        'gross_pay' => 5000.00, // Sales incentive amount
        'allowance' => 0.00,
        'overtime_hours' => 0,
        'overtime_pay' => 0.00,
        'sss_contribution' => 0.00,
        'philhealth_contribution' => 0.00,
        'pagibig_contribution' => 0.00,
        'tax_withheld' => 500.00,
        'other_deductions' => 0.00,
        'loan_deductions' => 0.00,
        'net_pay' => 4500.00,
        'status' => 'processed',
        'processed_by' => 'System',
        'processed_at' => '2025-09-01 10:00:00',
        'remarks' => 'Sales Incentive - August 2025',
        'cost_allocation' => []
    ],
    [
        'id' => 16,
        'payroll_reference' => 'PR-202508-INC-SALES',
        'employee_id' => 18, // Javier Martinez (Sales Agent at WB-LUC)
        'site_id' => 3, // WB-LUC
        'pay_period' => 0, // Special period for incentives
        'pay_month' => 8,
        'pay_year' => 2025,
        'start_date' => '2025-08-01',
        'end_date' => '2025-08-31',
        'payout_date' => '2025-09-05',
        'days_worked' => 0, // Not applicable for incentives
        'basic_salary' => 0.00,
        'gross_pay' => 6000.00, // Sales incentive amount
        'allowance' => 0.00,
        'overtime_hours' => 0,
        'overtime_pay' => 0.00,
        'sss_contribution' => 0.00,
        'philhealth_contribution' => 0.00,
        'pagibig_contribution' => 0.00,
        'tax_withheld' => 600.00,
        'other_deductions' => 0.00,
        'loan_deductions' => 0.00,
        'net_pay' => 5400.00,
        'status' => 'processed',
        'processed_by' => 'System',
        'processed_at' => '2025-09-01 10:00:00',
        'remarks' => 'Sales Incentive - August 2025',
        'cost_allocation' => []
    ]
];