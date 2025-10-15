<?php
/**
 * Common Helper Functions
 * 
 * This file contains helper functions that are used throughout the HRIS system.
 * These functions provide common utility operations to simplify code and avoid repetition.
 * 
 * @package HRIS
 * @subpackage Helpers
 * @version 1.0.0
 */

// Prevent direct script access
if (!defined('HRIS_SYSTEM')) {
    die('Direct access to this file is not allowed.');
}

/**
 * Clean and sanitize input data
 *
 * @param mixed $data The data to be sanitized
 * @return mixed The sanitized data
 */
function clean_data($data) {
    if (is_array($data)) {
        foreach ($data as $key => $value) {
            $data[$key] = clean_data($value);
        }
    } else {
        // Remove whitespaces at the beginning and end
        $data = trim($data);
        
        // Convert special characters to HTML entities
        $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }
    
    return $data;
}

/**
 * Generate a random string of specified length
 *
 * @param int $length The length of the string to generate
 * @param string $keyspace The characters to use (default: alphanumeric)
 * @return string The generated random string
 */
function generate_random_string($length = 10, $keyspace = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ') {
    $pieces = [];
    $max = mb_strlen($keyspace, '8bit') - 1;
    
    for ($i = 0; $i < $length; ++$i) {
        $pieces[] = $keyspace[random_int(0, $max)];
    }
    
    return implode('', $pieces);
}

/**
 * Generate a CSRF token and store it in the session
 *
 * @return string The generated CSRF token
 */
function generate_csrf_token() {
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(CSRF_TOKEN_LENGTH / 2));
    }
    
    return $_SESSION[CSRF_TOKEN_NAME];
}

/**
 * Verify CSRF token from a form submission
 *
 * @param string $token The token to verify
 * @return bool True if the token is valid, false otherwise
 */
function verify_csrf_token($token) {
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        return false;
    }
    
    return hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

/**
 * Redirect to another page
 *
 * @param string $url The URL to redirect to
 * @param bool $permanent Whether the redirect is permanent (301) or temporary (302)
 * @return void
 */
function redirect($url, $permanent = false) {
    if ($permanent) {
        header('HTTP/1.1 301 Moved Permanently');
    }
    
    header('Location: ' . $url);
    exit();
}

/**
 * Check if user is logged in
 *
 * @return bool True if the user is logged in, false otherwise
 */
function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check user role and permissions
 *
 * @param string|array $required_role The role(s) that have permission
 * @return bool True if the user has the required role, false otherwise
 */
function has_permission($required_role) {
    if (!is_logged_in()) {
        return false;
    }
    
    $user_role = $_SESSION['user_role'] ?? '';
    
    if (is_array($required_role)) {
        return in_array($user_role, $required_role);
    }
    
    return $user_role === $required_role;
}

/**
 * Display a flash message to the user
 *
 * @param string $message The message to display
 * @param string $type The type of message (success, error, warning, info)
 * @return void
 */
function set_flash_message($message, $type = 'info') {
    $_SESSION['flash_message'] = [
        'message' => $message,
        'type' => $type
    ];
}

/**
 * Get flash message if it exists
 *
 * @return array|null The flash message array or null if none exists
 */
function get_flash_message() {
    if (isset($_SESSION['flash_message'])) {
        $flash = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $flash;
    }
    
    return null;
}

/**
 * Get the current page URL
 *
 * @return string The current page URL
 */
function current_url() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    return $protocol . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}

/**
 * Get base name of current script
 *
 * @return string The base name of the current script
 */
function current_page() {
    return basename($_SERVER['SCRIPT_NAME'], '.php');
}

/**
 * Check if a string starts with a specific substring
 *
 * @param string $haystack The string to search in
 * @param string $needle The substring to search for
 * @return bool True if haystack starts with needle, false otherwise
 */
function starts_with($haystack, $needle) {
    return strncmp($haystack, $needle, strlen($needle)) === 0;
}

/**
 * Check if a string ends with a specific substring
 *
 * @param string $haystack The string to search in
 * @param string $needle The substring to search for
 * @return bool True if haystack ends with needle, false otherwise
 */
