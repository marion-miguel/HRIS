<?php
/**
 * Format Helper Functions
 * 
 * This file contains formatting functions for numbers, currency, and text
 * used throughout the HRIS system.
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
 * Format a number with commas for thousands
 *
 * @param float $number The number to format
 * @param int $decimals The number of decimal places (default: 2)
 * @return string The formatted number
 */
function format_number($number, $decimals = 2) {
    if (!is_numeric($number)) {
        return $number;
    }
    
    return number_format($number, $decimals, '.', ',');
}

/**
 * Format a number as Philippine Peso currency
 *
 * @param float $amount The amount to format
 * @param int $decimals The number of decimal places (default: 2)
 * @param bool $include_symbol Whether to include the peso symbol (default: true)
 * @return string The formatted currency
 */
function format_peso($amount, $decimals = 2, $include_symbol = true) {
    if (!is_numeric($amount)) {
        return $amount;
    }
    
    $formatted = number_format($amount, $decimals, '.', ',');
    
    return $include_symbol ? '₱' . $formatted : $formatted;
}

/**
 * Format a number as a percentage
 *
 * @param float $value The value to format
 * @param int $decimals The number of decimal places (default: 2)
 * @param bool $include_symbol Whether to include the percentage symbol (default: true)
 * @return string The formatted percentage
 */
function format_percentage($value, $decimals = 2, $include_symbol = true) {
    if (!is_numeric($value)) {
        return $value;
    }
    
    $formatted = number_format($value, $decimals, '.', ',');
    
    return $include_symbol ? $formatted . '%' : $formatted;
}

/**
 * Convert a value to 2 decimal places for storage/calculations
 *
 * @param float $value The value to convert
 * @return float The converted value
 */
function decimal_value($value) {
    return round((float)$value, 2);
}

/**
 * Format a phone number for display
 *
 * @param string $phone The phone number to format
 * @return string The formatted phone number
 */
function format_phone($phone) {
    // Clean the phone number to just digits
    $digits = preg_replace('/[^0-9]/', '', $phone);
    
    // Format based on length and first digits
    $length = strlen($digits);
    
    // Philippine mobile number (11 digits with 09 prefix)
    if ($length === 11 && substr($digits, 0, 1) === '0' && substr($digits, 1, 1) === '9') {
        return sprintf('(%s) %s-%s', 
            substr($digits, 0, 4),    // 09XX
            substr($digits, 4, 3),    // XXX
            substr($digits, 7)        // XXXX
        );
    }
    
    // Philippines landline (8 digits, no area code)
    else if ($length === 8) {
        return sprintf('%s-%s',
            substr($digits, 0, 4),    // XXXX
            substr($digits, 4)        // XXXX
        );
    }
    
    // Philippines landline with area code (10 digits with 0 prefix)
    else if ($length === 10 && substr($digits, 0, 1) === '0') {
        return sprintf('(%s) %s-%s',
            substr($digits, 0, 3),    // 0XX
            substr($digits, 3, 3),    // XXX
            substr($digits, 6)        // XXXX
        );
    }
    
    // International or other format
    else if ($length > 10) {
        return sprintf('+%s %s %s',
            substr($digits, 0, 2),                // Country code
            substr($digits, 2, $length - 6),      // Area code and prefix
            substr($digits, $length - 4)          // Last 4 digits
        );
    }
    
    // Return as is if we can't determine the format
    return $phone;
}

/**
 * Convert a string to title case with exceptions
 *
 * @param string $string The string to convert
 * @return string The title-cased string
 */
function title_case($string) {
    // List of words that should not be capitalized
    $no_caps = ['a', 'an', 'the', 'for', 'and', 'nor', 'but', 'or', 'yet', 'so',
                'with', 'of', 'at', 'by', 'from', 'in', 'to', 'on', 'into'];
    
    // Initial capitalization of all words
    $words = explode(' ', mb_strtolower($string));
    $result = [];
    
    foreach ($words as $key => $word) {
        // Capitalize first and last word, and any word not in $no_caps
        if ($key === 0 || $key === count($words) - 1 || !in_array($word, $no_caps)) {
            $result[] = mb_strtoupper(mb_substr($word, 0, 1)) . mb_substr($word, 1);
        } else {
            $result[] = $word;
        }
    }
    
    return implode(' ', $result);
}

