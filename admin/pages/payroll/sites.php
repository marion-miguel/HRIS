<?php
if (!defined('HRIS_SYSTEM')) {
    die('Direct access to this file is not allowed.');
}

// Payroll Management - Multi-location Payroll
// File: admin/pages/payroll/sites.php

// Set page-specific variables
$pageTitle = 'Multi-location Payroll';
$currentPage = 'payroll';
$pageCss = ['tables', 'payroll'];
$pageJs = ['main', 'payroll'];

// Include shared configuration
require_once __DIR__ . '/../../../shared/config/config.php';
require_once __DIR__ . '/../../../shared/helpers/functions.php';
require_once(dirname(__DIR__, 4) . '/shared/init.php');

// Mock site payroll data
$sitePayrolls = [
    [
        'id' => 1,
        'site_code' => 'CAO',
        'site_name' => 'Central Admin Office',
        'employee_series' => '800XXX',
        'total_employees' => 45,
        'active_employees' => 45,
        'gross_pay' => 2850000.00,
        'deductions' => 385000.00,
        'net_pay' => 2465000.00,
        'status' => 'Completed',
        'last_processed' => '2024-12-12 14:30:00',
        'processed_by' => 'HR Admin',
        'funding_sources' => [
            ['site' => 'AMC NE', 'percentage' => 50, 'amount' => 1425000.00],
            ['site' => 'Wise Buy Lucena', 'percentage' => 25, 'amount' => 712500.00],
            ['site' => 'Wise Choice Malabon', 'percentage' => 25, 'amount' => 712500.00]
        ]
    ],
    [
        'id' => 2,
        'site_code' => 'AMC_NE',
        'site_name' => 'AMC Nueva Ecija',
        'employee_series' => '200XXX',
        'total_employees' => 125,
        'active_employees' => 123,
        'gross_pay' => 4675000.00, // Includes CAO funding
        'deductions' => 642000.00,
        'net_pay' => 4033000.00,
        'status' => 'Completed',
        'last_processed' => '2024-12-12 15:45:00',
        'processed_by' => 'Operations Manager'
    ],
    [
        'id' => 3,
        'site_code' => 'WB_LUCENA',
        'site_name' => 'Wise Buy Lucena',
        'employee_series' => '300XXX',
        'total_employees' => 98,
        'active_employees' => 96,
        'gross_pay' => 2892500.00, // Includes CAO funding
        'deductions' => 395000.00,
        'net_pay' => 2497500.00,
        'status' => 'Processing',
        'last_processed' => '2024-12-12 16:20:00',
        'processed_by' => 'Site Admin'
    ],
    [
        'id' => 4,
        'site_code' => 'WC_MALABON',
        'site_name' => 'Wise Choice Malabon',
        'employee_series' => '400XXX',
        'total_employees' => 87,
        'active_employees' => 85,
        'gross_pay' => 2662500.00, // Includes CAO funding
        'deductions' => 358000.00,
        'net_pay' => 2304500.00,
        'status' => 'Pending',
        'last_processed' => null,
        'processed_by' => null
    ],
    [
        'id' => 5,
        'site_code' => 'BRAVO_CAA',
        'site_name' => 'Bravo CAA',
        'employee_series' => '500XXX',
        'total_employees' => 76,
        'active_employees' => 74,
        'gross_pay' => 1680000.00,
        'deductions' => 235000.00,
        'net_pay' => 1445000.00,
        'status' => 'Ready',
        'last_processed' => null,
        'processed_by' => null
    ]
];

// Calculate totals
$totalSites = count($sitePayrolls);
$totalEmployees = array_sum(array_column($sitePayrolls, 'active_employees'));
$totalGrossPay = array_sum(array_column($sitePayrolls, 'gross_pay'));
$totalNetPay = array_sum(array_column($sitePayrolls, 'net_pay'));

// Get filter parameters
$statusFilter = $_GET['status'] ?? '';
$searchTerm = $_GET['search'] ?? '';

include_once(dirname(__DIR__, 3) . '/includes/header.php');
include_once(dirname(__DIR__, 3) . '/includes/sidebar.php');
?>
<link rel="stylesheet" href="<?php echo BASE_URL; ?>admin/assets/css/payroll.css">

