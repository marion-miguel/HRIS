<?php
/**
 * Shared Components
 * 
 * This file prevents direct access to the shared directory.
 * All HRIS shared resources must be included through appropriate channels.
 * 
 * @package HRIS
 * @version 1.0.0
 */

// Prevent direct access
header('HTTP/1.0 403 Forbidden');
die('Direct access to this resource is forbidden.');
?>