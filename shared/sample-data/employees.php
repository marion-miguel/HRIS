<?php
/**
 * Sample Employees Data
 * 
 * This file contains sample data for employees.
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
 * Sample Employees Array
 */
return [
    // CAO (Central Admin Office) Employees - ID starts with 800
    [
        'id' => 1,
        'employee_id' => '800001',
        'first_name' => 'Juan',
        'middle_name' => 'Manuel',
        'last_name' => 'Dela Cruz',
        'email' => 'jmdelacruz@example.com',
        'phone' => '09171234567',
        'position' => 'Chief Executive Officer',
        'department' => 'Executive',
        'site_id' => 1, // CAO
        'date_hired' => '2018-06-15',
        'employment_status' => 'Regular',
        'sss_number' => '33-1234567-8',
        'tin_number' => '123-456-789-000',
        'philhealth_number' => '01-234567890-1',
        'pagibig_number' => '1234-5678-9012',
        'bank_account' => '1234567890',
        'basic_salary' => 150000.00,
        'allowance' => 25000.00,
        'role' => 'admin',
        'status' => 'active',
        'cost_allocation' => [
            ['site_id' => 2, 'percentage' => 20], // AMC-NE
            ['site_id' => 3, 'percentage' => 20], // WB-LUC
            ['site_id' => 4, 'percentage' => 20], // WC-MLB
            ['site_id' => 5, 'percentage' => 20], // BRV-CAA
            ['site_id' => 6, 'percentage' => 20], // PRM-QZN
        ]
    ],
    [
        'id' => 2,
        'employee_id' => '800002',
        'first_name' => 'Maria',
        'middle_name' => 'Teresa',
        'last_name' => 'Santos',
        'email' => 'mtsantos@example.com',
        'phone' => '09187654321',
        'position' => 'Chief Financial Officer',
        'department' => 'Finance',
        'site_id' => 1, // CAO
        'date_hired' => '2018-07-01',
        'employment_status' => 'Regular',
        'sss_number' => '33-7654321-8',
        'tin_number' => '234-567-890-000',
        'philhealth_number' => '02-345678901-2',
        'pagibig_number' => '2345-6789-0123',
        'bank_account' => '2345678901',
        'basic_salary' => 130000.00,
        'allowance' => 20000.00,
        'role' => 'admin',
        'status' => 'active',
        'cost_allocation' => [
            ['site_id' => 7, 'percentage' => 25], // ELT-CAV
            ['site_id' => 8, 'percentage' => 25], // APX-BTG
            ['site_id' => 9, 'percentage' => 25], // VGD-BUL
            ['site_id' => 10, 'percentage' => 25], // SMT-LGN
        ]
    ],
    [
        'id' => 3,
        'employee_id' => '800003',
        'first_name' => 'Roberto',
        'middle_name' => 'Carlos',
        'last_name' => 'Reyes',
        'email' => 'rcreyes@example.com',
        'phone' => '09198765432',
        'position' => 'HR Manager',
        'department' => 'Human Resources',
        'site_id' => 1, // CAO
        'date_hired' => '2018-08-15',
        'employment_status' => 'Regular',
        'sss_number' => '33-8765432-1',
        'tin_number' => '345-678-901-000',
        'philhealth_number' => '03-456789012-3',
        'pagibig_number' => '3456-7890-1234',
        'bank_account' => '3456789012',
        'basic_salary' => 95000.00,
        'allowance' => 15000.00,
        'role' => 'admin',
        'status' => 'active',
        'cost_allocation' => [
            ['site_id' => 11, 'percentage' => 50], // PTR-RZL
            ['site_id' => 12, 'percentage' => 50], // XCL-PMP
        ]
    ],
    [
        'id' => 4,
        'employee_id' => '800004',
        'first_name' => 'Ana',
        'middle_name' => 'Maria',
        'last_name' => 'Gonzales',
        'email' => 'amgonzales@example.com',
        'phone' => '09209876543',
        'position' => 'Payroll Specialist',
        'department' => 'Finance',
        'site_id' => 1, // CAO
        'date_hired' => '2019-01-10',
        'employment_status' => 'Regular',
        'sss_number' => '33-9876543-2',
        'tin_number' => '456-789-012-000',
        'philhealth_number' => '04-567890123-4',
        'pagibig_number' => '4567-8901-2345',
        'bank_account' => '4567890123',
        'basic_salary' => 45000.00,
        'allowance' => 5000.00,
        'role' => 'admin',
        'status' => 'active',
        'cost_allocation' => [
            ['site_id' => 13, 'percentage' => 100], // DMD-NCE
        ]
    ],
    [
        'id' => 5,
        'employee_id' => '800005',
        'first_name' => 'Carlos',
        'middle_name' => 'Miguel',
        'last_name' => 'Lopez',
        'email' => 'cmlopez@example.com',
        'phone' => '09219876543',
        'position' => 'IT Manager',
        'department' => 'Information Technology',
        'site_id' => 1, // CAO
        'date_hired' => '2019-02-15',
        'employment_status' => 'Regular',
        'sss_number' => '34-0987654-3',
        'tin_number' => '567-890-123-000',
        'philhealth_number' => '05-678901234-5',
        'pagibig_number' => '5678-9012-3456',
        'bank_account' => '5678901234',
        'basic_salary' => 85000.00,
        'allowance' => 10000.00,
        'role' => 'admin',
        'status' => 'active',
        'cost_allocation' => [
            ['site_id' => 14, 'percentage' => 30], // SPR-ILO
            ['site_id' => 15, 'percentage' => 30], // CRL-DVS
            ['site_id' => 16, 'percentage' => 40], // TRS-CDO
        ]
    ],
    [
        'id' => 6,
        'employee_id' => '800006',
        'first_name' => 'Elena',
        'middle_name' => 'Sofia',
        'last_name' => 'Martinez',
        'email' => 'esmartinez@example.com',
        'phone' => '09229876543',
        'position' => 'Executive Assistant',
        'department' => 'Executive',
        'site_id' => 1, // CAO
        'date_hired' => '2019-03-10',
        'employment_status' => 'Regular',
        'sss_number' => '34-1098765-4',
        'tin_number' => '678-901-234-000',
        'philhealth_number' => '06-789012345-6',
        'pagibig_number' => '6789-0123-4567',
        'bank_account' => '6789012345',
        'basic_salary' => 40000.00,
        'allowance' => 5000.00,
        'role' => 'employee',
        'status' => 'active',
        'cost_allocation' => [
            ['site_id' => 17, 'percentage' => 50], // UNQ-GEN
            ['site_id' => 18, 'percentage' => 50], // OCN-ZMB
        ]
    ],
    [
        'id' => 7,
        'employee_id' => '800007',
        'first_name' => 'Rafael',
        'middle_name' => 'Antonio',
        'last_name' => 'Tan',
        'email' => 'ratan@example.com',
        'phone' => '09239876543',
        'position' => 'Marketing Manager',
        'department' => 'Marketing',
        'site_id' => 1, // CAO
        'date_hired' => '2019-04-15',
        'employment_status' => 'Regular',
        'sss_number' => '34-2109876-5',
        'tin_number' => '789-012-345-000',
        'philhealth_number' => '07-890123456-7',
        'pagibig_number' => '7890-1234-5678',
        'bank_account' => '7890123456',
        'basic_salary' => 80000.00,
        'allowance' => 10000.00,
        'role' => 'manager',
        'status' => 'active',
        'cost_allocation' => [
            ['site_id' => 19, 'percentage' => 30], // ZDC-DAV
            ['site_id' => 20, 'percentage' => 30], // QST-BCL
            ['site_id' => 21, 'percentage' => 40], // PNX-TAG
        ]
    ],
    [
        'id' => 8,
        'employee_id' => '800008',
        'first_name' => 'Sofia',
        'middle_name' => 'Isabella',
        'last_name' => 'Mendoza',
        'email' => 'simendoza@example.com',
        'phone' => '09249876543',
        'position' => 'Operations Manager',
        'department' => 'Operations',
        'site_id' => 1, // CAO
        'date_hired' => '2019-05-20',
        'employment_status' => 'Regular',
        'sss_number' => '34-3210987-6',
        'tin_number' => '890-123-456-000',
        'philhealth_number' => '08-901234567-8',
        'pagibig_number' => '8901-2345-6789',
        'bank_account' => '8901234567',
        'basic_salary' => 85000.00,
        'allowance' => 12000.00,
        'role' => 'manager',
        'status' => 'active',
        'cost_allocation' => [
            ['site_id' => 22, 'percentage' => 20], // BLZ-NAG
            ['site_id' => 23, 'percentage' => 20], // SRG-LPU
            ['site_id' => 24, 'percentage' => 20], // PLS-BTN
            ['site_id' => 25, 'percentage' => 20], // RDN-TRL
            ['site_id' => 26, 'percentage' => 20], // CRN-DPL
        ]
    ],
    [
        'id' => 9,
        'employee_id' => '800009',
        'first_name' => 'Miguel',
        'middle_name' => 'Angel',
        'last_name' => 'Villanueva',
        'email' => 'mavillanueva@example.com',
        'phone' => '09259876543',
        'position' => 'Financial Analyst',
        'department' => 'Finance',
        'site_id' => 1, // CAO
        'date_hired' => '2019-06-15',
        'employment_status' => 'Regular',
        'sss_number' => '34-4321098-7',
        'tin_number' => '901-234-567-000',
        'philhealth_number' => '09-012345678-9',
        'pagibig_number' => '9012-3456-7890',
        'bank_account' => '9012345678',
        'basic_salary' => 60000.00,
        'allowance' => 8000.00,
        'role' => 'employee',
        'status' => 'active',
        'cost_allocation' => [
            ['site_id' => 27, 'percentage' => 35], // PRM-DGP
            ['site_id' => 28, 'percentage' => 30], // DRV-CBU
            ['site_id' => 29, 'percentage' => 35], // DCM-TRK
        ]
    ],
    [
        'id' => 10,
        'employee_id' => '800010',
        'first_name' => 'Isabella',
        'middle_name' => 'Gabriela',
        'last_name' => 'Garcia',
        'email' => 'iggarcia@example.com',
        'phone' => '09269876543',
        'position' => 'HR Specialist',
        'department' => 'Human Resources',
        'site_id' => 1, // CAO
        'date_hired' => '2019-07-20',
        'employment_status' => 'Regular',
        'sss_number' => '34-5432109-8',
        'tin_number' => '012-345-678-000',
        'philhealth_number' => '10-123456789-0',
        'pagibig_number' => '0123-4567-8901',
        'bank_account' => '0123456789',
        'basic_salary' => 45000.00,
        'allowance' => 5000.00,
        'role' => 'employee',
        'status' => 'active',
        'cost_allocation' => [
            ['site_id' => 30, 'percentage' => 50], // ALX-TAG
            ['site_id' => 31, 'percentage' => 50], // HRZ-OZM
        ]
    ],
    
    // Site-specific employees (AMC-NE) - ID starts with 200
    [
        'id' => 11,
        'employee_id' => '200001',
        'first_name' => 'John',
        'middle_name' => 'Michael',
        'last_name' => 'Cruz',
        'email' => 'jmcruz@example.com',
        'phone' => '09271234567',
        'position' => 'Site Supervisor',
        'department' => 'Operations',
        'site_id' => 2, // AMC-NE
        'date_hired' => '2020-01-10',
        'employment_status' => 'Regular',
        'sss_number' => '34-6543210-9',
        'tin_number' => '123-456-780-000',
        'philhealth_number' => '11-234567890-1',
        'pagibig_number' => '1234-5678-9013',
        'bank_account' => '1234567891',
        'basic_salary' => 35000.00,
        'allowance' => 3000.00,
        'role' => 'manager',
        'status' => 'active',
        'cost_allocation' => []
    ],
    [
        'id' => 12,
        'employee_id' => '200002',
        'first_name' => 'Sarah',
        'middle_name' => 'Jane',
        'last_name' => 'Reyes',
        'email' => 'sjreyes@example.com',
        'phone' => '09281234567',
        'position' => 'Administrative Assistant',
        'department' => 'Administration',
        'site_id' => 2, // AMC-NE
        'date_hired' => '2020-02-15',
        'employment_status' => 'Regular',
        'sss_number' => '34-7654321-0',
        'tin_number' => '234-567-891-000',
        'philhealth_number' => '12-345678901-2',
        'pagibig_number' => '2345-6789-0124',
        'bank_account' => '2345678902',
        'basic_salary' => 25000.00,
        'allowance' => 2000.00,
        'role' => 'employee',
        'status' => 'active',
        'cost_allocation' => []
    ],
    [
        'id' => 13,
        'employee_id' => '200003',
        'first_name' => 'Michael',
        'middle_name' => 'David',
        'last_name' => 'Santos',
        'email' => 'mdsantos@example.com',
        'phone' => '09291234567',
        'position' => 'Sales Agent',
        'department' => 'Sales',
        'site_id' => 2, // AMC-NE
        'date_hired' => '2020-03-01',
        'employment_status' => 'Regular',
        'sss_number' => '35-8765432-1',
        'tin_number' => '345-678-902-000',
        'philhealth_number' => '13-456789012-3',
        'pagibig_number' => '3456-7890-1235',
        'bank_account' => '3456789013',
        'basic_salary' => 20000.00,
        'allowance' => 5000.00,
        'role' => 'employee',
        'status' => 'active',
        'cost_allocation' => []
    ],
    [
        'id' => 14,
        'employee_id' => '200004',
        'first_name' => 'Anna',
        'middle_name' => 'Marie',
        'last_name' => 'Tan',
        'email' => 'amtan@example.com',
        'phone' => '09301234567',
        'position' => 'Sales Agent',
        'department' => 'Sales',
        'site_id' => 2, // AMC-NE
        'date_hired' => '2020-04-01',
        'employment_status' => 'Regular',
        'sss_number' => '35-9876543-2',
        'tin_number' => '456-789-013-000',
        'philhealth_number' => '14-567890123-4',
        'pagibig_number' => '4567-8901-2346',
        'bank_account' => '4567890124',
        'basic_salary' => 20000.00,
        'allowance' => 5000.00,
        'role' => 'employee',
        'status' => 'active',
        'cost_allocation' => []
    ],
    [
        'id' => 15,
        'employee_id' => '200005',
        'first_name' => 'Daniel',
        'middle_name' => 'Joseph',
        'last_name' => 'Garcia',
        'email' => 'djgarcia@example.com',
        'phone' => '09311234567',
        'position' => 'Warehouse Staff',
        'department' => 'Logistics',
        'site_id' => 2, // AMC-NE
        'date_hired' => '2021-01-15',
        'employment_status' => 'Regular',
        'sss_number' => '36-0987654-3',
        'tin_number' => '567-890-124-000',
        'philhealth_number' => '15-678901234-5',
        'pagibig_number' => '5678-9012-3457',
        'bank_account' => '5678901235',
        'basic_salary' => 18000.00,
        'allowance' => 2000.00,
        'role' => 'employee',
        'status' => 'active',
        'cost_allocation' => []
    ],
    
    // Site-specific employees (WB-LUC) - ID starts with 201
    [
        'id' => 16,
        'employee_id' => '201001',
        'first_name' => 'Ricardo',
        'middle_name' => 'Paulo',
        'last_name' => 'Lim',
        'email' => 'rplim@example.com',
        'phone' => '09321234567',
        'position' => 'Site Supervisor',
        'department' => 'Operations',
        'site_id' => 3, // WB-LUC
        'date_hired' => '2020-01-10',
        'employment_status' => 'Regular',
        'sss_number' => '36-1098765-4',
        'tin_number' => '678-901-235-000',
        'philhealth_number' => '16-789012345-6',
        'pagibig_number' => '6789-0123-4568',
        'bank_account' => '6789012346',
        'basic_salary' => 35000.00,
        'allowance' => 3000.00,
        'role' => 'manager',
        'status' => 'active',
        'cost_allocation' => []
    ],
    [
        'id' => 17,
        'employee_id' => '201002',
        'first_name' => 'Patricia',
        'middle_name' => 'Anne',
        'last_name' => 'Reyes',
        'email' => 'pareyes@example.com',
        'phone' => '09331234567',
        'position' => 'Administrative Assistant',
        'department' => 'Administration',
        'site_id' => 3, // WB-LUC
        'date_hired' => '2020-02-15',
        'employment_status' => 'Regular',
        'sss_number' => '36-2109876-5',
        'tin_number' => '789-012-346-000',
        'philhealth_number' => '17-890123456-7',
        'pagibig_number' => '7890-1234-5679',
        'bank_account' => '7890123457',
        'basic_salary' => 25000.00,
        'allowance' => 2000.00,
        'role' => 'employee',
        'status' => 'active',
        'cost_allocation' => []
    ],
    [
        'id' => 18,
        'employee_id' => '201003',
        'first_name' => 'Javier',
        'middle_name' => 'Luis',
        'last_name' => 'Martinez',
        'email' => 'jlmartinez@example.com',
        'phone' => '09341234567',
        'position' => 'Sales Agent',
        'department' => 'Sales',
        'site_id' => 3, // WB-LUC
        'date_hired' => '2020-03-01',
        'employment_status' => 'Regular',
        'sss_number' => '36-3210987-6',
        'tin_number' => '890-123-457-000',
        'philhealth_number' => '18-901234567-8',
        'pagibig_number' => '8901-2345-6780',
        'bank_account' => '8901234568',
        'basic_salary' => 20000.00,
        'allowance' => 5000.00,
        'role' => 'employee',
        'status' => 'active',
        'cost_allocation' => []
    ],
    [
        'id' => 19,
        'employee_id' => '201004',
        'first_name' => 'Catherine',
        'middle_name' => 'Rose',
        'last_name' => 'Villanueva',
        'email' => 'crvillanueva@example.com',
        'phone' => '09351234567',
        'position' => 'Sales Agent',
        'department' => 'Sales',
        'site_id' => 3, // WB-LUC
        'date_hired' => '2020-04-01',
        'employment_status' => 'Regular',
        'sss_number' => '36-4321098-7',
        'tin_number' => '901-234-568-000',
        'philhealth_number' => '19-012345678-9',
        'pagibig_number' => '9012-3456-7891',
        'bank_account' => '9012345679',
        'basic_salary' => 20000.00,
        'allowance' => 5000.00,
        'role' => 'employee',
        'status' => 'active',
        'cost_allocation' => []
    ],
    [
        'id' => 20,
        'employee_id' => '201005',
        'first_name' => 'Fernando',
        'middle_name' => 'Tomas',
        'last_name' => 'Lopez',
        'email' => 'ftlopez@example.com',
        'phone' => '09361234567',
        'position' => 'Warehouse Staff',
        'department' => 'Logistics',
        'site_id' => 3, // WB-LUC
        'date_hired' => '2021-01-15',
        'employment_status' => 'Regular',
        'sss_number' => '36-5432109-8',
        'tin_number' => '012-345-679-000',
        'philhealth_number' => '20-123456789-0',
        'pagibig_number' => '0123-4567-8902',
        'bank_account' => '0123456780',
        'basic_salary' => 18000.00,
        'allowance' => 2000.00,
        'role' => 'employee',
        'status' => 'active',
        'cost_allocation' => []
    ],
    
    // Add new employees with probationary status (for testing probation-related functions)
    [
        'id' => 21,
        'employee_id' => '200006',
        'first_name' => 'Marco',
        'middle_name' => 'Antonio',
        'last_name' => 'Rivera',
        'email' => 'marivera@example.com',
        'phone' => '09371234567',
        'position' => 'Sales Agent',
        'department' => 'Sales',
        'site_id' => 2, // AMC-NE
        'date_hired' => '2024-12-01', // 4 months ago
'employment_status' => 'Probationary',
        'sss_number' => '36-6543210-9',
        'tin_number' => '123-456-781-000',
        'philhealth_number' => '21-234567890-1',
        'pagibig_number' => '1234-5678-9014',
        'bank_account' => '1234567892',
        'basic_salary' => 20000.00,
        'allowance' => 3000.00,
        'role' => 'employee',
        'status' => 'active',
        'cost_allocation' => []
    ],
    [
        'id' => 22,
        'employee_id' => '201006',
        'first_name' => 'Sophia',
        'middle_name' => 'Luisa',
        'last_name' => 'Torres',
        'email' => 'sltorres@example.com',
        'phone' => '09381234567',
        'position' => 'Administrative Assistant',
        'department' => 'Administration',
        'site_id' => 3, // WB-LUC
        'date_hired' => '2024-12-15', // 3.5 months ago
        'employment_status' => 'Probationary',
        'sss_number' => '36-7654321-0',
        'tin_number' => '234-567-892-000',
        'philhealth_number' => '22-345678901-2',
        'pagibig_number' => '2345-6789-0125',
        'bank_account' => '2345678903',
        'basic_salary' => 22000.00,
        'allowance' => 2000.00,
        'role' => 'employee',
        'status' => 'active',
        'cost_allocation' => []
    ],
    
    // Add employees with different statuses
    [
        'id' => 23,
        'employee_id' => '202001',
        'first_name' => 'Eduardo',
        'middle_name' => 'Miguel',
        'last_name' => 'Flores',
        'email' => 'emflores@example.com',
        'phone' => '09391234567',
        'position' => 'Site Supervisor',
        'department' => 'Operations',
        'site_id' => 4, // WC-MLB
        'date_hired' => '2020-05-10',
        'employment_status' => 'Regular',
        'sss_number' => '36-8765432-1',
        'tin_number' => '345-678-903-000',
        'philhealth_number' => '23-456789012-3',
        'pagibig_number' => '3456-7890-1236',
        'bank_account' => '3456789014',
        'basic_salary' => 35000.00,
        'allowance' => 3000.00,
        'role' => 'manager',
        'status' => 'active',
        'cost_allocation' => []
    ],
    [
        'id' => 24,
        'employee_id' => '202002',
        'first_name' => 'Gabriel',
        'middle_name' => 'Rafael',
        'last_name' => 'Diaz',
        'email' => 'grdiaz@example.com',
        'phone' => '09401234567',
        'position' => 'Sales Agent',
        'department' => 'Sales',
        'site_id' => 4, // WC-MLB
        'date_hired' => '2022-03-01',
        'resigned_date' => '2024-12-15',
        'employment_status' => 'Resigned',
        'sss_number' => '36-9876543-2',
        'tin_number' => '456-789-014-000',
        'philhealth_number' => '24-567890123-4',
        'pagibig_number' => '4567-8901-2347',
        'bank_account' => '4567890125',
        'basic_salary' => 20000.00,
        'allowance' => 5000.00,
        'role' => 'employee',
        'status' => 'inactive',
        'cost_allocation' => []
    ],
    [
        'id' => 25,
        'employee_id' => '202003',
        'first_name' => 'Victoria',
        'middle_name' => 'Camille',
        'last_name' => 'Santos',
        'email' => 'vcsantos@example.com',
        'phone' => '09411234567',
        'position' => 'Administrative Assistant',
        'department' => 'Administration',
        'site_id' => 4, // WC-MLB
        'date_hired' => '2022-04-15',
        'employment_status' => 'Leave Without Pay',
        'sss_number' => '37-0987654-3',
        'tin_number' => '567-890-125-000',
        'philhealth_number' => '25-678901234-5',
        'pagibig_number' => '5678-9012-3458',
        'bank_account' => '5678901236',
        'basic_salary' => 25000.00,
        'allowance' => 2000.00,
        'role' => 'employee',
        'status' => 'inactive',
        'cost_allocation' => []
    ],
    
    // Add a few more employees for BRV-CAA site
    [
        'id' => 26,
        'employee_id' => '203001',
        'first_name' => 'Ricardo',
        'middle_name' => 'Martin',
        'last_name' => 'Pascual',
        'email' => 'rmpascual@example.com',
        'phone' => '09421234567',
        'position' => 'Site Supervisor',
        'department' => 'Operations',
        'site_id' => 5, // BRV-CAA
        'date_hired' => '2020-05-15',
        'employment_status' => 'Regular',
        'sss_number' => '37-1098765-4',
        'tin_number' => '678-901-236-000',
        'philhealth_number' => '26-789012345-6',
        'pagibig_number' => '6789-0123-4569',
        'bank_account' => '6789012347',
        'basic_salary' => 35000.00,
        'allowance' => 3000.00,
        'role' => 'manager',
        'status' => 'active',
        'cost_allocation' => []
    ],
    [
        'id' => 27,
        'employee_id' => '203002',
        'first_name' => 'Cristina',
        'middle_name' => 'Marie',
        'last_name' => 'Reyes',
        'email' => 'cmreyes@example.com',
        'phone' => '09431234567',
        'position' => 'Administrative Assistant',
        'department' => 'Administration',
        'site_id' => 5, // BRV-CAA
        'date_hired' => '2020-06-01',
        'employment_status' => 'Regular',
        'sss_number' => '37-2109876-5',
        'tin_number' => '789-012-347-000',
        'philhealth_number' => '27-890123456-7',
        'pagibig_number' => '7890-1234-5680',
        'bank_account' => '7890123458',
        'basic_salary' => 25000.00,
        'allowance' => 2000.00,
        'role' => 'employee',
        'status' => 'active',
        'cost_allocation' => []
    ],
    [
        'id' => 28,
        'employee_id' => '203003',
        'first_name' => 'Jonathan',
        'middle_name' => 'David',
        'last_name' => 'Cruz',
        'email' => 'jdcruz@example.com',
        'phone' => '09441234567',
        'position' => 'Sales Agent',
        'department' => 'Sales',
        'site_id' => 5, // BRV-CAA
        'date_hired' => '2020-07-15',
        'employment_status' => 'Regular',
        'sss_number' => '37-3210987-6',
        'tin_number' => '890-123-458-000',
        'philhealth_number' => '28-901234567-8',
        'pagibig_number' => '8901-2345-6781',
        'bank_account' => '8901234569',
        'basic_salary' => 20000.00,
        'allowance' => 5000.00,
        'role' => 'employee',
        'status' => 'active',
        'cost_allocation' => []
    ],
    
    // Add employees for officer-level positions (for leave calculation testing)
    [
        'id' => 29,
        'employee_id' => '800011',
        'first_name' => 'Alexander',
        'middle_name' => 'James',
        'last_name' => 'Rodriguez',
        'email' => 'ajrodriguez@example.com',
        'phone' => '09451234567',
        'position' => 'Operations Director',
        'department' => 'Operations',
        'site_id' => 1, // CAO
        'date_hired' => '2020-01-15',
        'employment_status' => 'Regular',
        'sss_number' => '37-4321098-7',
        'tin_number' => '901-234-569-000',
        'philhealth_number' => '29-012345678-9',
        'pagibig_number' => '9012-3456-7892',
        'bank_account' => '9012345680',
        'basic_salary' => 110000.00,
        'allowance' => 15000.00,
        'role' => 'manager',
        'status' => 'active',
        'cost_allocation' => [
            ['site_id' => 32, 'percentage' => 50], // MTR-MDR
            ['site_id' => 33, 'percentage' => 50], // PYL-SGR
        ]
    ],
    [
        'id' => 30,
        'employee_id' => '800012',
        'first_name' => 'Charlotte',
        'middle_name' => 'Grace',
        'last_name' => 'Aquino',
        'email' => 'cgaquino@example.com',
        'phone' => '09461234567',
        'position' => 'Finance Director',
        'department' => 'Finance',
        'site_id' => 1, // CAO
        'date_hired' => '2020-02-10',
        'employment_status' => 'Regular',
        'sss_number' => '37-5432109-8',
        'tin_number' => '012-345-680-000',
        'philhealth_number' => '30-123456789-0',
        'pagibig_number' => '0123-4567-8903',
        'bank_account' => '0123456781',
        'basic_salary' => 105000.00,
        'allowance' => 15000.00,
        'role' => 'manager',
        'status' => 'active',
        'cost_allocation' => [
            ['site_id' => 34, 'percentage' => 25], // SNT-PLW
            ['site_id' => 35, 'percentage' => 25], // PLT-AKL
            ['site_id' => 36, 'percentage' => 25], // GLB-ROM
            ['site_id' => 37, 'percentage' => 25], // MRD-APY
        ]
    ],
    
    // Recently hired employees (for SIL calculation testing)
    [
        'id' => 31,
        'employee_id' => '204001',
        'first_name' => 'Andres',
        'middle_name' => 'Manuel',
        'last_name' => 'Castro',
        'email' => 'amcastro@example.com',
        'phone' => '09471234567',
        'position' => 'Site Supervisor',
        'department' => 'Operations',
        'site_id' => 6, // PRM-QZN
        'date_hired' => '2023-10-15', // Just over 1 year
        'employment_status' => 'Regular',
        'sss_number' => '37-6543210-9',
        'tin_number' => '123-456-782-000',
        'philhealth_number' => '31-234567890-1',
        'pagibig_number' => '1234-5678-9015',
        'bank_account' => '1234567893',
        'basic_salary' => 35000.00,
        'allowance' => 3000.00,
        'role' => 'manager',
        'status' => 'active',
        'cost_allocation' => []
    ],
    [
        'id' => 32,
        'employee_id' => '204002',
        'first_name' => 'Mariana',
        'middle_name' => 'Sofia',
        'last_name' => 'Bautista',
        'email' => 'msbautista@example.com',
        'phone' => '09481234567',
        'position' => 'Administrative Assistant',
        'department' => 'Administration',
        'site_id' => 6, // PRM-QZN
        'date_hired' => '2024-01-10', // Less than 1 year
        'employment_status' => 'Probationary',
        'sss_number' => '37-7654321-0',
        'tin_number' => '234-567-893-000',
        'philhealth_number' => '32-345678901-2',
        'pagibig_number' => '2345-6789-0126',
        'bank_account' => '2345678904',
        'basic_salary' => 22000.00,
        'allowance' => 2000.00,
        'role' => 'employee',
        'status' => 'active',
        'cost_allocation' => []
    ],
    
    // Additional employees for other sites
    [
        'id' => 33,
        'employee_id' => '205001',
        'first_name' => 'Rodrigo',
        'middle_name' => 'Alfonso',
        'last_name' => 'Morales',
        'email' => 'ramorales@example.com',
        'phone' => '09491234567',
        'position' => 'Site Supervisor',
        'department' => 'Operations',
        'site_id' => 7, // ELT-CAV
        'date_hired' => '2020-08-15',
        'employment_status' => 'Regular',
        'sss_number' => '37-8765432-1',
        'tin_number' => '345-678-904-000',
        'philhealth_number' => '33-456789012-3',
        'pagibig_number' => '3456-7890-1237',
        'bank_account' => '3456789015',
        'basic_salary' => 35000.00,
        'allowance' => 3000.00,
        'role' => 'manager',
        'status' => 'active',
        'cost_allocation' => []
    ],
    [
        'id' => 34,
        'employee_id' => '206001',
        'first_name' => 'Diego',
        'middle_name' => 'Carlos',
        'last_name' => 'Ramos',
        'email' => 'dcramos@example.com',
        'phone' => '09501234567',
        'position' => 'Site Supervisor',
        'department' => 'Operations',
        'site_id' => 8, // APX-BTG
        'date_hired' => '2020-09-10',
        'employment_status' => 'Regular',
        'sss_number' => '37-9876543-2',
        'tin_number' => '456-789-015-000',
        'philhealth_number' => '34-567890123-4',
        'pagibig_number' => '4567-8901-2348',
        'bank_account' => '4567890126',
        'basic_salary' => 35000.00,
        'allowance' => 3000.00,
        'role' => 'manager',
        'status' => 'active',
        'cost_allocation' => []
    ],
    
    // Employee to test for incentives restriction (less than 6 months)
    [
        'id' => 35,
        'employee_id' => '207001',
        'first_name' => 'Lourdes',
        'middle_name' => 'Maria',
        'last_name' => 'Domingo',
        'email' => 'lmdomingo@example.com',
        'phone' => '09511234567',
        'position' => 'Sales Agent',
        'department' => 'Sales',
        'site_id' => 9, // VGD-BUL
        'date_hired' => '2024-05-01', // Less than 6 months
        'employment_status' => 'Probationary',
        'sss_number' => '38-0987654-3',
        'tin_number' => '567-890-126-000',
        'philhealth_number' => '35-678901234-5',
        'pagibig_number' => '5678-9012-3459',
        'bank_account' => '5678901237',
        'basic_salary' => 20000.00,
        'allowance' => 3000.00,
        'role' => 'employee',
        'status' => 'active',
        'cost_allocation' => []
    ],
    
    // Employee to test for resignation workflow
    [
        'id' => 36,
        'employee_id' => '208001',
        'first_name' => 'Valentina',
        'middle_name' => 'Cristina',
        'last_name' => 'Fernandez',
        'email' => 'vcfernandez@example.com',
        'phone' => '09521234567',
        'position' => 'Administrative Assistant',
        'department' => 'Administration',
        'site_id' => 10, // SMT-LGN
        'date_hired' => '2021-03-15',
        'employment_status' => 'Regular',
        'sss_number' => '38-1098765-4',
        'tin_number' => '678-901-237-000',
        'philhealth_number' => '36-789012345-6',
        'pagibig_number' => '6789-0123-4570',
        'bank_account' => '6789012348',
        'basic_salary' => 25000.00,
        'allowance' => 2000.00,
        'role' => 'employee',
        'status' => 'active',
        'cost_allocation' => []
    ],
    
    // Additional samples for various sites
    [
        'id' => 37,
        'employee_id' => '209001',
        'first_name' => 'Antonio',
        'middle_name' => 'Marcos',
        'last_name' => 'Romualdez',
        'email' => 'amromualdez@example.com',
        'phone' => '09531234567',
        'position' => 'Site Supervisor',
        'department' => 'Operations',
        'site_id' => 11, // PTR-RZL
        'date_hired' => '2021-04-01',
        'employment_status' => 'Regular',
        'sss_number' => '38-2109876-5',
        'tin_number' => '789-012-348-000',
        'philhealth_number' => '37-890123456-7',
        'pagibig_number' => '7890-1234-5681',
        'bank_account' => '7890123459',
        'basic_salary' => 35000.00,
        'allowance' => 3000.00,
        'role' => 'manager',
        'status' => 'active',
        'cost_allocation' => []
    ],
    [
        'id' => 38,
        'employee_id' => '210001',
        'first_name' => 'Beatrice',
        'middle_name' => 'Angela',
        'last_name' => 'Galang',
        'email' => 'bagalang@example.com',
        'phone' => '09541234567',
        'position' => 'Site Supervisor',
        'department' => 'Operations',
        'site_id' => 12, // XCL-PMP
        'date_hired' => '2021-05-01',
        'employment_status' => 'Regular',
        'sss_number' => '38-3210987-6',
        'tin_number' => '890-123-459-000',
        'philhealth_number' => '38-901234567-8',
        'pagibig_number' => '8901-2345-6782',
        'bank_account' => '8901234570',
        'basic_salary' => 35000.00,
        'allowance' => 3000.00,
        'role' => 'manager',
        'status' => 'active',
        'cost_allocation' => []
    ]
];