<div class="page-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-title-section">
            <nav class="breadcrumb">
                <a href="../dashboard.php">Dashboard</a>
                <span>/</span>
                <a href="index.php">Payroll</a>
                <span>/</span>
                <span>Multi-location Payroll</span>
            </nav>
            <h1 class="page-title">Multi-location Payroll Management</h1>
            <p class="page-subtitle">Monitor and manage payroll across all 37 sites plus CAO</p>
        </div>
        <div class="page-actions">
            <button type="button" class="btn btn-primary" onclick="bulkProcessPayroll()">
                <i class="fas fa-play"></i>
                Bulk Process
            </button>
            <button type="button" class="btn btn-success" onclick="generateConsolidatedReport()">
                <i class="fas fa-file-excel"></i>
                Consolidated Report
            </button>
            <a href="cao.php" class="btn btn-outline">
                <i class="fas fa-building"></i>
                CAO Management
            </a>
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="summary-stats">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-building"></i>
            </div>
            <div class="stat-content">
                <div class="stat-number"><?php echo $totalSites; ?></div>
                <div class="stat-label">Total Sites</div>
                <div class="stat-sublabel">37 + CAO</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-content">
                <div class="stat-number"><?php echo number_format($totalEmployees); ?></div>
                <div class="stat-label">Total Employees</div>
                <div class="stat-sublabel">Active workforce</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-content">
                <div class="stat-number">₱<?php echo number_format($totalGrossPay / 1000000, 1); ?>M</div>
                <div class="stat-label">Total Gross Pay</div>
                <div class="stat-sublabel">Current period</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-hand-holding-usd"></i>
            </div>
            <div class="stat-content">
                <div class="stat-number">₱<?php echo number_format($totalNetPay / 1000000, 1); ?>M</div>
                <div class="stat-label">Total Net Pay</div>
                <div class="stat-sublabel">For disbursement</div>
            </div>
        </div>
    </div>

    <!-- Filters and Controls -->
    <div class="filters-section">
        <div class="filters-wrapper">
            <form method="GET" class="filters-form">
                <div class="filter-group">
                    <label for="search">Search Sites</label>
                    <div class="input-with-icon">
                        <i class="fas fa-search"></i>
                        <input type="text" 
                               id="search" 
                               name="search" 
                               placeholder="Search by site name or code..."
                               value="<?php echo htmlspecialchars($searchTerm); ?>">
                    </div>
                </div>
                
                <div class="filter-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="">All Status</option>
                        <option value="Completed" <?php echo $statusFilter === 'Completed' ? 'selected' : ''; ?>>Completed</option>
                        <option value="Processing" <?php echo $statusFilter === 'Processing' ? 'selected' : ''; ?>>Processing</option>
                        <option value="Ready" <?php echo $statusFilter === 'Ready' ? 'selected' : ''; ?>>Ready</option>
                        <option value="Pending" <?php echo $statusFilter === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                    </select>
                </div>
                
                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter"></i>
                        Filter
                    </button>
                    <a href="sites.php" class="btn btn-outline">
                        <i class="fas fa-times"></i>
                        Clear
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Site Payroll Table -->
    <div class="content-section">
        <div class="table-container">
            <div class="table-header">
                <h3>Site Payroll Overview</h3>
                <div class="table-actions">
                    <div class="bulk-actions" id="bulkActions" style="display: none;">
                        <span class="selected-count">0 sites selected</span>
                        <button type="button" class="btn btn-sm btn-primary" onclick="bulkProcess()">
                            <i class="fas fa-play"></i>
                            Process Selected
                        </button>
                        <button type="button" class="btn btn-sm btn-outline" onclick="bulkExport()">
                            <i class="fas fa-download"></i>
                            Export Selected
                        </button>
                    </div>
                    
                    <button type="button" class="btn btn-sm btn-outline" onclick="refreshData()">
                        <i class="fas fa-sync"></i>
                        Refresh
                    </button>
                </div>
            </div>
            
            <div class="table-wrapper">
                <table class="data-table" id="sitesTable">
                    <thead>
                        <tr>
                            <th>
                                <input type="checkbox" id="selectAll">
                            </th>
                            <th>Site Information</th>
                            <th>Employees</th>
                            <th>Gross Pay</th>
                            <th>Deductions</th>
                            <th>Net Pay</th>
                            <th>Status</th>
                            <th>Last Processed</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sitePayrolls as $site): ?>
                        <tr data-site-id="<?php echo $site['id']; ?>" data-status="<?php echo strtolower($site['status']); ?>">
                            <td>
                                <input type="checkbox" name="selected_sites[]" value="<?php echo $site['id']; ?>">
                            </td>
                            <td>
                                <div class="site-info">
                                    <div class="site-name">
                                        <?php echo htmlspecialchars($site['site_name']); ?>
                                        <?php if ($site['site_code'] === 'CAO'): ?>
                                            <span class="site-badge cao">CAO</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="site-details">
                                        <span class="site-code"><?php echo htmlspecialchars($site['site_code']); ?></span>
                                        <span class="employee-series"><?php echo htmlspecialchars($site['employee_series']); ?></span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="employee-count">
                                    <div class="count-active"><?php echo $site['active_employees']; ?></div>
                                    <div class="count-total">of <?php echo $site['total_employees']; ?> total</div>
                                </div>
                            </td>
                            <td>
                                <div class="amount-cell">
                                    <div class="amount">₱<?php echo number_format($site['gross_pay']); ?></div>
                                    <?php if ($site['site_code'] === 'CAO'): ?>
                                        <div class="cao-note">Distributed cost</div>
                                    <?php elseif (isset($site['funding_sources'])): ?>
                                        <div class="funding-note">Includes CAO funding</div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div class="amount">₱<?php echo number_format($site['deductions']); ?></div>
                            </td>
                            <td>
                                <div class="amount primary">₱<?php echo number_format($site['net_pay']); ?></div>
                            </td>
                            <td>
                                <span class="status-badge status-<?php echo strtolower($site['status']); ?>">
                                    <?php echo $site['status']; ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($site['last_processed']): ?>
                                    <div class="processed-info">
                                        <div class="processed-date"><?php echo formatDate($site['last_processed']); ?></div>
                                        <div class="processed-by"><?php echo htmlspecialchars($site['processed_by']); ?></div>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted">Not processed</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button type="button" 
                                            class="btn btn-sm btn-outline" 
                                            onclick="viewSiteDetails(<?php echo $site['id']; ?>)"
                                            title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    
                                    <?php if ($site['status'] === 'Ready' || $site['status'] === 'Pending'): ?>
                                    <button type="button" 
                                            class="btn btn-sm btn-primary" 
                                            onclick="processSitePayroll(<?php echo $site['id']; ?>)"
                                            title="Process Payroll">
                                        <i class="fas fa-play"></i>
                                    </button>
                                    <?php endif; ?>
                                    
                                    <?php if ($site['status'] === 'Completed'): ?>
                                    <button type="button" 
                                            class="btn btn-sm btn-success" 
                                            onclick="downloadSiteReport(<?php echo $site['id']; ?>)"
                                            title="Download Report">
                                        <i class="fas fa-download"></i>
                                    </button>
                                    <?php endif; ?>
                                    
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-ghost dropdown-toggle" title="More actions">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <button type="button" class="dropdown-item" onclick="editSitePayroll(<?php echo $site['id']; ?>)">
                                                <i class="fas fa-edit"></i>
                                                Edit Payroll
                                            </button>
                                            <?php if ($site['site_code'] === 'CAO'): ?>
                                            <button type="button" class="dropdown-item" onclick="manageCaoFunding(<?php echo $site['id']; ?>)">
                                                <i class="fas fa-chart-pie"></i>
                                                Manage Funding
                                            </button>
                                            <?php endif; ?>
                                            <button type="button" class="dropdown-item" onclick="viewAuditTrail(<?php echo $site['id']; ?>)">
                                                <i class="fas fa-history"></i>
                                                Audit Trail
                                            </button>
                                            <div class="dropdown-divider"></div>
                                            <button type="button" class="dropdown-item text-warning" onclick="reprocessSitePayroll(<?php echo $site['id']; ?>)">
                                                <i class="fas fa-redo"></i>
                                                Reprocess
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- CAO Funding Breakdown -->
    <div class="content-section">
        <div class="cao-funding-section">
            <h3>CAO Payroll Funding Distribution</h3>
            <p>Central Admin Office payroll is funded through cost allocation from various sites</p>
            
            <div class="funding-breakdown">
                <?php 
                $caoSite = array_filter($sitePayrolls, fn($s) => $s['site_code'] === 'CAO')[0];
                if ($caoSite && isset($caoSite['funding_sources'])): 
                ?>
                <div class="funding-chart">
                    <div class="chart-container">
                        <!-- In real implementation, this would be a proper chart -->
                        <div class="funding-pie-mock">
                            <div class="pie-segment segment-1" style="transform: rotate(0deg);"></div>
                            <div class="pie-segment segment-2" style="transform: rotate(180deg);"></div>
                            <div class="pie-segment segment-3" style="transform: rotate(270deg);"></div>
                        </div>
                    </div>
                    <div class="funding-legend">
                        <?php foreach ($caoSite['funding_sources'] as $index => $source): ?>
                        <div class="legend-item">
                            <div class="legend-color color-<?php echo $index + 1; ?>"></div>
                            <div class="legend-details">
                                <div class="legend-site"><?php echo htmlspecialchars($source['site']); ?></div>
                                <div class="legend-amount">
                                    <?php echo $source['percentage']; ?>% - ₱<?php echo number_format($source['amount']); ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Site Details Modal -->
