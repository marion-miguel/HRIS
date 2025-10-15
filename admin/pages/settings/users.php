<?php
require_once(dirname(__DIR__, 4) . '/shared/init.php');
include_once(dirname(__DIR__, 3) . '/includes/header.php');
include_once(dirname(__DIR__, 3) . '/includes/sidebar.php');
?>
<link rel="stylesheet" href="<?php echo BASE_URL; ?>admin/assets/css/forms.css">
<?php
if (!defined('HRIS_SYSTEM')) {
    die('Direct access to this file is not allowed.');
}
/**
 * User Management
 * 
 * This page allows administrators to manage system users, including
 * creating, editing, and controlling access to the various HRIS modules.
 * It handles user roles, permissions, and access control.
 *
 * @package HRIS
 * @subpackage Admin/Settings
 */

// Set page title and other variables
$pageTitle = 'User Management';
$currentPage = 'settings';

// Additional CSS files
$pageCss = ['settings', 'tables'];

// Additional JS files
$pageJs = ['settings', 'users'];

// Include header
require_once($_SERVER['DOCUMENT_ROOT'] . '/hris_project/admin/includes/header.php');

// Sample user data for demonstration
$userData = [
    [
        'id' => 1,
        'username' => 'admin',
        'name' => 'System Administrator',
        'email' => 'admin@hris.localhost',
        'role' => 'Super Administrator',
        'site' => 'CAO',
        'status' => 'active',
        'last_login' => '2025-10-04 08:15:23'
    ],
    [
        'id' => 2,
        'username' => 'hr_manager',
        'name' => 'HR Manager',
        'email' => 'hr.manager@hris.localhost',
        'role' => 'HR Manager',
        'site' => 'CAO',
        'status' => 'active',
        'last_login' => '2025-10-03 16:42:11'
    ],
    [
        'id' => 3,
        'username' => 'payroll_admin',
        'name' => 'Payroll Administrator',
        'email' => 'payroll@hris.localhost',
        'role' => 'Payroll Admin',
        'site' => 'CAO',
        'status' => 'active',
        'last_login' => '2025-10-04 09:05:38'
    ],
    [
        'id' => 4,
        'username' => 'site_admin_ne',
        'name' => 'NE Site Admin',
        'email' => 'ne.admin@hris.localhost',
        'role' => 'Site Admin',
        'site' => 'AMC-NE',
        'status' => 'active',
        'last_login' => '2025-10-02 14:22:05'
    ],
    [
        'id' => 5,
        'username' => 'site_admin_lcn',
        'name' => 'Lucena Site Admin',
        'email' => 'lcn.admin@hris.localhost',
        'role' => 'Site Admin',
        'site' => 'WB-LCN',
        'status' => 'inactive',
        'last_login' => '2025-09-28 10:15:42'
    ]
];

// Available user roles for dropdown
$userRoles = [
    'Super Administrator' => [
        'description' => 'Full system access with no restrictions',
        'permissions' => 'All modules and functionalities'
    ],
    'HR Manager' => [
        'description' => 'HR department head with oversight capabilities',
        'permissions' => 'All HR modules, employee records, limited settings access'
    ],
    'Payroll Admin' => [
        'description' => 'Manages payroll processing and reports',
        'permissions' => 'Payroll processing, payroll reports, employee salary data'
    ],
    'Site Admin' => [
        'description' => 'Manages a specific site location',
        'permissions' => 'Site-specific employee records, attendance, limited payroll view'
    ],
    'HR Assistant' => [
        'description' => 'Assists with HR daily operations',
        'permissions' => 'Employee records, attendance, leave management, limited edit rights'
    ],
    'Finance Manager' => [
        'description' => 'Oversees financial aspects of HR',
        'permissions' => 'Payroll review, financial reports, cost center management'
    ],
    'Department Head' => [
        'description' => 'Manages specific department staff',
        'permissions' => 'Performance review, leave approval for department staff'
    ],
    'Employee' => [
        'description' => 'Basic employee access',
        'permissions' => 'Own profile, attendance, leave requests, payslips'
    ]
];