/**
 * Truncate a string to a specific length and add ellipsis
 *
 * @param string $string The string to truncate
 * @param int $length The maximum length (default: 100)
 * @param string $suffix The suffix to add (default: ...)
 * @return string The truncated string
 */
function truncate_string($string, $length = 100, $suffix = '...') {
    if (mb_strlen($string) <= $length) {
        return $string;
    }
    
    return rtrim(mb_substr($string, 0, $length)) . $suffix;
}

/**
 * Format a name based on specified format
 *
 * @param string $first_name First name
 * @param string $last_name Last name
 * @param string $middle_name Middle name (optional)
 * @param string $format Format type: 'full', 'last_first', 'first_last', 'initials' (default: full)
 * @return string The formatted name
 */
function format_name($first_name, $last_name, $middle_name = '', $format = 'full') {
    $first = trim($first_name);
    $last = trim($last_name);
    $middle = trim($middle_name);
    
    // Middle initial
    $middle_initial = '';
    if (!empty($middle)) {
        $middle_initial = mb_strtoupper(mb_substr($middle, 0, 1)) . '.';
    }
    
    switch ($format) {
        case 'last_first':
            // Last, First M.
            return $last . ', ' . $first . (!empty($middle_initial) ? ' ' . $middle_initial : '');
            
        case 'first_last':
            // First Last
            return $first . ' ' . $last;
            
        case 'full':
            // First M. Last
            return $first . (!empty($middle_initial) ? ' ' . $middle_initial : '') . ' ' . $last;
            
        case 'initials':
            // F.L.
            $first_initial = mb_strtoupper(mb_substr($first, 0, 1)) . '.';
            $last_initial = mb_strtoupper(mb_substr($last, 0, 1)) . '.';
            return $first_initial . $last_initial;
            
        default:
            return $first . ' ' . $last;
    }
}

/**
 * Format an employee ID with leading zeros
 *
 * @param string|int $site_code The site code or prefix (e.g., 800 for CAO)
 * @param int $id The employee sequence number
 * @return string The formatted employee ID
 */
function format_employee_id($site_code, $id) {
    // Make sure the ID has 3 digits with leading zeros
    $formatted_id = str_pad($id, 3, '0', STR_PAD_LEFT);
    
    return $site_code . $formatted_id;
}

/**
 * Format bytes to a human-readable size
 *
 * @param int $bytes The size in bytes
 * @param int $precision The number of decimal places (default: 2)
 * @return string The formatted file size
 */
function format_bytes($bytes, $precision = 2) {
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    
    $bytes /= pow(1024, $pow);
    
    return round($bytes, $precision) . ' ' . $units[$pow];
}

/**
 * Format a time duration in seconds to a human-readable format
 *
 * @param int $seconds The duration in seconds
 * @param bool $include_seconds Whether to include seconds in the output (default: true)
 * @return string The formatted duration
 */
function format_duration($seconds, $include_seconds = true) {
    $hours = floor($seconds / 3600);
    $minutes = floor(($seconds % 3600) / 60);
    $secs = $seconds % 60;
    
    $parts = [];
    
    if ($hours > 0) {
        $parts[] = $hours . ' ' . ($hours == 1 ? 'hour' : 'hours');
    }
    
    if ($minutes > 0) {
        $parts[] = $minutes . ' ' . ($minutes == 1 ? 'minute' : 'minutes');
    }
    
    if ($include_seconds && ($secs > 0 || (count($parts) == 0))) {
        $parts[] = $secs . ' ' . ($secs == 1 ? 'second' : 'seconds');
    }
    
    return implode(', ', $parts);
}

/**
 * Format an amount in words (for checks, legal documents)
 *
 * @param float $amount The amount to format
 * @param string $currency The currency name (default: 'PESOS')
 * @param string $cents_text The text for cents (default: 'CENTAVOS')
 * @return string The amount in words
 */