<div id="siteDetailsModal" class="modal modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Site Payroll Details</h3>
            <button type="button" class="modal-close" onclick="closeModal('siteDetailsModal')">&times;</button>
        </div>
        <div class="modal-body" id="siteDetailsContent">
            <!-- Content will be loaded dynamically -->
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeModal('siteDetailsModal')">
                Close
            </button>
        </div>
    </div>
</div>

<!-- Bulk Process Modal -->
<div id="bulkProcessModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Bulk Process Payroll</h3>
            <button type="button" class="modal-close" onclick="closeModal('bulkProcessModal')">&times;</button>
        </div>
        <div class="modal-body">
            <p>Process payroll for selected sites?</p>
            <div class="selected-sites-list" id="selectedSitesList">
                <!-- Will be populated by JavaScript -->
            </div>
            <div class="form-group">
                <label>
                    <input type="checkbox" id="generateReports" checked>
                    Generate individual site reports
                </label>
            </div>
            <div class="form-group">
                <label>
                    <input type="checkbox" id="sendNotifications">
                    Send completion notifications
                </label>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-primary" onclick="confirmBulkProcess()">
                <i class="fas fa-play"></i>
                Start Processing
            </button>
            <button type="button" class="btn btn-outline" onclick="closeModal('bulkProcessModal')">
                Cancel
            </button>
        </div>
    </div>
