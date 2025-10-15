<?php
// Employee Management - Employee List
// File: admin/pages/employees/index.php

// Set page-specific variables
$pageTitle = 'Employee Management';
$currentPage = 'employees';
$pageCss = ['tables', 'forms'];
$pageJs = ['main', 'forms'];

// Include shared configuration
require_once __DIR__ . '/../../../shared/config/config.php';
require_once __DIR__ . '/../../../shared/helpers/functions.php';

// Mock employee data (will be replaced with database calls)
$employees = [
    [
        'id' => '800001',
        'employee_id' => '800001',
        'full_name' => 'Juan Cruz',
        'position' => 'Sales Manager',
        'department' => 'Sales',
        'site' => 'CAO',
        'hire_date' => '2023-01-15',
        'status' => 'Active',
        'email' => 'juan.cruz@company.com',
        'phone' => '+63 912 345 6789'
    ],
    [
        'id' => '200001',
        'employee_id' => '200001',
        'full_name' => 'Maria Santos',
        'position' => 'Admin Supervisor',
        'department' => 'Administration',
        'site' => 'AMC NE',
        'hire_date' => '2022-03-20',
        'status' => 'Active',
        'email' => 'maria.santos@company.com',
        'phone' => '+63 918 765 4321'
    ],
    [
        'id' => '200002',
        'employee_id' => '200002',
        'full_name' => 'Roberto Garcia',
        'position' => 'Sales Agent',
        'department' => 'Sales',
        'site' => 'AMC NE',
        'hire_date' => '2023-08-10',
        'status' => 'Probationary',
        'email' => 'roberto.garcia@company.com',
        'phone' => '+63 917 234 5678'
    ]
];

// Site options for filtering
$sites = [
    'CAO' => 'Central Admin Office',
    'AMC_NE' => 'AMC Nueva Ecija',
    'WB_LUCENA' => 'Wise Buy Lucena',
    'WC_MALABON' => 'Wise Choice Malabon',
    'BRAVO_CAA' => 'Bravo CAA'
];

// Get filter parameters
$search = $_GET['search'] ?? '';
$site_filter = $_GET['site'] ?? '';
$status_filter = $_GET['status'] ?? '';

// Include header with sidebar
include '../../includes/header.php';
?>