function amount_in_words($amount, $currency = 'PESOS', $cents_text = 'CENTAVOS') {
    // Convert the amount to a number with 2 decimal places
    $amount = (float)$amount;
    $formatted = number_format($amount, 2, '.', '');
    
    // Split into whole number and decimal parts
    $parts = explode('.', $formatted);
    $whole_number = (int)$parts[0];
    $cents = (int)$parts[1];
    
    // Words for numbers 1-19
    $words_array = [
        1 => 'ONE', 2 => 'TWO', 3 => 'THREE', 4 => 'FOUR', 5 => 'FIVE',
        6 => 'SIX', 7 => 'SEVEN', 8 => 'EIGHT', 9 => 'NINE', 10 => 'TEN',
        11 => 'ELEVEN', 12 => 'TWELVE', 13 => 'THIRTEEN', 14 => 'FOURTEEN', 
        15 => 'FIFTEEN', 16 => 'SIXTEEN', 17 => 'SEVENTEEN', 18 => 'EIGHTEEN', 19 => 'NINETEEN'
    ];
    // Words for tens
    $tens_array = [
        2 => 'TWENTY', 3 => 'THIRTY', 4 => 'FORTY', 5 => 'FIFTY',
        6 => 'SIXTY', 7 => 'SEVENTY', 8 => 'EIGHTY', 9 => 'NINETY'
    ];
    
    // Function to convert a number to words
    $number_to_words = function($number) use ($words_array, $tens_array) {
        if ($number == 0) {
            return '';
        } else if ($number < 20) {
            return $words_array[$number];
        } else if ($number < 100) {
            $ten = floor($number / 10);
            $unit = $number % 10;
            return $tens_array[$ten] . ($unit ? '-' . $words_array[$unit] : '');
        } else if ($number < 1000) {
            $hundred = floor($number / 100);
            $remainder = $number % 100;
            return $words_array[$hundred] . ' HUNDRED' . ($remainder ? ' ' . $number_to_words($remainder) : '');
        } else if ($number < 1000000) {
            $thousand = floor($number / 1000);
            $remainder = $number % 1000;
            return $number_to_words($thousand) . ' THOUSAND' . ($remainder ? ' ' . $number_to_words($remainder) : '');
        } else if ($number < 1000000000) {
            $million = floor($number / 1000000);
            $remainder = $number % 1000000;
            return $number_to_words($million) . ' MILLION' . ($remainder ? ' ' . $number_to_words($remainder) : '');
        } else {
            $billion = floor($number / 1000000000);
            $remainder = $number % 1000000000;
            return $number_to_words($billion) . ' BILLION' . ($remainder ? ' ' . $number_to_words($remainder) : '');
        }
    };
    
    // Convert whole number and cents parts to words
    $whole_in_words = $number_to_words($whole_number);
    $cents_in_words = $cents ? ' AND ' . $number_to_words($cents) . ' ' . $cents_text : '';
    
    // Handle zero amount
    if ($whole_number == 0 && $cents == 0) {
        return 'ZERO ' . $currency;
    }
    
    // Final formatting
    return ($whole_in_words ? $whole_in_words . ' ' . $currency : '') . $cents_in_words;
}

/**
 * Format a number as a grade/rating
 *
 * @param float $grade The grade value
 * @param int $decimals The number of decimal places (default: 2)
 * @return string The formatted grade
 */
function format_grade($grade, $decimals = 2) {
    return number_format((float)$grade, $decimals, '.', '');
}

/**
 * Format a fraction as a percentage
 *
 * @param int $numerator The numerator
 * @param int $denominator The denominator
 * @param int $decimals The number of decimal places (default: 0)
 * @param bool $include_symbol Whether to include the percentage symbol (default: true)
 * @return string The formatted percentage
 */
function fraction_to_percentage($numerator, $denominator, $decimals = 0, $include_symbol = true) {
    if ($denominator == 0) {
        return 'N/A';
    }
    
    $percentage = ($numerator / $denominator) * 100;
    return format_percentage($percentage, $decimals, $include_symbol);
}