function ends_with($haystack, $needle) {
    return $needle === '' || substr($haystack, -strlen($needle)) === $needle;
}

/**
 * Convert a file size in bytes to a human-readable format
 *
 * @param int $bytes The file size in bytes
 * @param int $precision The number of decimal places (default: 2)
 * @return string The formatted file size
 */
function format_file_size($bytes, $precision = 2) {
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    
    $bytes /= (1 << (10 * $pow));
    
    return round($bytes, $precision) . ' ' . $units[$pow];
}

/**
 * Get a config value or return a default value if not found
 *
 * @param string $key The config key
 * @param mixed $default The default value if the key is not found
 * @return mixed The config value or the default value
 */
function get_config($key, $default = null) {
    return defined($key) ? constant($key) : $default;
}

/**
 * Get the correct path based on the user type
 *
 * @param string $user_type The user type (admin or employee)
 * @return string The base URL for the user type
 */
function get_base_url_for_user($user_type) {
    return strtolower($user_type) === 'admin' ? ADMIN_URL : EMPLOYEE_URL;
}

/**
 * Output JSON response and exit
 *
 * @param mixed $data The data to be encoded as JSON
 * @param int $status_code The HTTP status code (default: 200)
 * @return void
 */
function json_response($data, $status_code = 200) {
    http_response_code($status_code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Check if the current request is an AJAX request
 *
 * @return bool True if the request is an AJAX request, false otherwise
 */
function is_ajax_request() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Log a message to a specific log file
 *
 * @param string $message The message to log
 * @param string $log_file The log file path (default: system error log)
 * @return bool True if the message was logged successfully, false otherwise
 */
function log_message($message, $log_file = null) {
    $log_file = $log_file ?? ERROR_LOG_PATH;
    $timestamp = date('Y-m-d H:i:s');
    $log_entry = "[$timestamp] $message" . PHP_EOL;
    
    return file_put_contents($log_file, $log_entry, FILE_APPEND);
}

/**
 * Get the client IP address
 *
 * @return string The client IP address
 */
function get_client_ip() {
    $ip_address = '';
    
    if (isset($_SERVER['HTTP_CLIENT_IP'])) {
        $ip_address = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } elseif (isset($_SERVER['HTTP_X_FORWARDED'])) {
        $ip_address = $_SERVER['HTTP_X_FORWARDED'];
    } elseif (isset($_SERVER['HTTP_FORWARDED_FOR'])) {
        $ip_address = $_SERVER['HTTP_FORWARDED_FOR'];
    } elseif (isset($_SERVER['HTTP_FORWARDED'])) {
        $ip_address = $_SERVER['HTTP_FORWARDED'];
    } elseif (isset($_SERVER['REMOTE_ADDR'])) {
        $ip_address = $_SERVER['REMOTE_ADDR'];
    }
    
    // Use localhost IP if the IP is not valid
    if (!filter_var($ip_address, FILTER_VALIDATE_IP)) {
        $ip_address = '127.0.0.1';
    }
    
    return $ip_address;
}

/**
 * Generate an employee ID based on site and sequence
 *
 * @param string $site_code The site code (e.g., 'CAO', 'AMC NE')
 * @param int $sequence The sequence number for the employee
 * @return string The generated employee ID
 */
function generate_employee_id($site_code, $sequence) {
    $prefix = $site_code === 'CAO' ? CAO_ID_PREFIX : SITE_ID_PREFIX;
    return $prefix . str_pad($sequence, 3, '0', STR_PAD_LEFT);
}

/**
 * Get file extension from a filename
 *
 * @param string $filename The filename
 * @return string The file extension (lowercase, without dot)
 */
function get_file_extension($filename) {
    return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
}

/**
 * Check if a directory exists and create it if it doesn't
 *
 * @param string $dir The directory path
 * @param int $permissions The directory permissions (default: 0755)
 * @return bool True if the directory exists or was created successfully, false otherwise
 */
function ensure_dir_exists($dir, $permissions = 0755) {
    if (!file_exists($dir)) {
        return mkdir($dir, $permissions, true);
    }
    
    return is_dir($dir);
}