<div class="page-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-title-section">
            <h1 class="page-title">Employee Management</h1>
            <p class="page-subtitle">Manage employee records and information across all locations</p>
        </div>
        <div class="page-actions">
            <a href="add.php" class="btn btn-primary">
                <i class="fas fa-user-plus"></i>
                Add New Employee
            </a>
            <button type="button" class="btn btn-outline" onclick="exportEmployees()">
                <i class="fas fa-download"></i>
                Export
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-content">
                <div class="stat-number"><?php echo count($employees); ?></div>
                <div class="stat-label">Total Employees</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">
                <i class="fas fa-user-check"></i>
            </div>
            <div class="stat-content">
                <div class="stat-number"><?php echo count(array_filter($employees, fn($e) => $e['status'] === 'Active')); ?></div>
                <div class="stat-label">Active</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange">
                <i class="fas fa-user-clock"></i>
            </div>
            <div class="stat-content">
                <div class="stat-number"><?php echo count(array_filter($employees, fn($e) => $e['status'] === 'Probationary')); ?></div>
                <div class="stat-label">Probationary</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple">
                <i class="fas fa-building"></i>
            </div>
            <div class="stat-content">
                <div class="stat-number">38</div>
                <div class="stat-label">Locations</div>
            </div>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="filters-section">
        <div class="filters-wrapper">
            <form method="GET" class="filters-form">
                <div class="filter-group">
                    <label for="search">Search</label>
                    <div class="input-with-icon">
                        <i class="fas fa-search"></i>
                        <input type="text" 
                               id="search" 
                               name="search" 
                               placeholder="Search by name, ID, or email..."
                               value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                </div>
                
                <div class="filter-group">
                    <label for="site">Site</label>
                    <select id="site" name="site">
                        <option value="">All Sites</option>
                        <?php foreach ($sites as $key => $name): ?>
                            <option value="<?php echo $key; ?>" <?php echo $site_filter === $key ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($name); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="">All Status</option>
                        <option value="Active" <?php echo $status_filter === 'Active' ? 'selected' : ''; ?>>Active</option>
                        <option value="Probationary" <?php echo $status_filter === 'Probationary' ? 'selected' : ''; ?>>Probationary</option>
                        <option value="Inactive" <?php echo $status_filter === 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                
                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i>
                        Filter
                    </button>
                    <a href="index.php" class="btn btn-outline">
                        <i class="fas fa-times"></i>
                        Clear
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Employees Table -->
    <div class="content-section">
        <div class="table-container">
            <div class="table-header">
                <h3>Employee List</h3>
                <div class="table-actions">
                    <button type="button" class="btn btn-sm btn-outline" onclick="toggleColumnVisibility()">
                        <i class="fas fa-columns"></i>
                        Columns
                    </button>
                </div>
            </div>
            
            <div class="table-wrapper">
                <table class="data-table" id="employeeTable">
                    <thead>
                        <tr>
                            <th>
                                <input type="checkbox" id="selectAll">
                            </th>
                            <th>Employee ID</th>
                            <th>Full Name</th>
                            <th>Position</th>
                            <th>Department</th>
                            <th>Site</th>
                            <th>Hire Date</th>
                            <th>Status</th>
                            <th>Contact</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($employees as $employee): ?>
                        <tr data-employee-id="<?php echo $employee['id']; ?>">
                            <td>
                                <input type="checkbox" name="selected_employees[]" value="<?php echo $employee['id']; ?>">
                            </td>
                            <td>
                                <span class="employee-id"><?php echo htmlspecialchars($employee['employee_id']); ?></span>
                            </td>
                            <td>
                                <div class="employee-info">
                                    <div class="employee-avatar">
                                        <?php echo strtoupper(substr($employee['full_name'], 0, 2)); ?>
                                    </div>
                                    <div class="employee-details">
                                        <div class="employee-name"><?php echo htmlspecialchars($employee['full_name']); ?></div>
                                        <div class="employee-email"><?php echo htmlspecialchars($employee['email']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($employee['position']); ?></td>
                            <td><?php echo htmlspecialchars($employee['department']); ?></td>
                            <td>
                                <span class="site-badge"><?php echo htmlspecialchars($employee['site']); ?></span>
                            </td>
                            <td><?php echo formatDate($employee['hire_date']); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo strtolower($employee['status']); ?>">
                                    <?php echo $employee['status']; ?>
                                </span>
                            </td>
                            <td>
                                <div class="contact-info">
                                    <div><?php echo htmlspecialchars($employee['phone']); ?></div>
                                </div>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="view.php?id=<?php echo $employee['id']; ?>" 
                                       class="btn btn-sm btn-outline"
                                       title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="edit.php?id=<?php echo $employee['id']; ?>" 
                                       class="btn btn-sm btn-primary"
                                       title="Edit Employee">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="masterfile.php?id=<?php echo $employee['id']; ?>" 
                                       class="btn btn-sm btn-success"
                                       title="201 File">
                                        <i class="fas fa-folder"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Table Pagination -->
            <div class="table-footer">
                <div class="table-info">
                    Showing 1 to <?php echo count($employees); ?> of <?php echo count($employees); ?> entries
                </div>
                <div class="pagination">
                    <button class="pagination-btn" disabled>
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <span class="pagination-current">1</span>
                    <button class="pagination-btn" disabled>
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Actions Panel (Hidden by default) -->
    <div class="bulk-actions-panel" id="bulkActionsPanel" style="display: none;">
        <div class="bulk-actions-content">
            <span class="selected-count">0 employees selected</span>
            <div class="bulk-actions-buttons">
                <button type="button" class="btn btn-outline" onclick="exportSelected()">
                    <i class="fas fa-download"></i>
                    Export Selected
                </button>
                <button type="button" class="btn btn-warning" onclick="bulkUpdateStatus()">
                    <i class="fas fa-edit"></i>
                    Update Status
                </button>
                <button type="button" class="btn btn-danger" onclick="confirmBulkAction()">
                    <i class="fas fa-trash"></i>
                    Deactivate
                </button>
            </div>
            <button type="button" class="btn btn-ghost" onclick="clearSelection()">
                <i class="fas fa-times"></i>
                Clear Selection
            </button>
        </div>
    </div>
</div>

<script>
// Employee management JavaScript functions
document.addEventListener('DOMContentLoaded', function() {
    initializeEmployeeTable();
});

function initializeEmployeeTable() {
    // Handle select all checkbox
    const selectAllCheckbox = document.getElementById('selectAll');
    const employeeCheckboxes = document.querySelectorAll('input[name="selected_employees[]"]');
    const bulkActionsPanel = document.getElementById('bulkActionsPanel');
    
    selectAllCheckbox.addEventListener('change', function() {
        employeeCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateBulkActionsPanel();
    });
    
    employeeCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateBulkActionsPanel);
    });
    
    function updateBulkActionsPanel() {
        const selectedCheckboxes = document.querySelectorAll('input[name="selected_employees[]"]:checked');
        const selectedCount = selectedCheckboxes.length;
        
        if (selectedCount > 0) {
            bulkActionsPanel.style.display = 'block';
            document.querySelector('.selected-count').textContent = `${selectedCount} employee${selectedCount > 1 ? 's' : ''} selected`;
        } else {
            bulkActionsPanel.style.display = 'none';
        }
        
        // Update select all checkbox state
        selectAllCheckbox.indeterminate = selectedCount > 0 && selectedCount < employeeCheckboxes.length;
        selectAllCheckbox.checked = selectedCount === employeeCheckboxes.length;
    }
}

function exportEmployees() {
    // Export all employees functionality
    alert('Export all employees functionality would be implemented here');
}

function exportSelected() {
    const selected = getSelectedEmployees();
    if (selected.length === 0) {
        alert('Please select employees to export');
        return;
    }
    alert(`Export ${selected.length} selected employees functionality would be implemented here`);
}

function bulkUpdateStatus() {
    const selected = getSelectedEmployees();
    if (selected.length === 0) {
        alert('Please select employees to update');
        return;
    }
    alert(`Bulk update status for ${selected.length} employees functionality would be implemented here`);
}

function confirmBulkAction() {
    const selected = getSelectedEmployees();
    if (selected.length === 0) {
        alert('Please select employees to deactivate');
        return;
    }
    
    if (confirm(`Are you sure you want to deactivate ${selected.length} employee${selected.length > 1 ? 's' : ''}?`)) {
        alert('Bulk deactivation functionality would be implemented here');
    }
}

function clearSelection() {
    document.querySelectorAll('input[name="selected_employees[]"]').forEach(checkbox => {
        checkbox.checked = false;
    });
    document.getElementById('selectAll').checked = false;
    document.getElementById('bulkActionsPanel').style.display = 'none';
}

function getSelectedEmployees() {
    const selected = [];
    document.querySelectorAll('input[name="selected_employees[]"]:checked').forEach(checkbox => {
        selected.push(checkbox.value);
    });
    return selected;
}

function toggleColumnVisibility() {
    alert('Column visibility toggle functionality would be implemented here');
}

// Helper function for date formatting
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}
</script>

<?php include '../../includes/footer.php'; ?>