</div>

<script>
// Multi-location payroll JavaScript
document.addEventListener('DOMContentLoaded', function() {
    initializeSitePayrollTable();
});

function initializeSitePayrollTable() {
    // Handle select all functionality
    const selectAllCheckbox = document.getElementById('selectAll');
    const siteCheckboxes = document.querySelectorAll('input[name="selected_sites[]"]');
    const bulkActions = document.getElementById('bulkActions');
    
    selectAllCheckbox.addEventListener('change', function() {
        siteCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateBulkActions();
    });
    
    siteCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateBulkActions);
    });
    
    function updateBulkActions() {
        const selectedCheckboxes = document.querySelectorAll('input[name="selected_sites[]"]:checked');
        const selectedCount = selectedCheckboxes.length;
        
        if (selectedCount > 0) {
            bulkActions.style.display = 'flex';
            document.querySelector('.selected-count').textContent = `${selectedCount} sites selected`;
        } else {
            bulkActions.style.display = 'none';
        }
        
        // Update select all checkbox state
        selectAllCheckbox.indeterminate = selectedCount > 0 && selectedCount < siteCheckboxes.length;
        selectAllCheckbox.checked = selectedCount === siteCheckboxes.length;
    }
}

// Site actions
function viewSiteDetails(siteId) {
    // Load site details in modal
    document.getElementById('siteDetailsContent').innerHTML = `
        <div class="loading-placeholder">
            <i class="fas fa-spinner fa-spin"></i>
            <p>Loading site details...</p>
        </div>
    `;
    document.getElementById('siteDetailsModal').style.display = 'flex';
    
    // In real implementation, make AJAX call to load site details
    setTimeout(() => {
        document.getElementById('siteDetailsContent').innerHTML = `
            <div class="site-detail-content">
                <h4>Site Payroll Breakdown</h4>
                <div class="detail-grid">
                    <div class="detail-item">
                        <label>Total Employees:</label>
                        <span>125</span>
                    </div>
                    <div class="detail-item">
                        <label>Gross Pay:</label>
                        <span>₱3,250,000.00</span>
                    </div>
                    <div class="detail-item">
                        <label>Total Deductions:</label>
                        <span>₱445,000.00</span>
                    </div>
                    <div class="detail-item">
                        <label>Net Pay:</label>
                        <span>₱2,805,000.00</span>
                    </div>
                </div>
                <!-- More detailed breakdown would be shown here -->
            </div>
        `;
    }, 1000);
}