/**
 * Format a number as a decimal with leading zeros
 *
 * @param int $number The number to format
 * @param int $length The desired total length (default: 4)
 * @return string The formatted number
 */
function format_numerical_id($number, $length = 4) {
    return str_pad($number, $length, '0', STR_PAD_LEFT);
}

/**
 * Format a decimal number as a time (HH:MM)
 *
 * @param float $decimal_time The time as a decimal number (e.g., 8.5 for 8:30)
 * @return string The formatted time (HH:MM)
 */
function decimal_to_time($decimal_time) {
    $hours = floor($decimal_time);
    $minutes = round(($decimal_time - $hours) * 60);
    
    // Handle overflow in minutes
    if ($minutes == 60) {
        $hours += 1;
        $minutes = 0;
    }
    
    return sprintf('%02d:%02d', $hours, $minutes);
}

/**
 * Convert a time (HH:MM) to a decimal number
 *
 * @param string $time The time in HH:MM format
 * @return float The time as a decimal number
 */
function time_to_decimal($time) {
    $parts = explode(':', $time);
    $hours = (int)$parts[0];
    $minutes = isset($parts[1]) ? (int)$parts[1] : 0;
    
    return $hours + ($minutes / 60);
}

/**
 * Format a text for safe HTML output
 *
 * @param string $text The text to format
 * @param bool $allow_nl2br Whether to convert newlines to <br> tags (default: true)
 * @return string The formatted text
 */
function format_text_for_html($text, $allow_nl2br = true) {
    $text = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    
    if ($allow_nl2br) {
        $text = nl2br($text);
    }
    
    return $text;
}

/**
 * Format a text for CSV output
 *
 * @param string $text The text to format
 * @return string The CSV-safe text
 */
function format_text_for_csv($text) {
    // Replace double quotes with two double quotes (CSV standard)
    $text = str_replace('"', '""', $text);
    
    // If the text contains commas, quotes, or newlines, wrap it in quotes
    if (preg_match('/[",\r\n]/', $text)) {
        $text = '"' . $text . '"';
    }
    
    return $text;
}

/**
 * Convert a datetime to the 12-hour format
 *
 * @param string $time The time in 24-hour format (HH:MM:SS or HH:MM)
 * @param bool $include_seconds Whether to include seconds (default: false)
 * @return string The time in 12-hour format (e.g., 2:30 PM)
 */
function format_12hour_time($time, $include_seconds = false) {
    if (empty($time)) {
        return '';
    }
    
    // Split the time into components
    $parts = explode(':', $time);
    $hour = (int)$parts[0];
    $minute = isset($parts[1]) ? (int)$parts[1] : 0;
    $second = isset($parts[2]) ? (int)$parts[2] : 0;
    
    // Determine AM/PM
    $ampm = ($hour >= 12) ? 'PM' : 'AM';
    
    // Convert hour from 24-hour to 12-hour format
    $hour_12 = ($hour % 12) ? $hour % 12 : 12;
    
    // Format the time
    if ($include_seconds) {
        return sprintf('%d:%02d:%02d %s', $hour_12, $minute, $second, $ampm);
    } else {
        return sprintf('%d:%02d %s', $hour_12, $minute, $ampm);
    }
}

/**
 * Format a Social Security System (SSS) number
 *
 * @param string $sss_number The SSS number to format
 * @return string The formatted SSS number
 */
function format_sss_number($sss_number) {
    // Clean the input to digits only
    $digits = preg_replace('/[^0-9]/', '', $sss_number);
    
    // Standard SSS number format: XX-XXXXXXX-X
    if (strlen($digits) == 10) {
        return substr($digits, 0, 2) . '-' . substr($digits, 2, 7) . '-' . substr($digits, 9, 1);
    }
    
    // Return as is if not matching the expected format
    return $sss_number;
}

/**
 * Format a Philippine Tax Identification Number (TIN)
 *
 * @param string $tin The TIN to format
 * @return string The formatted TIN
 */
