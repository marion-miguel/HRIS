<?php
/**
 * Validation Helper Functions
 * 
 * This file contains validation functions used throughout the HRIS system
 * to verify and sanitize user input before processing.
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
 * Validates if a value is not empty
 *
 * @param mixed $value The value to check
 * @return bool True if not empty, false otherwise
 */
function is_required($value) {
    return !empty(trim($value));
}

/**
 * Validates if a value is a valid email address
 *
 * @param string $email The email to validate
 * @return bool True if valid email, false otherwise
 */
function is_valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validates if a value is a numeric value
 *
 * @param mixed $value The value to check
 * @return bool True if numeric, false otherwise
 */
function is_numeric_value($value) {
    return is_numeric($value);
}

/**
 * Validates if a value is a positive number
 *
 * @param mixed $value The value to check
 * @return bool True if positive numeric, false otherwise
 */
function is_positive_number($value) {
    return is_numeric($value) && $value > 0;
}

/**
 * Validates if a value is a valid date
 *
 * @param string $date The date to validate (Y-m-d format)
 * @return bool True if valid date, false otherwise
 */
function is_valid_date($date) {
    $format = 'Y-m-d';
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

/**
 * Validates if a value is a valid date and time
 *
 * @param string $datetime The date and time to validate (Y-m-d H:i:s format)
 * @return bool True if valid datetime, false otherwise
 */
function is_valid_datetime($datetime) {
    $format = 'Y-m-d H:i:s';
    $d = DateTime::createFromFormat($format, $datetime);
    return $d && $d->format($format) === $datetime;
}

/**
 * Validates if a value is within a specific length range
 *
 * @param string $value The value to check
 * @param int $min The minimum length
 * @param int $max The maximum length
 * @return bool True if within range, false otherwise
 */
function is_length_between($value, $min, $max) {
    $length = strlen(trim($value));
    return $length >= $min && $length <= $max;
}

/**
 * Validates if a value matches a regular expression pattern
 *
 * @param string $value The value to check
 * @param string $pattern The regular expression pattern
 * @return bool True if matches, false otherwise
 */
function matches_pattern($value, $pattern) {
    return preg_match($pattern, $value) === 1;
}

/**
 * Validates if a value matches another value
 *
 * @param mixed $value1 The first value
 * @param mixed $value2 The second value
 * @return bool True if matching, false otherwise
 */
function values_match($value1, $value2) {
    return $value1 === $value2;
}

/**
 * Validates if a value is a valid phone number format
 *
 * @param string $phone The phone number to validate
 * @return bool True if valid phone format, false otherwise
 */
function is_valid_phone($phone) {
    // Allow +, spaces, dashes, and parentheses along with digits
    // This is a basic validation and might need adjustment based on country formats
    return preg_match('/^[+\d\s\-()]{7,20}$/', $phone) === 1;
}

/**
 * Validates if a value is a valid URL
 *
 * @param string $url The URL to validate
 * @return bool True if valid URL, false otherwise
 */
function is_valid_url($url) {
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

/**
 * Validates if a value is a valid IP address
 *
 * @param string $ip The IP address to validate
 * @return bool True if valid IP, false otherwise
 */
function is_valid_ip($ip) {
    return filter_var($ip, FILTER_VALIDATE_IP) !== false;
}

/**
 * Validates if a file has an allowed extension
 *
 * @param string $filename The filename to check
 * @param array $allowed_extensions Array of allowed extensions
 * @return bool True if extension is allowed, false otherwise
 */
function has_allowed_extension($filename, $allowed_extensions) {
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    return in_array($ext, $allowed_extensions);
}

/**
 * Validates if a file size is within allowed limits
 *
 * @param int $filesize The file size in bytes
 * @param int $max_size Maximum allowed size in bytes
 * @return bool True if size is within limit, false otherwise
 */
function is_allowed_file_size($filesize, $max_size) {
    return $filesize <= $max_size;
}

/**
 * Validates if a value is in a list of allowed values
 *
 * @param mixed $value The value to check
 * @param array $allowed_values Array of allowed values
 * @return bool True if value is allowed, false otherwise
 */
function is_in_list($value, $allowed_values) {
    return in_array($value, $allowed_values);
}

/**
 * Validates if a string contains only alphabetic characters
 *
 * @param string $value The value to check
 * @return bool True if alphabetic only, false otherwise
 */
function is_alpha($value) {
    return preg_match('/^[a-zA-Z]+$/', $value) === 1;
}

/**
 * Validates if a string contains only alphanumeric characters
 *
 * @param string $value The value to check
 * @return bool True if alphanumeric only, false otherwise
 */
function is_alphanumeric($value) {
    return preg_match('/^[a-zA-Z0-9]+$/', $value) === 1;
}

/**
 * Validates if a password meets strength requirements
 *
 * @param string $password The password to check
 * @param int $min_length Minimum required length (default: 8)
 * @return bool True if password is strong enough, false otherwise
 */
function is_strong_password($password, $min_length = 8) {
    // Check minimum length
    if (strlen($password) < $min_length) {
        return false;
    }
    
    // Check if contains at least one lowercase letter
    if (!preg_match('/[a-z]/', $password)) {
        return false;
    }
    
    // Check if contains at least one uppercase letter
    if (!preg_match('/[A-Z]/', $password)) {
        return false;
    }
    
    // Check if contains at least one digit
    if (!preg_match('/[0-9]/', $password)) {
        return false;
    }
    
    // Check if contains at least one special character
    if (!preg_match('/[^a-zA-Z0-9]/', $password)) {
        return false;
    }
    
    return true;
}

/**
 * Validates if a date is in the past
 *
 * @param string $date The date to check (Y-m-d format)
 * @return bool True if date is in the past, false otherwise
 */
function is_past_date($date) {
    if (!is_valid_date($date)) {
        return false;
    }
    
    $check_date = new DateTime($date);
    $today = new DateTime('today');
    
    return $check_date < $today;
}

/**
 * Validates if a date is in the future
 *
 * @param string $date The date to check (Y-m-d format)
 * @return bool True if date is in the future, false otherwise
 */
function is_future_date($date) {
    if (!is_valid_date($date)) {
        return false;
    }
    
    $check_date = new DateTime($date);
    $today = new DateTime('today');
    
    return $check_date > $today;
}

/**
 * Validates if a date is within a specific range
 *
 * @param string $date The date to check (Y-m-d format)
 * @param string $start_date The start date of the range (Y-m-d format)
 * @param string $end_date The end date of the range (Y-m-d format)
 * @return bool True if date is within range, false otherwise
 */
function is_date_in_range($date, $start_date, $end_date) {
    if (!is_valid_date($date) || !is_valid_date($start_date) || !is_valid_date($end_date)) {
        return false;
    }
    
    $check_date = new DateTime($date);
    $start = new DateTime($start_date);
    $end = new DateTime($end_date);
    
    return $check_date >= $start && $check_date <= $end;
}

/**
 * Validates data against multiple rules
 *
 * @param array $data The data to validate (field => value)
 * @param array $rules The validation rules (field => [rule => message])
 * @return array Array of errors (field => message) or empty array if valid
 */
function validate_data($data, $rules) {
    $errors = [];
    
    foreach ($rules as $field => $field_rules) {
        $value = $data[$field] ?? null;
        
        foreach ($field_rules as $rule => $message) {
            // Skip empty values for non-required fields
            if ($rule !== 'is_required' && empty($value) && !isset($field_rules['is_required'])) {
                continue;
            }
            
            // Handle validation functions with parameters
            if (is_array($rule)) {
                $func = $rule[0];
                $params = array_slice($rule, 1);
                array_unshift($params, $value);
                
                $is_valid = call_user_func_array($func, $params);
            } else {
                // Regular validation functions
                $is_valid = $rule($value);
            }
            
            if (!$is_valid) {
                $errors[$field] = $message;
                break; // Stop validating this field after first error
            }
        }
    }
    
    return $errors;
}