function processSitePayroll(siteId) {
        // Update UI to show processing status
        const row = document.querySelector(`tr[data-site-id="${siteId}"]`);
        if (row) {
            const statusBadge = row.querySelector('.status-badge');
            statusBadge.textContent = 'Processing';
            statusBadge.className = 'status-badge status-processing';
        }
    }
}

function downloadSiteReport(siteId) {
    // In real implementation, generate and download site report
    alert(`Downloading report for site ${siteId}...`);
}

function editSitePayroll(siteId) {
    // In real implementation, open edit modal or navigate to edit page
    alert(`Edit payroll for site ${siteId}`);
}

function manageCaoFunding(siteId) {
    // In real implementation, open CAO funding management modal
    alert(`Manage CAO funding distribution`);
}

function viewAuditTrail(siteId) {
    // In real implementation, show audit trail modal
    alert(`View audit trail for site ${siteId}`);
}

function reprocessSitePayroll(siteId) {
    if (confirm('Reprocess payroll for this site? This will override existing calculations.')) {
        alert(`Reprocessing payroll for site ${siteId}...`);
    }
}

// Bulk operations
function bulkProcessPayroll() {
    const selectedSites = document.querySelectorAll('input[name="selected_sites[]"]:checked');
    if (selectedSites.length === 0) {
        alert('Please select sites to process');
        return;
    }
    
    // Populate selected sites list
    const sitesList = document.getElementById('selectedSitesList');
    sitesList.innerHTML = '';
    
    selectedSites.forEach(checkbox => {
        const row = checkbox.closest('tr');
        const siteName = row.querySelector('.site-name').textContent.trim();
        const siteItem = document.createElement('div');
        siteItem.className = 'selected-site-item';
        siteItem.textContent = siteName;
        sitesList.appendChild(siteItem);
    });
    
    document.getElementById('bulkProcessModal').style.display = 'flex';
}

function confirmBulkProcess() {
    const generateReports = document.getElementById('generateReports').checked;
    const sendNotifications = document.getElementById('sendNotifications').checked;
    
    // In real implementation, start bulk processing
    alert('Bulk processing started...');
    closeModal('bulkProcessModal');
}

function bulkProcess() {
    bulkProcessPayroll();
}

function bulkExport() {
    const selected = getSelectedSites();
    if (selected.length === 0) {
        alert('Please select sites to export');
        return;
    }
    
    // In real implementation, export selected sites data
    alert(`Exporting data for ${selected.length} sites...`);
}

function generateConsolidatedReport() {
    // In real implementation, generate consolidated report for all sites
    alert('Generating consolidated payroll report...');
}

function refreshData() {
    // In real implementation, refresh payroll data
    window.location.reload();
}

// Modal functions
function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Utility functions
function getSelectedSites() {
    return Array.from(document.querySelectorAll('input[name="selected_sites[]"]:checked')).map(cb => cb.value);
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Handle dropdown menus
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('dropdown-toggle')) {
        e.stopPropagation();
        const dropdown = e.target.nextElementSibling;
        
        // Close other dropdowns
        document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
            if (menu !== dropdown) {
                menu.classList.remove('show');
            }
        });
        
        dropdown.classList.toggle('show');
    } else {
        // Close all dropdowns when clicking outside
        document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
            menu.classList.remove('show');
        });
    }
});

// Auto-refresh data every 30 seconds
setInterval(function() {
    // In real implementation, make AJAX call to refresh processing status
    console.log('Checking for payroll status updates...');
}, 30000);
</script>

<?php include_once(dirname(__DIR__, 3) . '/includes/footer.php'); ?>