function format_tin($tin) {
    // Clean the input to digits only
    $digits = preg_replace('/[^0-9]/', '', $tin);
    
    // Standard TIN format: XXX-XXX-XXX-XXX
    if (strlen($digits) == 12) {
        return substr($digits, 0, 3) . '-' . substr($digits, 3, 3) . '-' . 
               substr($digits, 6, 3) . '-' . substr($digits, 9, 3);
    }
    
    // Return as is if not matching the expected format
    return $tin;
}

/**
 * Format a PhilHealth number
 *
 * @param string $philhealth_number The PhilHealth number to format
 * @return string The formatted PhilHealth number
 */
function format_philhealth_number($philhealth_number) {
    // Clean the input to digits only
    $digits = preg_replace('/[^0-9]/', '', $philhealth_number);
    
    // Standard PhilHealth number format: XX-XXXXXXXXX-X
    if (strlen($digits) == 12) {
        return substr($digits, 0, 2) . '-' . substr($digits, 2, 9) . '-' . substr($digits, 11, 1);
    }
    
    // Return as is if not matching the expected format
    return $philhealth_number;
}

/**
 * Format a Pag-IBIG MID number
 *
 * @param string $pagibig_number The Pag-IBIG number to format
 * @return string The formatted Pag-IBIG number
 */
function format_pagibig_number($pagibig_number) {
    // Clean the input to digits only
    $digits = preg_replace('/[^0-9]/', '', $pagibig_number);
    
    // Standard Pag-IBIG MID format: XXXX-XXXX-XXXX
    if (strlen($digits) == 12) {
        return substr($digits, 0, 4) . '-' . substr($digits, 4, 4) . '-' . substr($digits, 8, 4);
    }
    
    // Return as is if not matching the expected format
    return $pagibig_number;
}

/**
 * Format a number as an ordinal (1st, 2nd, 3rd, etc.)
 *
 * @param int $number The number to format
 * @return string The ordinal number
 */
function ordinal_number($number) {
    $ends = ['th', 'st', 'nd', 'rd', 'th', 'th', 'th', 'th', 'th', 'th'];
    
    if ((($number % 100) >= 11) && (($number % 100) <= 13)) {
        return $number . 'th';
    } else {
        return $number . $ends[$number % 10];
    }
}

/**
 * Format an amount for accounting (negative in parentheses)
 *
 * @param float $amount The amount to format
 * @param int $decimals The number of decimal places (default: 2)
 * @param bool $include_symbol Whether to include the currency symbol (default: true)
 * @return string The formatted amount
 */
function format_accounting($amount, $decimals = 2, $include_symbol = true) {
    $symbol = $include_symbol ? '₱' : '';
    
    if ($amount < 0) {
        // Negative amount: (₱123.45)
        return '(' . $symbol . number_format(abs($amount), $decimals, '.', ',') . ')';
    } else {
        // Positive amount or zero: ₱123.45
        return $symbol . number_format($amount, $decimals, '.', ',');
    }
}

/**
 * Format a number as a ratio (1:2)
 *
 * @param int $numerator The numerator
 * @param int $denominator The denominator
 * @return string The formatted ratio
 */
function format_ratio($numerator, $denominator) {
    // Simplify the ratio
    $gcd = function($a, $b) use (&$gcd) {
        return $b ? $gcd($b, $a % $b) : $a;
    };
    
    $divisor = $gcd($numerator, $denominator);
    
    $simplified_numerator = $numerator / $divisor;
    $simplified_denominator = $denominator / $divisor;
    
    return $simplified_numerator . ':' . $simplified_denominator;
}

/**
 * Format a string as a slug (lowercase, hyphens instead of spaces)
 *
 * @param string $string The string to slugify
 * @return string The slug
 */
function slugify($string) {
    // Replace non-alphanumeric characters with hyphens
    $slug = preg_replace('/[^a-z0-9-]/', '-', strtolower($string));
    
    // Replace multiple hyphens with a single one
    $slug = preg_replace('/-+/', '-', $slug);
    
    // Remove leading and trailing hyphens
    $slug = trim($slug, '-');
    
    return $slug;
}