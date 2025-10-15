<?php
/**
 * Sample Sites Data
 * 
 * This file contains sample data for company locations/sites.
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
 * Sample Sites Array
 */
return [
    [
        'id' => 1,
        'code' => 'CAO',
        'name' => 'Central Admin Office',
        'address' => '123 Main Street, Makati City, Metro Manila',
        'contact_number' => '(02) 8123-4567',
        'manager' => 'John Rivera',
        'id_prefix' => '800',
        'is_cao' => true,
        'status' => 'active'
    ],
    [
        'id' => 2,
        'code' => 'AMC-NE',
        'name' => 'Advect Marketing Corporation - Nueva Ecija',
        'address' => '456 Provincial Road, Cabanatuan City, Nueva Ecija',
        'contact_number' => '(044) 940-1234',
        'manager' => 'Maria Santos',
        'id_prefix' => '200',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 3,
        'code' => 'WB-LUC',
        'name' => 'Wise Buy - Lucena',
        'address' => '789 Market Street, Lucena City, Quezon Province',
        'contact_number' => '(042) 373-5678',
        'manager' => 'Robert Tan',
        'id_prefix' => '201',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 4,
        'code' => 'WC-MLB',
        'name' => 'Wise Choice - Malabon',
        'address' => '321 Shopping Center, Malabon City, Metro Manila',
        'contact_number' => '(02) 8234-5678',
        'manager' => 'Angela Cruz',
        'id_prefix' => '202',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 5,
        'code' => 'BRV-CAA',
        'name' => 'Bravo - Caloocan',
        'address' => '567 Business Avenue, Caloocan City, Metro Manila',
        'contact_number' => '(02) 8345-6789',
        'manager' => 'Michael Garcia',
        'id_prefix' => '203',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 6,
        'code' => 'PRM-QZN',
        'name' => 'Premium Retail - Quezon City',
        'address' => '890 Commercial Boulevard, Quezon City, Metro Manila',
        'contact_number' => '(02) 8456-7890',
        'manager' => 'Sarah Reyes',
        'id_prefix' => '204',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 7,
        'code' => 'ELT-CAV',
        'name' => 'Elite Sales - Cavite',
        'address' => '432 Provincial Highway, Bacoor, Cavite',
        'contact_number' => '(046) 471-2345',
        'manager' => 'Daniel Lim',
        'id_prefix' => '205',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 8,
        'code' => 'APX-BTG',
        'name' => 'Apex Distribution - Batangas',
        'address' => '765 Industrial Zone, Batangas City, Batangas',
        'contact_number' => '(043) 723-4567',
        'manager' => 'Patricia Mendoza',
        'id_prefix' => '206',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 9,
        'code' => 'VGD-BUL',
        'name' => 'Vanguard Marketing - Bulacan',
        'address' => '234 Commercial Center, Malolos, Bulacan',
        'contact_number' => '(044) 791-3456',
        'manager' => 'Richard Torres',
        'id_prefix' => '207',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 10,
        'code' => 'SMT-LGN',
        'name' => 'Summit Distribution - Laguna',
        'address' => '876 National Road, San Pedro, Laguna',
        'contact_number' => '(049) 523-4567',
        'manager' => 'Christine Diaz',
        'id_prefix' => '208',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 11,
        'code' => 'PTR-RZL',
        'name' => 'Patron Enterprises - Rizal',
        'address' => '543 East Road, Antipolo, Rizal',
        'contact_number' => '(02) 8657-8901',
        'manager' => 'Jonathan Villanueva',
        'id_prefix' => '209',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 12,
        'code' => 'XCL-PMP',
        'name' => 'Exceed Sales - Pampanga',
        'address' => '321 Provincial Highway, San Fernando, Pampanga',
        'contact_number' => '(045) 961-7890',
        'manager' => 'Michelle Santos',
        'id_prefix' => '210',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 13,
        'code' => 'DMD-NCE',
        'name' => 'Diamond Trading - Northern Cebu',
        'address' => '789 North Road, Bogo City, Cebu',
        'contact_number' => '(032) 419-8765',
        'manager' => 'Anthony Flores',
        'id_prefix' => '211',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 14,
        'code' => 'SPR-ILO',
        'name' => 'Sapphire Distribution - Iloilo',
        'address' => '456 Central Avenue, Iloilo City, Iloilo',
        'contact_number' => '(033) 335-6789',
        'manager' => 'Grace Rodriguez',
        'id_prefix' => '212',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 15,
        'code' => 'CRL-DVS',
        'name' => 'Coral Retail - Davao South',
        'address' => '789 Southern Highway, Digos City, Davao del Sur',
        'contact_number' => '(082) 553-2345',
        'manager' => 'Eric Pascual',
        'id_prefix' => '213',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 16,
        'code' => 'TRS-CDO',
        'name' => 'Treasure Sales - Cagayan de Oro',
        'address' => '123 Northern Boulevard, Cagayan de Oro, Misamis Oriental',
        'contact_number' => '(088) 856-7890',
        'manager' => 'Karen Villanueva',
        'id_prefix' => '214',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 17,
        'code' => 'UNQ-GEN',
        'name' => 'Unique Trading - General Santos',
        'address' => '456 South Road, General Santos City, South Cotabato',
        'contact_number' => '(083) 552-3456',
        'manager' => 'Ronald Dela Cruz',
        'id_prefix' => '215',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 18,
        'code' => 'OCN-ZMB',
        'name' => 'Ocean Distribution - Zamboanga',
        'address' => '789 Coastal Road, Zamboanga City, Zamboanga del Sur',
        'contact_number' => '(062) 991-7890',
        'manager' => 'Sofia Perez',
        'id_prefix' => '216',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 19,
        'code' => 'ZDC-DAV',
        'name' => 'Zenith Distribution - Davao City',
        'address' => '123 Eastern Avenue, Davao City, Davao del Norte',
        'contact_number' => '(082) 227-8901',
        'manager' => 'Luis Santos',
        'id_prefix' => '217',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 20,
        'code' => 'QST-BCL',
        'name' => 'Quest Marketing - Bacolod',
        'address' => '456 Western Road, Bacolod City, Negros Occidental',
        'contact_number' => '(034) 434-5678',
        'manager' => 'Elena Torres',
        'id_prefix' => '218',
        'is_cao' => false,
        'status' => 'active'
    ],
    // Additional sites to reach total of 37 sites + 1 CAO
    [
        'id' => 21,
        'code' => 'PNX-TAG',
        'name' => 'Phoenix Distribution - Tagaytay',
        'address' => '789 Mountain View Road, Tagaytay City, Cavite',
        'contact_number' => '(046) 483-2345',
        'manager' => 'Oliver Ramos',
        'id_prefix' => '219',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 22,
        'code' => 'BLZ-NAG',
        'name' => 'Blaze Marketing - Naga',
        'address' => '123 Eastern Boulevard, Naga City, Camarines Sur',
        'contact_number' => '(054) 881-3456',
        'manager' => 'Diana Reyes',
        'id_prefix' => '220',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 23,
        'code' => 'SRG-LPU',
        'name' => 'Surge Retail - Legazpi',
        'address' => '456 Volcano Road, Legazpi City, Albay',
        'contact_number' => '(052) 480-4567',
        'manager' => 'Nathan Cruz',
        'id_prefix' => '221',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 24,
        'code' => 'PLS-BTN',
        'name' => 'Pulse Trading - Butuan',
        'address' => '789 Mindanao Highway, Butuan City, Agusan del Norte',
        'contact_number' => '(085) 341-5678',
        'manager' => 'Olivia Tan',
        'id_prefix' => '222',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 25,
        'code' => 'RDN-TRL',
        'name' => 'Radiance Marketing - Tacloban',
        'address' => '123 Eastern Road, Tacloban City, Leyte',
        'contact_number' => '(053) 321-6789',
        'manager' => 'Marcus Lim',
        'id_prefix' => '223',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 26,
        'code' => 'CRN-DPL',
        'name' => 'Corona Trading - Dipolog',
        'address' => '456 Western Boulevard, Dipolog City, Zamboanga del Norte',
        'contact_number' => '(065) 212-7890',
        'manager' => 'Sophia Martinez',
        'id_prefix' => '224',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 27,
        'code' => 'PRM-DGP',
        'name' => 'Prime Distribution - Dagupan',
        'address' => '789 Coastal Road, Dagupan City, Pangasinan',
        'contact_number' => '(075) 515-8901',
        'manager' => 'Victor Dizon',
        'id_prefix' => '225',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 28,
        'code' => 'DRV-CBU',
        'name' => 'Drive Marketing - Cebu City',
        'address' => '123 Urban Center, Cebu City, Cebu',
        'contact_number' => '(032) 254-9012',
        'manager' => 'Isabel Reyes',
        'id_prefix' => '226',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 29,
        'code' => 'DCM-TRK',
        'name' => 'Decorum Retail - Tarlac',
        'address' => '456 Central Highway, Tarlac City, Tarlac',
        'contact_number' => '(045) 982-1234',
        'manager' => 'Leo Bautista',
        'id_prefix' => '227',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 30,
        'code' => 'ALX-TAG',
        'name' => 'Apex Logistics - Tagbilaran',
        'address' => '789 Island Road, Tagbilaran City, Bohol',
        'contact_number' => '(038) 411-2345',
        'manager' => 'Camille Santos',
        'id_prefix' => '228',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 31,
        'code' => 'HRZ-OZM',
        'name' => 'Horizon Distribution - Ozamiz',
        'address' => '123 Mindanao Avenue, Ozamiz City, Misamis Occidental',
        'contact_number' => '(088) 521-3456',
        'manager' => 'Theodore Fernandez',
        'id_prefix' => '229',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 32,
        'code' => 'MTR-MDR',
        'name' => 'Matrix Retail - Mindoro',
        'address' => '456 Island Highway, Calapan City, Oriental Mindoro',
        'contact_number' => '(043) 288-4567',
        'manager' => 'Bianca Cruz',
        'id_prefix' => '230',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 33,
        'code' => 'PYL-SGR',
        'name' => 'Pyramid Logistics - Siquijor',
        'address' => '789 Island Boulevard, Siquijor, Siquijor',
        'contact_number' => '(035) 344-5678',
        'manager' => 'Rafael Lopez',
        'id_prefix' => '231',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 34,
        'code' => 'SNT-PLW',
        'name' => 'Sentinel Trading - Palawan',
        'address' => '123 Coastal Road, Puerto Princesa City, Palawan',
        'contact_number' => '(048) 433-6789',
        'manager' => 'Andrea Reyes',
        'id_prefix' => '232',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 35,
        'code' => 'PLT-AKL',
        'name' => 'Platinum Distribution - Aklan',
        'address' => '456 Tourist Road, Kalibo, Aklan',
        'contact_number' => '(036) 268-7890',
        'manager' => 'Samuel Tan',
        'id_prefix' => '233',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 36,
        'code' => 'GLB-ROM',
        'name' => 'Globe Marketing - Romblon',
        'address' => '789 Island Center, Romblon, Romblon',
        'contact_number' => '(042) 567-8901',
        'manager' => 'Melissa Garcia',
        'id_prefix' => '234',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 37,
        'code' => 'MRD-APY',
        'name' => 'Meridian Retail - Apayao',
        'address' => '123 Mountain Highway, Luna, Apayao',
        'contact_number' => '(078) 612-9012',
        'manager' => 'Vincent Torres',
        'id_prefix' => '235',
        'is_cao' => false,
        'status' => 'active'
    ],
    [
        'id' => 38,
        'code' => 'RSL-BTS',
        'name' => 'Resolve Distribution - Batanes',
        'address' => '456 Island Road, Basco, Batanes',
        'contact_number' => '(078) 532-1234',
        'manager' => 'Jasmine Cruz',
        'id_prefix' => '236',
        'is_cao' => false,
        'status' => 'active'
    ]
];