// Site data for dropdown
$siteOptions = [
    'CAO' => 'Central Admin Office',
    'AMC-NE' => 'AMC Nueva Ecija',
    'WB-LCN' => 'Wise Buy Lucena',
    'WC-MLB' => 'Wise Choice Malabon',
    'BRV-CAA' => 'Bravo CAA'
];
?>

<!-- Breadcrumbs -->
<div class="breadcrumbs">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>admin/index.php">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>admin/pages/settings/index.php">Settings</a></li>
            <li class="breadcrumb-item active" aria-current="page">User Management</li>
        </ol>
    </nav>
</div>

<!-- Settings Content -->
<div class="settings-content">
    <div class="row">
        <!-- Settings Menu -->
        <div class="col-md-3">
            <div class="card settings-menu">
                <div class="card-header">
                    <h5>Settings</h5>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <a href="<?php echo BASE_URL; ?>admin/pages/settings/index.php">
                            <i class="fas fa-home"></i> Overview
                        </a>
                    </li>
                    <li class="list-group-item">
                        <a href="<?php echo BASE_URL; ?>admin/pages/settings/sites.php">
                            <i class="fas fa-building"></i> Site Configuration
                        </a>
                    </li>
                    <li class="list-group-item active">
                        <a href="<?php echo BASE_URL; ?>admin/pages/settings/users.php">
                            <i class="fas fa-users-cog"></i> User Management
                        </a>
                    </li>
                    <li class="list-group-item">
                        <a href="<?php echo BASE_URL; ?>admin/pages/settings/company.php">
                            <i class="fas fa-briefcase"></i> Company Settings
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- User Management Content -->
        <div class="col-md-9">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>User Management</h5>
                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addUserModal">
                        <i class="fas fa-user-plus"></i> Add New User
                    </button>
                </div>
                <div class="card-body">
                    <!-- User Statistics -->
                    <div class="row stats-row mb-4">
                        <div class="col-md-3">
                            <div class="stats-box">
                                <span class="stats-icon"><i class="fas fa-users"></i></span>
                                <div class="stats-info">
                                    <h5>Total Users</h5>
                                    <span>45</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stats-box">
                                <span class="stats-icon"><i class="fas fa-user-check"></i></span>
                                <div class="stats-info">
                                    <h5>Active Users</h5>
                                    <span>38</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stats-box">
                                <span class="stats-icon"><i class="fas fa-user-shield"></i></span>
                                <div class="stats-info">
                                    <h5>Admin Users</h5>
                                    <span>12</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stats-box">
                                <span class="stats-icon"><i class="fas fa-user-clock"></i></span>
                                <div class="stats-info">
                                    <h5>New Users (30d)</h5>
                                    <span>5</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Search and Filter -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Search users..." id="userSearch">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select class="form-control" id="roleFilter">
                                <option value="">All Roles</option>
                                <?php foreach(array_keys($userRoles) as $role): ?>
                                <option value="<?php echo strtolower(str_replace(' ', '_', $role)); ?>"><?php echo $role; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-control" id="siteFilter">
                                <option value="">All Sites</option>
                                <?php foreach($siteOptions as $code => $name): ?>
                                <option value="<?php echo $code; ?>"><?php echo $code; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Users Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="usersTable">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Username</th>
                                    <th>Name</th>
                                    <th>Role</th>
                                    <th>Site</th>
                                    <th>Status</th>
                                    <th>Last Login</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($userData as $user): ?>
                                <tr>
                                    <td><?php echo $user['username']; ?></td>
                                    <td><?php echo $user['name']; ?></td>
                                    <td><?php echo $user['role']; ?></td>
                                    <td><?php echo $user['site']; ?></td>
                                    <td>
                                        <?php if($user['status'] == 'active'): ?>
                                            <span class="badge badge-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo formatDateTime($user['last_login']); ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#editUserModal-<?php echo $user['id']; ?>" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-info" data-toggle="modal" data-target="#permissionsModal-<?php echo $user['id']; ?>" title="Permissions">
                                                <i class="fas fa-key"></i>
                                            </button>
                                            <?php if($user['username'] != 'admin'): ?>
                                            <button type="button" class="btn btn-danger btn-delete-user" data-id="<?php echo $user['id']; ?>" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <nav aria-label="User pagination" class="mt-4">
                        <ul class="pagination justify-content-center">
                            <li class="page-item disabled">
                                <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                            </li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item">
                                <a class="page-link" href="#">Next</a>
                            </li>
                        </ul>
                    </nav>

                    <!-- Role Information -->
                    <div class="role-info mt-4">
                        <h5>User Role Information</h5>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Role</th>
                                        <th>Description</th>
                                        <th>Permissions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($userRoles as $role => $details): ?>
                                    <tr>
                                        <td><strong><?php echo $role; ?></strong></td>
                                        <td><?php echo $details['description']; ?></td>
                                        <td><?php echo $details['permissions']; ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" role="dialog" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addUserModalLabel">Add New User</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addUserForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="username">Username <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="username" name="username" required>
                                <small class="form-text text-muted">Must be unique, lowercase, no spaces</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="firstName">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="firstName" name="first_name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="lastName">Last Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="lastName" name="last_name" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="password">Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" id="password" name="password" required>
                                <small class="form-text text-muted">Min 8 characters, include numbers and symbols</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="confirmPassword">Confirm Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" id="confirmPassword" name="confirm_password" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="role">Role <span class="text-danger">*</span></label>
                                <select class="form-control" id="role" name="role" required>
                                    <option value="">Select Role</option>
                                    <?php foreach(array_keys($userRoles) as $role): ?>
                                    <option value="<?php echo $role; ?>"><?php echo $role; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="site">Site <span class="text-danger">*</span></label>
                                <select class="form-control" id="site" name="site" required>
                                    <option value="">Select Site</option>
                                    <?php foreach($siteOptions as $code => $name): ?>
                                    <option value="<?php echo $code; ?>"><?php echo $name; ?> (<?php echo $code; ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="employeeId">Associate Employee (Optional)</label>
                                <select class="form-control" id="employeeId" name="employee_id">
                                    <option value="">Not Associated</option>
                                    <option value="1001">Juan Cruz (ID: 200001)</option>
                                    <option value="1002">Maria Santos (ID: 200002)</option>
                                    <option value="1003">Pedro Reyes (ID: 800005)</option>
                                </select>
                                <small class="form-text text-muted">Link to employee record if this user is an employee</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Access Options</label>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="forcePasswordChange" name="force_password_change" checked>
                                    <label class="custom-control-label" for="forcePasswordChange">Force password change on first login</label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="emailCredentials" name="email_credentials" checked>
                                    <label class="custom-control-label" for="emailCredentials">Email login credentials to user</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit User Modals (Generated dynamically for each user) -->
<?php foreach($userData as $user): ?>
<div class="modal fade" id="editUserModal-<?php echo $user['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="editUserModalLabel-<?php echo $user['id']; ?>" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editUserModalLabel-<?php echo $user['id']; ?>">Edit User: <?php echo $user['name']; ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editUserForm-<?php echo $user['id']; ?>">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="username-<?php echo $user['id']; ?>">Username</label>
                                <input type="text" class="form-control" id="username-<?php echo $user['id']; ?>" name="username" value="<?php echo $user['username']; ?>" <?php echo ($user['username'] == 'admin') ? 'readonly' : ''; ?>>
                                <?php if($user['username'] == 'admin'): ?>
                                <small class="form-text text-muted">Admin username cannot be changed</small>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email-<?php echo $user['id']; ?>">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email-<?php echo $user['id']; ?>" name="email" value="<?php echo $user['email']; ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name-<?php echo $user['id']; ?>">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name-<?php echo $user['id']; ?>" name="name" value="<?php echo $user['name']; ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="role-<?php echo $user['id']; ?>">Role <span class="text-danger">*</span></label>
                                <select class="form-control" id="role-<?php echo $user['id']; ?>" name="role" <?php echo ($user['username'] == 'admin') ? 'disabled' : ''; ?> required>
                                    <?php foreach(array_keys($userRoles) as $role): ?>
                                    <option value="<?php echo $role; ?>" <?php echo ($user['role'] == $role) ? 'selected' : ''; ?>><?php echo $role; ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if($user['username'] == 'admin'): ?>
                                <small class="form-text text-muted">Admin role cannot be changed</small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="site-<?php echo $user['id']; ?>">Site <span class="text-danger">*</span></label>
                                <select class="form-control" id="site-<?php echo $user['id']; ?>" name="site" required>
                                    <?php foreach($siteOptions as $code => $name): ?>
                                    <option value="<?php echo $code; ?>" <?php echo ($user['site'] == $code) ? 'selected' : ''; ?>><?php echo $name; ?> (<?php echo $code; ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status-<?php echo $user['id']; ?>">Status</label>
                                <select class="form-control" id="status-<?php echo $user['id']; ?>" name="status" <?php echo ($user['username'] == 'admin') ? 'disabled' : ''; ?>>
                                    <option value="active" <?php echo ($user['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                                    <option value="inactive" <?php echo ($user['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                                </select>
                                <?php if($user['username'] == 'admin'): ?>
                                <small class="form-text text-muted">Admin status cannot be changed</small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="newPassword-<?php echo $user['id']; ?>">Change Password (leave blank to keep current)</label>
                                <input type="password" class="form-control" id="newPassword-<?php echo $user['id']; ?>" name="new_password">
                                <small class="form-text text-muted">Min 8 characters, include numbers and symbols</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="forcePasswordChange-<?php echo $user['id']; ?>" name="force_password_change">
                                    <label class="custom-control-label" for="forcePasswordChange-<?php echo $user['id']; ?>">Force password change on next login</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Permissions Modal -->
<div class="modal fade" id="permissionsModal-<?php echo $user['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="permissionsModalLabel-<?php echo $user['id']; ?>" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="permissionsModalLabel-<?php echo $user['id']; ?>">User Permissions: <?php echo $user['name']; ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="permissionsForm-<?php echo $user['id']; ?>">
                <div class="modal-body">
                    <p class="mb-3">Manage specific permissions for this user. Default permissions are based on the user's role (<?php echo $user['role']; ?>).</p>
                    
                    <?php if($user['username'] == 'admin'): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> The system administrator has all permissions by default and cannot be modified.
                    </div>
                    <?php endif; ?>
                    
                    <div class="permissions-container" <?php echo ($user['username'] == 'admin') ? 'style="opacity: 0.7; pointer-events: none;"' : ''; ?>>
                        <!-- Employee Management -->
                        <div class="permission-section mb-4">
                            <h6>Employee Management</h6>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="emp_view-<?php echo $user['id']; ?>" name="permissions[emp_view]" checked>
                                        <label class="custom-control-label" for="emp_view-<?php echo $user['id']; ?>">View Employees</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="emp_add-<?php echo $user['id']; ?>" name="permissions[emp_add]" checked>
                                        <label class="custom-control-label" for="emp_add-<?php echo $user['id']; ?>">Add Employees</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="emp_edit-<?php echo $user['id']; ?>" name="permissions[emp_edit]" checked>
                                        <label class="custom-control-label" for="emp_edit-<?php echo $user['id']; ?>">Edit Employees</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="emp_delete-<?php echo $user['id']; ?>" name="permissions[emp_delete]" <?php echo ($user['role'] == 'Super Administrator' || $user['role'] == 'HR Manager') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="emp_delete-<?php echo $user['id']; ?>">Delete Employees</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Payroll Management -->
                        <div class="permission-section mb-4">
                            <h6>Payroll Management</h6>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="pay_view-<?php echo $user['id']; ?>" name="permissions[pay_view]" checked>
                                        <label class="custom-control-label" for="pay_view-<?php echo $user['id']; ?>">View Payroll</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="pay_process-<?php echo $user['id']; ?>" name="permissions[pay_process]" <?php echo ($user['role'] == 'Super Administrator' || $user['role'] == 'Payroll Admin') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="pay_process-<?php echo $user['id']; ?>">Process Payroll</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="pay_approve-<?php echo $user['id']; ?>" name="permissions[pay_approve]" <?php echo ($user['role'] == 'Super Administrator' || $user['role'] == 'Payroll Admin') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="pay_approve-<?php echo $user['id']; ?>">Approve Payroll</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="pay_reports-<?php echo $user['id']; ?>" name="permissions[pay_reports]" checked>
                                        <label class="custom-control-label" for="pay_reports-<?php echo $user['id']; ?>">Payroll Reports</label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mt-2">
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="pay_bank-<?php echo $user['id']; ?>" name="permissions[pay_bank]" <?php echo ($user['role'] == 'Super Administrator' || $user['role'] == 'Payroll Admin') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="pay_bank-<?php echo $user['id']; ?>">Bank File Generation</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="pay_13th-<?php echo $user['id']; ?>" name="permissions[pay_13th]" <?php echo ($user['role'] == 'Super Administrator' || $user['role'] == 'Payroll Admin') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="pay_13th-<?php echo $user['id']; ?>">13th Month Process</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="pay_adjust-<?php echo $user['id']; ?>" name="permissions[pay_adjust]" <?php echo ($user['role'] == 'Super Administrator' || $user['role'] == 'Payroll Admin') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="pay_adjust-<?php echo $user['id']; ?>">Salary Adjustments</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="pay_deductions-<?php echo $user['id']; ?>" name="permissions[pay_deductions]" <?php echo ($user['role'] == 'Super Administrator' || $user['role'] == 'Payroll Admin' || $user['role'] == 'HR Manager') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="pay_deductions-<?php echo $user['id']; ?>">Manage Deductions</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Attendance Management -->
                        <div class="permission-section mb-4">
                            <h6>Attendance Management</h6>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="att_view-<?php echo $user['id']; ?>" name="permissions[att_view]" checked>
                                        <label class="custom-control-label" for="att_view-<?php echo $user['id']; ?>">View Attendance</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="att_upload-<?php echo $user['id']; ?>" name="permissions[att_upload]" <?php echo ($user['role'] == 'Super Administrator' || $user['role'] == 'HR Manager' || $user['role'] == 'Site Admin') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="att_upload-<?php echo $user['id']; ?>">Upload Biometrics</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="att_correct-<?php echo $user['id']; ?>" name="permissions[att_correct]" <?php echo ($user['role'] == 'Super Administrator' || $user['role'] == 'HR Manager' || $user['role'] == 'Site Admin') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="att_correct-<?php echo $user['id']; ?>">Correct Attendance</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="att_reports-<?php echo $user['id']; ?>" name="permissions[att_reports]" checked>
                                        <label class="custom-control-label" for="att_reports-<?php echo $user['id']; ?>">Attendance Reports</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Leave Management -->
                        <div class="permission-section mb-4">
                            <h6>Leave Management</h6>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="leave_view-<?php echo $user['id']; ?>" name="permissions[leave_view]" checked>
                                        <label class="custom-control-label" for="leave_view-<?php echo $user['id']; ?>">View Leave</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="leave_apply-<?php echo $user['id']; ?>" name="permissions[leave_apply]" checked>
                                        <label class="custom-control-label" for="leave_apply-<?php echo $user['id']; ?>">Apply Leave</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="leave_approve-<?php echo $user['id']; ?>" name="permissions[leave_approve]" <?php echo ($user['role'] == 'Super Administrator' || $user['role'] == 'HR Manager' || $user['role'] == 'Site Admin') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="leave_approve-<?php echo $user['id']; ?>">Approve Leave</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="leave_admin-<?php echo $user['id']; ?>" name="permissions[leave_admin]" <?php echo ($user['role'] == 'Super Administrator' || $user['role'] == 'HR Manager') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="leave_admin-<?php echo $user['id']; ?>">Leave Administration</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Performance Management -->
                        <div class="permission-section mb-4">
                            <h6>Performance Management</h6>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="perf_view-<?php echo $user['id']; ?>" name="permissions[perf_view]" checked>
                                        <label class="custom-control-label" for="perf_view-<?php echo $user['id']; ?>">View Performance</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="perf_create-<?php echo $user['id']; ?>" name="permissions[perf_create]" <?php echo ($user['role'] == 'Super Administrator' || $user['role'] == 'HR Manager' || $user['role'] == 'Department Head') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="perf_create-<?php echo $user['id']; ?>">Create Appraisals</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="perf_approve-<?php echo $user['id']; ?>" name="permissions[perf_approve]" <?php echo ($user['role'] == 'Super Administrator' || $user['role'] == 'HR Manager') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="perf_approve-<?php echo $user['id']; ?>">Approve Appraisals</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="perf_reports-<?php echo $user['id']; ?>" name="permissions[perf_reports]" <?php echo ($user['role'] == 'Super Administrator' || $user['role'] == 'HR Manager' || $user['role'] == 'Department Head') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="perf_reports-<?php echo $user['id']; ?>">Performance Reports</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Document Management -->
                        <div class="permission-section mb-4">
                            <h6>Document Management</h6>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="doc_view-<?php echo $user['id']; ?>" name="permissions[doc_view]" checked>
                                        <label class="custom-control-label" for="doc_view-<?php echo $user['id']; ?>">View Documents</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="doc_upload-<?php echo $user['id']; ?>" name="permissions[doc_upload]" <?php echo ($user['role'] == 'Super Administrator' || $user['role'] == 'HR Manager' || $user['role'] == 'HR Assistant') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="doc_upload-<?php echo $user['id']; ?>">Upload Documents</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="doc_delete-<?php echo $user['id']; ?>" name="permissions[doc_delete]" <?php echo ($user['role'] == 'Super Administrator' || $user['role'] == 'HR Manager') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="doc_delete-<?php echo $user['id']; ?>">Delete Documents</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="doc_manage-<?php echo $user['id']; ?>" name="permissions[doc_manage]" <?php echo ($user['role'] == 'Super Administrator' || $user['role'] == 'HR Manager') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="doc_manage-<?php echo $user['id']; ?>">Manage Categories</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- System Settings -->
                        <div class="permission-section">
                            <h6>System Settings</h6>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="sys_view-<?php echo $user['id']; ?>" name="permissions[sys_view]" <?php echo ($user['role'] == 'Super Administrator' || $user['role'] == 'HR Manager') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="sys_view-<?php echo $user['id']; ?>">View Settings</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="sys_users-<?php echo $user['id']; ?>" name="permissions[sys_users]" <?php echo ($user['role'] == 'Super Administrator' || $user['role'] == 'HR Manager') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="sys_users-<?php echo $user['id']; ?>">Manage Users</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="sys_sites-<?php echo $user['id']; ?>" name="permissions[sys_sites]" <?php echo ($user['role'] == 'Super Administrator') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="sys_sites-<?php echo $user['id']; ?>">Manage Sites</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="sys_company-<?php echo $user['id']; ?>" name="permissions[sys_company]" <?php echo ($user['role'] == 'Super Administrator') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="sys_company-<?php echo $user['id']; ?>">Company Settings</label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mt-2">
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="sys_logs-<?php echo $user['id']; ?>" name="permissions[sys_logs]" <?php echo ($user['role'] == 'Super Administrator') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="sys_logs-<?php echo $user['id']; ?>">View System Logs</label>
                                    </div>
                                        <input type="checkbox" class="custom-control-input" id="sys_backup-<?php echo $user['id']; ?>" name="permissions[sys_backup]" <?php echo ($user['role'] == 'Super Administrator') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="sys_backup-<?php echo $user['id']; ?>">Backup & Restore</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="sys_config-<?php echo $user['id']; ?>" name="permissions[sys_config]" <?php echo ($user['role'] == 'Super Administrator') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="sys_config-<?php echo $user['id']; ?>">System Configuration</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" <?php echo ($user['username'] == 'admin') ? 'disabled' : ''; ?>>Save Permissions</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteUserModal" tabindex="-1" role="dialog" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteUserModalLabel">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this user? This action cannot be undone.</p>
                <p><strong>Warning:</strong> If this user is associated with an employee record, the employee data will remain but the user's system access will be revoked.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Delete User</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize modal functionality
        const modalTriggers = document.querySelectorAll('[data-toggle="modal"]');
        modalTriggers.forEach(trigger => {
            trigger.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('data-target').substring(1);
                const modal = document.getElementById(targetId);
                
                if(modal) {
                    // Simple show/hide for demonstration
                    modal.classList.add('show');
                    modal.style.display = 'block';
                    document.body.classList.add('modal-open');
                    
                    // Create backdrop
                    const backdrop = document.createElement('div');
                    backdrop.className = 'modal-backdrop fade show';
                    document.body.appendChild(backdrop);
                    
                    // Close button functionality
                    const closeButtons = modal.querySelectorAll('[data-dismiss="modal"]');
                    closeButtons.forEach(button => {
                        button.addEventListener('click', function() {
                            modal.classList.remove('show');
                            modal.style.display = 'none';
                            document.body.classList.remove('modal-open');
                            document.body.removeChild(backdrop);
                        });
                    });
                    
                    // Close on backdrop click
                    backdrop.addEventListener('click', function() {
                        modal.classList.remove('show');
                        modal.style.display = 'none';
                        document.body.classList.remove('modal-open');
                        document.body.removeChild(backdrop);
                    });
                }
            });
        });
        
        // Delete user functionality
        let userIdToDelete = null;
        
        // Set user ID when delete button is clicked
        document.querySelectorAll('.btn-delete-user').forEach(btn => {
            btn.addEventListener('click', function() {
                userIdToDelete = this.getAttribute('data-id');
                
                // Show delete confirmation modal
                const deleteModal = document.getElementById('deleteUserModal');
                deleteModal.classList.add('show');
                deleteModal.style.display = 'block';
                document.body.classList.add('modal-open');
                
                // Create backdrop
                const backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade show';
                document.body.appendChild(backdrop);
                
                // Close button functionality
                const closeButtons = deleteModal.querySelectorAll('[data-dismiss="modal"]');
                closeButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        deleteModal.classList.remove('show');
                        deleteModal.style.display = 'none';
                        document.body.classList.remove('modal-open');
                        document.body.removeChild(backdrop);
                    });
                });
                
                // Close on backdrop click
                backdrop.addEventListener('click', function() {
                    deleteModal.classList.remove('show');
                    deleteModal.style.display = 'none';
                    document.body.classList.remove('modal-open');
                    document.body.removeChild(backdrop);
                });
            });
        });
        
        // Confirm delete action
        document.getElementById('confirmDelete').addEventListener('click', function() {
            if(userIdToDelete) {
                // In a real application, this would send an AJAX request to delete the user
                alert('User ID ' + userIdToDelete + ' would be deleted in a real application');
                
                // Close the modal
                const deleteModal = document.getElementById('deleteUserModal');
                deleteModal.classList.remove('show');
                deleteModal.style.display = 'none';
                document.body.classList.remove('modal-open');
                document.body.querySelector('.modal-backdrop').remove();
                
                // Reset userIdToDelete
                userIdToDelete = null;
            }
        });
        
        // Form validation for adding users
        document.getElementById('addUserForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            if(password !== confirmPassword) {
                alert('Passwords do not match.');
                return;
            }
            
            // In a real application, this would submit the form data via AJAX
            alert('User would be created in a real application');
            
            // Close the modal
            const modal = document.getElementById('addUserModal');
            modal.classList.remove('show');
            modal.style.display = 'none';
            document.body.classList.remove('modal-open');
            document.body.querySelector('.modal-backdrop').remove();
        });
        
        // Form validation for editing users
        document.querySelectorAll('[id^="editUserForm-"]').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // In a real application, this would submit the form data via AJAX
                alert('User would be updated in a real application');
                
                // Get the user ID from the form ID
                const userId = this.id.split('-')[1];
                
                // Close the modal
                const modal = document.getElementById(`editUserModal-${userId}`);
                modal.classList.remove('show');
                modal.style.display = 'none';
                document.body.classList.remove('modal-open');
                document.body.querySelector('.modal-backdrop').remove();
            });
        });
        
        // Form validation for user permissions
        document.querySelectorAll('[id^="permissionsForm-"]').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // In a real application, this would submit the form data via AJAX
                alert('Permissions would be updated in a real application');
                
                // Get the user ID from the form ID
                const userId = this.id.split('-')[1];
                
                // Close the modal
                const modal = document.getElementById(`permissionsModal-${userId}`);
                modal.classList.remove('show');
                modal.style.display = 'none';
                document.body.classList.remove('modal-open');
                document.body.querySelector('.modal-backdrop').remove();
            });
        });
    });
</script>

<?php
// Include footer
require_once($_SERVER['DOCUMENT_ROOT'] . '/hris_project/admin/includes/footer.php');
?>