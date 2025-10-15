<?php
/**
 * Shared Initialization File
 * 
 * This file initializes shared components for the HRIS system,
 * specifically for the employee portal.
 * 
 * @package HRIS
 * @version 1.0.0
 */

// Define system constant to prevent direct script access
define('HRIS_SYSTEM', true);

// Define the root path of the application
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__FILE__) . '/');
}

// Define portal type (admin or employee)
if (!defined('PORTAL_TYPE')) {
    // Detect portal type based on the script path
    $script_path = $_SERVER['SCRIPT_FILENAME'];
    if (strpos($script_path, '/admin/') !== false) {
        define('PORTAL_TYPE', 'admin');
    } else if (strpos($script_path, '/employee/') !== false) {
        define('PORTAL_TYPE', 'employee');
    } else {
        define('PORTAL_TYPE', 'unknown');
    }
}

// Set error reporting (development mode)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load configuration
require_once ROOT_PATH . 'config/config.php';

// Load helper functions
require_once ROOT_PATH . 'helpers/functions.php';
require_once ROOT_PATH . 'helpers/validation.php';
require_once ROOT_PATH . 'helpers/date-helper.php';
require_once ROOT_PATH . 'helpers/format-helper.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start([
        'cookie_lifetime' => SESSION_LIFETIME,
        'cookie_secure' => SESSION_SECURE,
        'cookie_httponly' => SESSION_HTTP_ONLY,
    ]);
}

// Shared bootstrap used by pages under employee/**
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Try to compute a reasonable BASE_URL pointing to /HRIS/employee/ when accessed via browser.
// Adjust if your project is placed under a different URL path.
if (!defined('BASE_URL')) {
    // If script name contains /HRIS/employee, use that, else default to '/HRIS/employee/'
    $script = $_SERVER['SCRIPT_NAME'] ?? '/';
    if (strpos($script, '/HRIS/employee') !== false) {
        $pos = strpos($script, '/HRIS/employee');
        $base = substr($script, 0, $pos + strlen('/HRIS/employee/'));
        $base = rtrim($base, '/') . '/';
    } else {
        $base = '/HRIS/employee/';
    }
    define('BASE_URL', $base);
}

// Add employee root to include_path so pages that call include "includes/..."
// will resolve to d:\wamp64\www\HRIS\employee/includes/... even when included from nested folders.
$employeeRoot = __DIR__ . DIRECTORY_SEPARATOR . 'employee';
set_include_path($employeeRoot . PATH_SEPARATOR . get_include_path());

/**
 * Load sample data
 * 
 * In production, these would be replaced with database calls.
 * This is only for development and testing.
 * 
 * @param string $dataset Name of the dataset to load
 * @return array The loaded sample data or empty array if file not found
 */
function load_sample_data($dataset) {
    $file_path = ROOT_PATH . 'sample-data/' . $dataset . '.php';
    if (file_exists($file_path)) {
        return require($file_path);
    }
    return [];
}

/**
 * Backward compatible wrapper using the old function name.
 * Avoids collision with PHP's built-in get_current_user() by delegating.
 */
if (!function_exists('get_current_user')) {
    function get_current_user() {
        return hris_get_current_user();
    }
}

/**
 * Get current user data from session
 * 
 * @return array|null User data or null if not logged in
 */
function hris_get_current_user() {
    if (isset($_SESSION['user_id'])) {
        return [
            'id' => $_SESSION['user_id'],
            'employee_id' => $_SESSION['employee_id'] ?? '',
            'name' => $_SESSION['user_name'] ?? '',
            'role' => $_SESSION['user_role'] ?? '',
            'type' => $_SESSION['user_type'] ?? '',
            'site_id' => $_SESSION['site_id'] ?? '',
            'position' => $_SESSION['position'] ?? '',
            'department' => $_SESSION['department'] ?? '',
            'avatar' => $_SESSION['user_avatar'] ?? '',
        ];
    }
    return null;
}

/**
 * Check if user is logged in and redirect if not
 * 
 * @param string $redirect_url URL to redirect to if not logged in
 * @return bool True if logged in, false otherwise
 */
function check_login($redirect_url = null) {
    if (!isset($_SESSION['user_id'])) {
        if ($redirect_url) {
            redirect($redirect_url);
        }
        return false;
    }
    return true;
}

/**
 * Check if user has required role and redirect if not
 * 
 * @param string|array $required_role Required role(s)
 * @param string $redirect_url URL to redirect to if not authorized
 * @return bool True if has permission, false otherwise
 */
function check_permission($required_role, $redirect_url = null) {
    if (!has_permission($required_role)) {
        if ($redirect_url) {
            redirect($redirect_url);
        }
        return false;
    }
    return true;
}

/**
 * Generate and store CSRF token if it doesn't exist
 */
if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
    $_SESSION[CSRF_TOKEN_NAME] = generate_csrf_token();
}

/**
 * Get CSRF token input field
 * 
 * @return string HTML input field with CSRF token
 */
function csrf_field() {
    return '<input type="hidden" name="' . CSRF_TOKEN_NAME . '" value="' . $_SESSION[CSRF_TOKEN_NAME] . '">';
}

/**
 * Verify CSRF token from POST data
 * 
 * @return bool True if token is valid, false otherwise
 */
function verify_csrf() {
    if (!isset($_POST[CSRF_TOKEN_NAME]) || !verify_csrf_token($_POST[CSRF_TOKEN_NAME])) {
        return false;
    }
    return true;
}

/**
 * Detect AJAX requests and handle accordingly
 */
$is_ajax = is_ajax_request();

/**
 * Initialize flash messages
 */
$flash_message = get_flash_message();

/**
 * Clean up expired sessions
 * 
 * This would be done with a proper session handler in production.
 * For development, we'll just do a simple cleanup occasionally.
 */
if (mt_rand(1, 10) === 1) { 
    // 10% chance of cleanup on each request
    session_gc(); // Force session garbage collection
}

/**
 * Shared initialization for admin and employee portals
 */
if (!defined('APP_NAME')) {
    define('APP_NAME', 'HRIS Portal');
}
function e($val) {
    return htmlspecialchars($val, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>