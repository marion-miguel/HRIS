<?php
/**
 * HRIS System Configuration
 * 
 * This file contains all the basic configuration settings for the HRIS system.
 * It includes path definitions, application settings, and other constants.
 * 
 * @package HRIS
 * @version 1.0.0
 */

// Prevent direct script access
if (!defined('HRIS_SYSTEM')) {
    die('Direct access to this file is not allowed.');
}

/**
 * Base configuration
 */
// Application version
define('HRIS_VERSION', '1.0.0');

// Define base path (without trailing slash)
define('BASE_PATH', realpath(dirname(__FILE__) . '/../../'));

// URL paths (modify these based on your server configuration)
// Adjusted to match VirtualHost: http://hris.localhost/
define('BASE_URL', 'http://hris.localhost/');
define('ADMIN_URL', BASE_URL . 'admin/');
define('EMPLOYEE_URL', BASE_URL . 'employee/');
define('SHARED_URL', BASE_URL . 'shared/');
define('UPLOADS_URL', BASE_URL . 'uploads/');

// Directory paths (with trailing slash)
define('ADMIN_PATH', BASE_PATH . '/admin/');
define('EMPLOYEE_PATH', BASE_PATH . '/employee/');
define('SHARED_PATH', BASE_PATH . '/shared/');
define('UPLOADS_PATH', BASE_PATH . '/uploads/');

/**
 * Application Settings
 */
// Default timezone
date_default_timezone_set('Asia/Manila');

// Session configuration
define('SESSION_NAME', 'HRIS_SESSION');
define('SESSION_LIFETIME', 3600); // 1 hour in seconds
define('SESSION_SECURE', false); // Set to true in production with HTTPS
define('SESSION_HTTP_ONLY', true);

// CSRF Protection
define('CSRF_TOKEN_NAME', 'hris_csrf_token');
define('CSRF_TOKEN_LENGTH', 32);

/**
 * Company Settings
 */
define('COMPANY_NAME', 'HRIS Corporation');
define('COMPANY_SHORT_NAME', 'HRIS Corp');
define('COMPANY_EMAIL', 'info@hris.example.com');

/**
 * Payroll Settings
 */
// Payroll cut-off periods (day of month)
define('FIRST_CUTOFF_START', 11);
define('FIRST_CUTOFF_END', 25);
define('SECOND_CUTOFF_START', 26);
define('SECOND_CUTOFF_END', 10);

// Payroll payout days (day of month)
define('FIRST_PAYOUT_DAY', 15);
define('SECOND_PAYOUT_DAY', 30);

/**
 * ID Prefix Configuration
 */
define('CAO_ID_PREFIX', '800'); // Central Admin Office
define('SITE_ID_PREFIX', '200'); // Site-specific

/**
 * Leave settings
 */
define('SIL_DAYS', 5); // Service Incentive Leave days per year
define('MAX_LEAVE_CARRYOVER', 5); // Maximum leave credits that can be carried over
define('LEAVE_ADVANCE_NOTICE_DAYS', 2); // Required days of advance notice

/**
 * Incentive settings
 */
define('NEW_EMPLOYEE_INCENTIVE_RESTRICTION', 6); // Months before new employees are eligible

/**
 * Error Handling & Debugging
 */
// Set to false in production
define('DISPLAY_ERRORS', true);
if (DISPLAY_ERRORS) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Log errors to file
define('LOG_ERRORS', true);
define('ERROR_LOG_PATH', BASE_PATH . '/logs/error.log');
if (LOG_ERRORS) {
    ini_set('log_errors', 1);
    ini_set('error_log', ERROR_LOG_PATH);
}

/**
 * Database Configuration
 * 
 * This section is a placeholder for future database connection details.
 * In a real implementation, these would connect to a MySQL database.
 */
define('DB_HOST', 'localhost');
define('DB_NAME', 'hris_db');
define('DB_USER', 'hris_user');
define('DB_PASS', 'hris_password');
define('DB_CHARSET', 'utf8mb4');
define('DB_COLLATE', '');

/**
 * Load custom settings if they exist
 */
$custom_config = dirname(__FILE__) . '/custom-config.php';
if (file_exists($custom_config)) {
    require_once($custom_config);
}