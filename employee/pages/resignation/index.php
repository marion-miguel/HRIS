<?php
/**
 * Employee Portal - Resignation
 * 
 * This file displays the resignation process and status for employees.
 * 
 * @package HRIS
 * @subpackage Employee
 */

// Initialize session and define constants
session_start();

// Set page info
$pageTitle = 'Resignation';
$currentPage = 'resignation';
$pageCss = ['resignation'];
$pageJs = ['resignation'];

// Include functions
require_once '../../includes/functions.php';

// Define BASE_URL if not defined
if (!defined('BASE_URL')) {
    $current_dir = dirname($_SERVER['PHP_SELF']);
    $depth = substr_count($current_dir, '/');
    $base_url = str_repeat('../', $depth);
    define('BASE_URL', $base_url);
}

// Include header
include_once '../../includes/header.php';
?>

<div class="page-content">
    <div class="container-fluid">
        <h1>Resignation</h1>
        <p>Resignation process and status will appear here.</p>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Resignation Status</h3>
    </div>
    <div class="card-body">
        <p>Status: <span class="badge badge-warning">Pending Initial Review</span></p>
        <a href="status.php" class="btn btn-primary">View Details</a>
    </div>
</div>

<?php
// Include footer
include_once '../../includes/footer.php';
?>