<?php
/**
 * HR Document Vault
 * 
 * Specialized document management interface for HR-specific documents
 * with additional security and categorization for sensitive HR materials
 * 
 * @package HRIS
 * @subpackage Documents
 */

// Set page title and current menu item
$pageTitle = "HR Document Vault";
$currentPage = "documents";

// Include required files
require_once "includes/config.php";
require_once "includes/auth.php";
require_once "includes/functions.php";

// Only HR personnel can access this page
if (!hasPermission('view_hr_documents')) {
    header("Location: " . BASE_URL . "access-denied.php");
    exit();
}

// Load CSS and JS files for this page
$pageCss = ['tables', 'documents', 'modals'];
$pageJs = ['documents', 'tables', 'modal'];

// Get category and search parameters from query string
$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';
$employeeFilter = isset($_GET['employee_id']) ? $_GET['employee_id'] : '';

// Process form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create_folder':
                // In a real app, this would create a new folder in the database
                $successMessage = "HR folder created successfully.";
                break;
            case 'delete_document':
                // In a real app, this would delete the document from the database
                $successMessage = "HR document deleted successfully.";
                break;
            case 'move_document':
                // In a real app, this would move the document to a different folder
                $successMessage = "HR document moved successfully.";
                break;
            case 'share_document':
                // In a real app, this would update document sharing permissions
                $successMessage = "HR document sharing permissions updated.";
                break;
        }
    }
}

// Include header
include "includes/header.php";

// Sample data - in a real app, this would come from your database
$hrDocumentCategories = [
    'employee_files' => 'Employee 201 Files',
    'contracts' => 'Employment Contracts',
    'evaluations' => 'Performance Evaluations',
    'certifications' => 'Training & Certifications',
    'disciplinary' => 'Disciplinary Actions',
    'benefits' => 'Benefits Administration',
    'salary' => 'Salary Documents',
    'recruitment' => 'Recruitment & Hiring',
    'separation' => 'Resignation & Termination',
    'legal' => 'Legal & Compliance'
];

// Sample employee list for HR documents
$employees = [
    'emp001' => 'Juan Cruz (Sales Representative)',
    'emp002' => 'Maria Santos (Marketing Coordinator)',
    'emp003' => 'Carlos Reyes (Finance Analyst)',
    'emp004' => 'Ana Lim (Operations Supervisor)',
    'emp005' => 'Miguel Tan (IT Support)',
    'emp006' => 'Sofia Lopez (HR Assistant)',
    'emp007' => 'Ramon Garcia (Sales Manager)',
    'emp008' => 'Elena Rodriguez (Finance Director)',
    'emp009' => 'David Chen (IT Manager)',
    'emp010' => 'Isabella Reyes (Admin Assistant)'
];

// Sample document confidentiality levels
$confidentialityLevels = [
    'public' => 'General HR',
    'restricted' => 'Restricted',
    'confidential' => 'Confidential',
    'highly_confidential' => 'Highly Confidential'
];

// Sample HR documents
$hrDocuments = [
    [
        'id' => 101,
        'name' => 'Employee 201 Files',
        'category' => 'employee_files',
        'type' => 'folder',
        'confidentiality' => 'restricted',
        'created_by' => 'HR Director',
        'created_date' => '2023-05-15',
        'modified_date' => '2025-09-28',
        'is_folder' => true,
        'items' => 10
    ],
    [
        'id' => 102,
        'name' => 'Employment Contract Templates',
        'category' => 'contracts',
        'type' => 'folder',
        'confidentiality' => 'restricted',
        'created_by' => 'HR Director',
        'created_date' => '2023-06-20',
        'modified_date' => '2025-07-15',
        'is_folder' => true,
        'items' => 5
    ],
    [
        'id' => 103,
        'name' => 'Performance Evaluation Templates',
        'category' => 'evaluations',
        'type' => 'folder',
        'confidentiality' => 'restricted',
        'created_by' => 'HR Manager',
        'created_date' => '2023-08-10',
        'modified_date' => '2025-06-22',
        'is_folder' => true,
        'items' => 8
    ],
    [
        'id' => 104,
        'name' => 'Compensation Guidelines 2025',
        'category' => 'salary',
        'type' => 'pdf',
        'size' => '3.2 MB',
        'confidentiality' => 'highly_confidential',
        'created_by' => 'Finance Director',
        'created_date' => '2025-01-15',
        'modified_date' => '2025-01-15',
        'is_folder' => false
    ],
    [
        'id' => 105,
        'name' => 'Employee Benefits Package 2025',
        'category' => 'benefits',
        'type' => 'pdf',
        'size' => '2.8 MB',
        'confidentiality' => 'restricted',
        'created_by' => 'HR Manager',
        'created_date' => '2025-01-10',
        'modified_date' => '2025-01-10',
        'is_folder' => false
    ],
    [
        'id' => 106,
        'name' => 'Recruitment Process Manual',
        'category' => 'recruitment',
        'type' => 'docx',
        'size' => '1.5 MB',
        'confidentiality' => 'restricted',
        'created_by' => 'HR Manager',
        'created_date' => '2024-03-18',
        'modified_date' => '2025-05-10',
        'is_folder' => false
    ],
    [
        'id' => 107,
        'name' => 'Exit Interview Templates',
        'category' => 'separation',
        'type' => 'docx',
        'size' => '850 KB',
        'confidentiality' => 'restricted',
        'created_by' => 'HR Assistant',
        'created_date' => '2024-09-05',
        'modified_date' => '2025-02-20',
        'is_folder' => false
    ],
    [
        'id' => 108,
        'name' => 'Disciplinary Process Guidelines',
        'category' => 'disciplinary',
        'type' => 'pdf',
        'size' => '1.2 MB',
        'confidentiality' => 'confidential',
        'created_by' => 'Legal Consultant',
        'created_date' => '2023-11-12',
        'modified_date' => '2024-08-30',
        'is_folder' => false
    ],
    [
        'id' => 109,
        'name' => 'Labor Compliance Documentation',
        'category' => 'legal',
        'type' => 'folder',
        'confidentiality' => 'highly_confidential',
        'created_by' => 'Legal Consultant',
        'created_date' => '2023-12-15',
        'modified_date' => '2025-09-10',
        'is_folder' => true,
        'items' => 15
    ],
    [
        'id' => 110,
        'name' => 'Training Certification Records',
        'category' => 'certifications',
        'type' => 'folder',
        'confidentiality' => 'restricted',
        'created_by' => 'HR Manager',
        'created_date' => '2024-02-08',
        'modified_date' => '2025-08-15',
        'is_folder' => true,
        'items' => 12
    ]
];

// Filter documents based on category
$filteredDocuments = $hrDocuments;
if ($category !== 'all') {
    $filteredDocuments = array_filter($hrDocuments, function($document) use ($category) {
        return $document['category'] === $category;
    });
}

// Filter by search term if provided
if ($searchTerm !== '') {
    $filteredDocuments = array_filter($filteredDocuments, function($document) use ($searchTerm) {
        return stripos($document['name'], $searchTerm) !== false;
    });
}

// Get folder content if folder ID is provided
$folderContent = [];
$currentFolder = null;
$employeeProfile = null;

if (isset($_GET['folder_id'])) {
    $folderId = $_GET['folder_id'];
    // In a real app, you would fetch the folder content from the database
    // For demo purposes, let's use sample data
    if ($folderId == 101) { // Employee 201 Files folder
        $folderContent = [
            [
                'id' => 1011,
                'name' => 'Juan Cruz',
                'category' => 'employee_files',
                'type' => 'folder',
                'employee_id' => 'emp001',
                'confidentiality' => 'confidential',
                'created_by' => 'HR Director',
                'created_date' => '2023-05-15',
                'modified_date' => '2025-09-28',
                'is_folder' => true,
                'items' => 6
            ],
            [
                'id' => 1012,
                'name' => 'Maria Santos',
                'category' => 'employee_files',
                'type' => 'folder',
                'employee_id' => 'emp002',
                'confidentiality' => 'confidential',
                'created_by' => 'HR Director',
                'created_date' => '2023-05-15',
                'modified_date' => '2025-08-10',
                'is_folder' => true,
                'items' => 5
            ],
            [
                'id' => 1013,
                'name' => 'Carlos Reyes',
                'category' => 'employee_files',
                'type' => 'folder',
                'employee_id' => 'emp003',
                'confidentiality' => 'confidential',
                'created_by' => 'HR Director',
                'created_date' => '2023-05-16',
                'modified_date' => '2025-07-22',
                'is_folder' => true,
                'items' => 7
            ],
            [
                'id' => 1014,
                'name'=> 'Ana Lim',
                'category' => 'employee_files',
                'type' => 'folder',
                'employee_id' => 'emp004',
                'confidentiality' => 'confidential',
                'created_by' => 'HR Director',
                'created_date' => '2023-05-16',
                'modified_date' => '2025-06-15',
                'is_folder' => true,
                'items' => 6
            ],
            [
                'id' => 1015,
                'name' => 'Miguel Tan',
                'category' => 'employee_files',
                'type' => 'folder',
                'employee_id' => 'emp005',
                'confidentiality' => 'confidential',
                'created_by' => 'HR Manager',
                'created_date' => '2023-06-10',
                'modified_date' => '2025-09-05',
                'is_folder' => true,
                'items' => 4
            ]
        ];
        
        // Find the current folder in the documents array
        foreach ($hrDocuments as $doc) {
            if ($doc['id'] == $folderId) {
                $currentFolder = $doc;
                break;
            }
        }
    } elseif ($folderId == 1011) { // Juan Cruz employee folder
        $folderContent = [
            [
                'id' => 10111,
                'name' => 'Employment Contract',
                'category' => 'employee_files',
                'type' => 'pdf',
                'size' => '420 KB',
                'employee_id' => 'emp001',
                'confidentiality' => 'confidential',
                'created_by' => 'HR Director',
                'created_date' => '2023-04-12',
                'modified_date' => '2023-04-12',
                'is_folder' => false
            ],
            [
                'id' => 10112,
                'name' => 'Personal Information Form',
                'category' => 'employee_files',
                'type' => 'pdf',
                'size' => '1.2 MB',
                'employee_id' => 'emp001',
                'confidentiality' => 'confidential',
                'created_by' => 'HR Assistant',
                'created_date' => '2023-04-15',
                'modified_date' => '2024-03-10',
                'is_folder' => false
            ],
            [
                'id' => 10113,
                'name' => 'Performance Evaluations',
                'category' => 'employee_files',
                'type' => 'folder',
                'employee_id' => 'emp001',
                'confidentiality' => 'confidential',
                'created_by' => 'HR Manager',
                'created_date' => '2023-04-20',
                'modified_date' => '2025-09-28',
                'is_folder' => true,
                'items' => 3
            ],
            [
                'id' => 10114,
                'name' => 'Government IDs',
                'category' => 'employee_files',
                'type' => 'pdf',
                'size' => '3.5 MB',
                'employee_id' => 'emp001',
                'confidentiality' => 'highly_confidential',
                'created_by' => 'HR Assistant',
                'created_date' => '2023-04-15',
                'modified_date' => '2023-04-15',
                'is_folder' => false
            ],
            [
                'id' => 10115,
                'name' => 'Training Certificates',
                'category' => 'employee_files',
                'type' => 'folder',
                'employee_id' => 'emp001',
                'confidentiality' => 'restricted',
                'created_by' => 'HR Assistant',
                'created_date' => '2023-05-10',
                'modified_date' => '2025-08-15',
                'is_folder' => true,
                'items' => 4
            ],
            [
                'id' => 10116,
                'name' => 'Salary History',
                'category' => 'employee_files',
                'type' => 'xlsx',
                'size' => '180 KB',
                'employee_id' => 'emp001',
                'confidentiality' => 'highly_confidential',
                'created_by' => 'HR Director',
                'created_date' => '2023-05-12',
                'modified_date' => '2025-09-20',
                'is_folder' => false
            ]
        ];
        
        // Employee profile information
        $employeeProfile = [
            'id' => 'emp001',
            'name' => 'Juan Cruz',
            'position' => 'Sales Representative',
            'department' => 'Sales',
            'location' => 'AMC NE',
            'hire_date' => '2023-04-15',
            'employee_id' => '200001',
            'status' => 'Active',
            'manager' => 'Ramon Garcia'
        ];
        
        // Find the current folder
        $currentFolder = [
            'id' => $folderId,
            'name' => 'Juan Cruz',
            'category' => 'employee_files',
            'parent_id' => 101
        ];
    } elseif ($folderId == 102) { // Employment Contract Templates folder
        $folderContent = [
            [
                'id' => 1021,
                'name' => 'Regular Employee Contract',
                'category' => 'contracts',
                'type' => 'docx',
                'size' => '320 KB',
                'confidentiality' => 'restricted',
                'created_by' => 'Legal Consultant',
                'created_date' => '2023-06-20',
                'modified_date' => '2025-05-15',
                'is_folder' => false
            ],
            [
                'id' => 1022,
                'name' => 'Probationary Contract',
                'category' => 'contracts',
                'type' => 'docx',
                'size' => '310 KB',
                'confidentiality' => 'restricted',
                'created_by' => 'Legal Consultant',
                'created_date' => '2023-06-20',
                'modified_date' => '2025-05-15',
                'is_folder' => false
            ],
            [
                'id' => 1023,
                'name' => 'Fixed-term Contract',
                'category' => 'contracts',
                'type' => 'docx',
                'size' => '315 KB',
                'confidentiality' => 'restricted',
                'created_by' => 'Legal Consultant',
                'created_date' => '2023-06-20',
                'modified_date' => '2025-05-15',
                'is_folder' => false
            ],
            [
                'id' => 1024,
                'name' => 'Managerial Contract',
                'category' => 'contracts',
                'type' => 'docx',
                'size' => '350 KB',
                'confidentiality' => 'restricted',
                'created_by' => 'Legal Consultant',
                'created_date' => '2023-06-20',
                'modified_date' => '2025-05-15',
                'is_folder' => false
            ],
            [
                'id' => 1025,
                'name' => 'Contract Addendum Templates',
                'category' => 'contracts',
                'type' => 'docx',
                'size' => '280 KB',
                'confidentiality' => 'restricted',
                'created_by' => 'Legal Consultant',
                'created_date' => '2023-06-20',
                'modified_date' => '2025-05-15',
                'is_folder' => false
            ]
        ];
        
        // Find the current folder in the documents array
        foreach ($hrDocuments as $doc) {
            if ($doc['id'] == $folderId) {
                $currentFolder = $doc;
                break;
            }
        }
    }
}

// Function to get file icon based on type
function getFileIcon($fileType) {
    switch ($fileType) {
        case 'pdf':
            return 'fa-file-pdf text-danger';
        case 'docx':
            return 'fa-file-word text-primary';
        case 'xlsx':
            return 'fa-file-excel text-success';
        case 'pptx':
            return 'fa-file-powerpoint text-warning';
        case 'folder':
            return 'fa-folder text-warning';
        default:
            return 'fa-file text-secondary';
    }
}

// Function to get badge color based on confidentiality level
function getConfidentialityBadge($level) {
    switch ($level) {
        case 'public':
            return 'bg-info';
        case 'restricted':
            return 'bg-primary';
        case 'confidential':
            return 'bg-warning';
        case 'highly_confidential':
            return 'bg-danger';
        default:
            return 'bg-secondary';
    }
}
?>

<div class="page-content">
    <!-- Page header -->
    <div class="page-header">
        <h1><i class="fa fa-shield-alt"></i> HR Document Vault</h1>
        <div class="header-actions">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadDocumentModal">
                <i class="fa fa-upload"></i> Upload HR Document
            </button>
            <div class="btn-group ms-2">
                <button type="button" class="btn btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fa fa-folder-plus"></i> New
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#newFolderModal">New HR Folder</a></li>
                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#newDocumentModal">New HR Document</a></li>
                </ul>
            </div>
        </div>
    </div>

    <?php if (isset($successMessage)): ?>
        <div class="alert alert-success">
            <?php echo $successMessage; ?>
        </div>
    <?php endif; ?>
    
    <div class="row">
        <!-- Left sidebar - categories -->
        <div class="col-md-3">
            <div class="document-sidebar">
                <div class="sidebar-header">
                    <h4>HR Document Categories</h4>
                </div>
                <ul class="document-categories">
                    <li class="<?php echo $category === 'all' ? 'active' : ''; ?>">
                        <a href="<?php echo BASE_URL; ?>pages/documents/hr-vault.php">
                            <i class="fa fa-folder-open"></i> All HR Documents
                        </a>
                    </li>
                    <?php foreach ($hrDocumentCategories as $key => $name): ?>
                        <li class="<?php echo $category === $key ? 'active' : ''; ?>">
                            <a href="<?php echo BASE_URL; ?>pages/documents/hr-vault.php?category=<?php echo $key; ?>">
                                <i class="fa fa-folder"></i> <?php echo $name; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                
                <div class="sidebar-header mt-4">
                    <h4>Confidentiality Levels</h4>
                </div>
                <ul class="confidentiality-levels">
                    <?php foreach ($confidentialityLevels as $key => $name): ?>
                        <li>
                            <span class="badge <?php echo getConfidentialityBadge($key); ?> me-2"></span>
                            <?php echo $name; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
                
                <?php if (hasPermission('manage_hr_documents')): ?>
                <div class="sidebar-actions mt-4">
                    <a href="<?php echo BASE_URL; ?>pages/documents/index.php" class="btn btn-outline-secondary btn-sm w-100 mb-2">
                        <i class="fa fa-folder-open"></i> Main Document Vault
                    </a>
                    <a href="<?php echo BASE_URL; ?>pages/documents/hr-vault.php?action=audit" class="btn btn-outline-info btn-sm w-100">
                        <i class="fa fa-history"></i> Document Audit Log
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Main content - document list -->
        <div class="col-md-9">
            <!-- Breadcrumb navigation -->
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>pages/documents/hr-vault.php">HR Document Vault</a></li>
                    <?php if (isset($_GET['category']) && $_GET['category'] !== 'all'): ?>
                        <li class="breadcrumb-item">
                            <a href="<?php echo BASE_URL; ?>pages/documents/hr-vault.php?category=<?php echo $category; ?>">
                                <?php echo $hrDocumentCategories[$category]; ?>
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <?php if (isset($_GET['folder_id']) && $currentFolder): ?>
                        <?php if (isset($currentFolder['parent_id']) && $currentFolder['parent_id'] == 101): ?>
                            <li class="breadcrumb-item">
                                <a href="<?php echo BASE_URL; ?>pages/documents/hr-vault.php?folder_id=101">
                                    Employee 201 Files
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="breadcrumb-item active" aria-current="page">
                            <?php echo $currentFolder['name']; ?>
                        </li>
                    <?php endif; ?>
                </ol>
            </nav>
            
            <!-- Search and filter bar -->
            <div class="filter-bar mb-3">
                <div class="row">
                    <div class="col-md-6">
                        <?php if (isset($_GET['folder_id']) && $currentFolder): ?>
                            <h4>
                                <i class="fa fa-folder-open text-warning"></i> <?php echo $currentFolder['name']; ?>
                                <?php if (isset($currentFolder['confidentiality'])): ?>
                                    <span class="badge <?php echo getConfidentialityBadge($currentFolder['confidentiality']); ?>">
                                        <?php echo $confidentialityLevels[$currentFolder['confidentiality']]; ?>
                                    </span>
                                <?php endif; ?>
                            </h4>
                        <?php else: ?>
                            <h4>
                                <?php if ($category !== 'all'): ?>
                                    <i class="fa fa-folder-open text-warning"></i> <?php echo $hrDocumentCategories[$category]; ?>
                                <?php else: ?>
                                    <i class="fa fa-folder-open"></i> All HR Documents
                                <?php endif; ?>
                            </h4>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <form method="get" action="<?php echo BASE_URL; ?>pages/documents/hr-vault.php" class="search-form">
                            <?php if ($category !== 'all'): ?>
                                <input type="hidden" name="category" value="<?php echo $category; ?>">
                            <?php endif; ?>
                            <?php if (isset($_GET['folder_id'])): ?>
                                <input type="hidden" name="folder_id" value="<?php echo $_GET['folder_id']; ?>">
                            <?php endif; ?>
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Search HR documents..." value="<?php echo htmlspecialchars($searchTerm); ?>">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fa fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <?php if ($employeeProfile): ?>
            <!-- Employee Profile Info (for 201 files) -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Employee Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-sm">
                                <tr>
                                    <th width="35%">Employee Name:</th>
                                    <td><?php echo $employeeProfile['name']; ?></td>
                                </tr>
                                <tr>
                                    <th>Employee ID:</th>
                                    <td><?php echo $employeeProfile['employee_id']; ?></td>
                                </tr>
                                <tr>
                                    <th>Position:</th>
                                    <td><?php echo $employeeProfile['position']; ?></td>
                                </tr>
                                <tr>
                                    <th>Department:</th>
                                    <td><?php echo $employeeProfile['department']; ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm">
                                <tr>
                                    <th width="35%">Location:</th>
                                    <td><?php echo $employeeProfile['location']; ?></td>
                                </tr>
                                <tr>
                                    <th>Hire Date:</th>
                                    <td><?php echo date('M d, Y', strtotime($employeeProfile['hire_date'])); ?></td>
                                </tr>
                                <tr>
                                    <th>Status:</th>
                                    <td><span class="badge bg-success"><?php echo $employeeProfile['status']; ?></span></td>
                                </tr>
                                <tr>
                                    <th>Manager:</th>
                                    <td><?php echo $employeeProfile['manager']; ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="mt-2 text-end">
                        <a href="<?php echo BASE_URL; ?>pages/employees/view.php?id=<?php echo $employeeProfile['employee_id']; ?>" class="btn btn-sm btn-outline-primary">
                            <i class="fa fa-user"></i> View Full Profile
                        </a>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['folder_id']) && $currentFolder): ?>
                <!-- Folder view -->
                <div class="document-list">
                    <?php if (empty($folderContent)): ?>
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i> This folder is empty.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Type</th>
                                        <th>Size</th>
                                        <th>Confidentiality</th>
                                        <th>Modified</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($folderContent as $doc): ?>
                                        <tr>
                                            <td>
                                                <?php if ($doc['is_folder']): ?>
                                                    <a href="<?php echo BASE_URL; ?>pages/documents/hr-vault.php?folder_id=<?php echo $doc['id']; ?>">
                                                        <i class="fas <?php echo getFileIcon($doc['type']); ?> me-2"></i>
                                                        <?php echo htmlspecialchars($doc['name']); ?>
                                                    </a>
                                                <?php else: ?>
                                                    <a href="#" class="view-document" data-id="<?php echo $doc['id']; ?>">
                                                        <i class="fas <?php echo getFileIcon($doc['type']); ?> me-2"></i>
                                                        <?php echo htmlspecialchars($doc['name']); ?>
                                                    </a>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo strtoupper($doc['type']); ?></td>
                                            <td><?php echo isset($doc['size']) ? $doc['size'] : ($doc['is_folder'] ? $doc['items'] . ' items' : ''); ?></td>
                                            <td>
                                                <span class="badge <?php echo getConfidentialityBadge($doc['confidentiality']); ?>">
                                                    <?php echo $confidentialityLevels[$doc['confidentiality']]; ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($doc['modified_date'])); ?></td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="fa fa-ellipsis-v"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                                        <?php if (!$doc['is_folder']): ?>
                                                            <li><a class="dropdown-item view-document" href="#" data-id="<?php echo $doc['id']; ?>"><i class="fa fa-eye me-2"></i> View</a></li>
                                                            <li><a class="dropdown-item" href="#" onclick="downloadHRDocument(<?php echo $doc['id']; ?>)"><i class="fa fa-download me-2"></i> Download</a></li>
                                                        <?php endif; ?>
                                                        <?php if (hasPermission('manage_hr_documents')): ?>
                                                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#moveDocumentModal" onclick="setMoveHRDocument(<?php echo $doc['id']; ?>, '<?php echo $doc['name']; ?>')"><i class="fa fa-folder-open me-2"></i> Move</a></li>
                                                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#renameDocumentModal" onclick="setRenameHRDocument(<?php echo $doc['id']; ?>, '<?php echo $doc['name']; ?>')"><i class="fa fa-edit me-2"></i> Rename</a></li>
                                                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#changeConfidentialityModal" onclick="setConfidentialityDocument(<?php echo $doc['id']; ?>, '<?php echo $doc['name']; ?>', '<?php echo $doc['confidentiality']; ?>')"><i class="fa fa-lock me-2"></i> Change Confidentiality</a></li>
                                                            <li><hr class="dropdown-divider"></li>
                                                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#auditLogModal" onclick="viewAuditLog(<?php echo $doc['id']; ?>)"><i class="fa fa-history me-2"></i> View Audit Log</a></li>
                                                            <li><a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#deleteHRDocumentModal" onclick="setDeleteHRDocument(<?php echo $doc['id']; ?>, '<?php echo $doc['name']; ?>')"><i class="fa fa-trash-alt me-2"></i> Delete</a></li>
                                                        <?php else: ?>
                                                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#auditLogModal" onclick="viewAuditLog(<?php echo $doc['id']; ?>)"><i class="fa fa-history me-2"></i> View Audit Log</a></li>
                                                        <?php endif; ?>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <!-- Main document list -->
                <div class="document-list">
                    <?php if (empty($filteredDocuments)): ?>
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i> No HR documents found matching your criteria.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Category</th>
                                        <th>Type</th>
                                        <th>Confidentiality</th>
                                        <th>Modified</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($filteredDocuments as $doc): ?>
                                        <tr>
                                            <td>
                                                <?php if ($doc['is_folder']): ?>
                                                    <a href="<?php echo BASE_URL; ?>pages/documents/hr-vault.php?folder_id=<?php echo $doc['id']; ?>">
                                                        <i class="fas <?php echo getFileIcon($doc['type']); ?> me-2"></i>
                                                        <?php echo htmlspecialchars($doc['name']); ?>
                                                    </a>
                                                <?php else: ?>
                                                    <a href="#" class="view-document" data-id="<?php echo $doc['id']; ?>">
                                                        <i class="fas <?php echo getFileIcon($doc['type']); ?> me-2"></i>
                                                        <?php echo htmlspecialchars($doc['name']); ?>
                                                    </a>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo $hrDocumentCategories[$doc['category']]; ?></td>
                                            <td><?php echo strtoupper($doc['type']); ?></td>
                                            <td>
                                                <span class="badge <?php echo getConfidentialityBadge($doc['confidentiality']); ?>">
                                                    <?php echo $confidentialityLevels[$doc['confidentiality']]; ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($doc['modified_date'])); ?></td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="fa fa-ellipsis-v"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                                        <?php if (!$doc['is_folder']): ?>
                                                            <li><a class="dropdown-item view-document" href="#" data-id="<?php echo $doc['id']; ?>"><i class="fa fa-eye me-2"></i> View</a></li>
                                                            <li><a class="dropdown-item" href="#" onclick="downloadHRDocument(<?php echo $doc['id']; ?>)"><i class="fa fa-download me-2"></i> Download</a></li>
                                                        <?php endif; ?>
                                                        <?php if (hasPermission('manage_hr_documents')): ?>
                                                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#moveDocumentModal" onclick="setMoveHRDocument(<?php echo $doc['id']; ?>, '<?php echo $doc['name']; ?>')"><i class="fa fa-folder-open me-2"></i> Move</a></li>
                                                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#renameDocumentModal" onclick="setRenameHRDocument(<?php echo $doc['id']; ?>, '<?php echo $doc['name']; ?>')"><i class="fa fa-edit me-2"></i> Rename</a></li>
                                                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#changeConfidentialityModal" onclick="setConfidentialityDocument(<?php echo $doc['id']; ?>, '<?php echo $doc['name']; ?>', '<?php echo $doc['confidentiality']; ?>')"><i class="fa fa-lock me-2"></i> Change Confidentiality</a></li>
                                                            <li><hr class="dropdown-divider"></li>
                                                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#auditLogModal" onclick="viewAuditLog(<?php echo $doc['id']; ?>)"><i class="fa fa-history me-2"></i> View Audit Log</a></li>
                                                            <li><a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#deleteHRDocumentModal" onclick="setDeleteHRDocument(<?php echo $doc['id']; ?>, '<?php echo $doc['name']; ?>')"><i class="fa fa-trash-alt me-2"></i> Delete</a></li>
                                                        <?php else: ?>
                                                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#auditLogModal" onclick="viewAuditLog(<?php echo $doc['id']; ?>)"><i class="fa fa-history me-2"></i> View Audit Log</a></li>
                                                        <?php endif; ?>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Upload HR Document Modal -->
<div class="modal fade" id="uploadDocumentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload HR Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo BASE_URL; ?>pages/documents/upload.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="document_type" value="hr">
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="document_file">Select File</label>
                                <div class="upload-area">
                                    <input type="file" id="document_file" name="document_file" class="form-control" required>
                                    <div class="upload-info">
                                        <i class="fa fa-cloud-upload-alt fa-3x mb-2"></i>
                                        <p>Drag and drop files here or click to browse</p>
                                        <p class="text-muted small">Maximum file size: 20MB</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="document_name">Document Name</label>
                                <input type="text" id="document_name" name="document_name" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="document_category">Category</label>
                                <select id="document_category" name="document_category" class="form-select" required>
                                    <option value="">-- Select Category --</option>
                                    <?php foreach ($hrDocumentCategories as $key => $name): ?>
                                        <option value="<?php echo $key; ?>" <?php echo isset($_GET['category']) && $_GET['category'] === $key ? 'selected' : ''; ?>>
                                            <?php echo $name; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="document_confidentiality">Confidentiality Level</label>
                                <select id="document_confidentiality" name="document_confidentiality" class="form-select" required>
                                    <?php foreach ($confidentialityLevels as $key => $name): ?>
                                        <option value="<?php echo $key; ?>"><?php echo $name; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="document_employee">Related Employee (Optional)</label>
                                <select id="document_employee" name="document_employee" class="form-select">
                                    <option value="">-- None --</option>
                                    <?php foreach ($employees as $key => $name): ?>
                                        <option value="<?php echo $key; ?>" <?php echo isset($employeeProfile) && $employeeProfile['id'] === $key ? 'selected' : ''; ?>>
                                            <?php echo $name; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="document_description">Description (Optional)</label>
                        <textarea id="document_description" name="document_description" class="form-control" rows="3"></textarea>
                    </div>
                    
                    <?php if (isset($_GET['folder_id'])): ?>
                        <input type="hidden" name="folder_id" value="<?php echo $_GET['folder_id']; ?>">
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- New HR Folder Modal -->
<div class="modal fade" id="newFolderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New HR Folder</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo BASE_URL; ?>pages/documents/hr-vault.php" method="post">
                <input type="hidden" name="action" value="create_folder">
                <?php if (isset($_GET['folder_id'])): ?>
                    <input type="hidden" name="parent_folder" value="<?php echo $_GET['folder_id']; ?>">
                <?php endif; ?>
                
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label for="folder_name">Folder Name</label>
                        <input type="text" id="folder_name" name="folder_name" class="form-control" required>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="folder_category">Category</label>
                        <select id="folder_category" name="folder_category" class="form-select" required>
                            <option value="">-- Select Category --</option>
                            <?php foreach ($hrDocumentCategories as $key => $name): ?>
                                <option value="<?php echo $key; ?>" <?php echo isset($_GET['category']) && $_GET['category'] === $key ? 'selected' : ''; ?>>
                                    <?php echo $name; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="folder_confidentiality">Confidentiality Level</label>
                        <select id="folder_confidentiality" name="folder_confidentiality" class="form-select" required>
                            <?php foreach ($confidentialityLevels as $key => $name): ?>
                                <option value="<?php echo $key; ?>"><?php echo $name; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <?php if ($category === 'employee_files' || isset($employeeProfile)): ?>
                        <div class="form-group">
                            <label for="folder_employee">Related Employee</label>
                            <select id="folder_employee" name="folder_employee" class="form-select">
                                <option value="">-- None --</option>
                                <?php foreach ($employees as $key => $name): ?>
                                    <option value="<?php echo $key; ?>" <?php echo isset($employeeProfile) && $employeeProfile['id'] === $key ? 'selected' : ''; ?>>
                                        <?php echo $name; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Folder</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete HR Document Modal -->
<div class="modal fade" id="deleteHRDocumentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete HR Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo BASE_URL; ?>pages/documents/hr-vault.php" method="post">
                <input type="hidden" name="action" value="delete_document">
                <input type="hidden" name="document_id" id="delete_hr_document_id">
                
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <i class="fa fa-exclamation-triangle"></i> Warning: This action cannot be undone!
                    </div>
                    <p>Are you sure you want to delete <strong id="delete_hr_document_name"></strong>?</p>
                    <p>This action will be logged in the audit trail.</p>
                    
                    <div class="form-group">
                        <label for="delete_reason">Reason for Deletion</label>
                        <textarea id="delete_reason" name="delete_reason" class="form-control" rows="2" required></textarea>
                    </div>
                    
                    <div class="form-group mt-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="confirm_hr_delete" name="confirm_delete" required>
                            <label class="form-check-label" for="confirm_hr_delete">
                                I understand this action is permanent and cannot be reversed.
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete Permanently</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Change Confidentiality Modal -->
<div class="modal fade" id="changeConfidentialityModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Change Document Confidentiality</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo BASE_URL; ?>pages/documents/hr-vault.php" method="post">
                <input type="hidden" name="action" value="change_confidentiality">
                <input type="hidden" name="document_id" id="confidentiality_document_id">
                
                <div class="modal-body">
                    <p>Change confidentiality level for <strong id="confidentiality_document_name"></strong>:</p>
                    
                    <div class="form-group mb-3">
                        <label for="new_confidentiality">New Confidentiality Level</label>
                        <select id="new_confidentiality" name="new_confidentiality" class="form-select" required>
                            <?php foreach ($confidentialityLevels as $key => $name): ?>
                                <option value="<?php echo $key; ?>"><?php echo $name; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="confidentiality_reason">Reason for Change</label>
                        <textarea id="confidentiality_reason" name="confidentiality_reason" class="form-control" rows="2" required></textarea>
                        <small class="form-text text-muted">This will be recorded in the document audit log.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Change Confidentiality</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Document Audit Log Modal -->
<div class="modal fade" id="auditLogModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Document Audit Log</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="document-info mb-3">
                    <strong>Document:</strong> <span id="audit_document_name">-</span>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th>Date & Time</th>
                                <th>User</th>
                                <th>Action</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody id="audit-log-entries">
                            <!-- Sample audit log entries -->
                            <tr>
                                <td>Oct 1, 2025 10:15 AM</td>
                                <td>HR Director</td>
                                <td>Created</td>
                                <td>Document created and uploaded to HR Vault</td>
                            </tr>
                            <tr>
                                <td>Oct 1, 2025 11:30 AM</td>
                                <td>HR Manager</td>
                                <td>Viewed</td>
                                <td>Document viewed</td>
                            </tr>
                            <tr>
                                <td>Oct 1, 2025 2:45 PM</td>
                                <td>HR Director</td>
                                <td>Modified</td>
                                <td>Changed confidentiality from 'Restricted' to 'Confidential'</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-outline-primary" onclick="printAuditLog()">
                    <i class="fa fa-print"></i> Print Audit Log
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle drag and drop file uploads
    const uploadArea = document.querySelector('.upload-area');
    const fileInput = document.getElementById('document_file');
    
    if (uploadArea && fileInput) {
        // Prevent default drag behaviors
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        // Highlight drop area when item is dragged over it
        ['dragenter', 'dragover'].forEach(eventName => {
            uploadArea.addEventListener(eventName, highlight, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, unhighlight, false);
        });
        
        function highlight(e) {
            uploadArea.classList.add('highlight');
        }
        
        function unhighlight(e) {
            uploadArea.classList.remove('highlight');
        }
        
        // Handle dropped files
        uploadArea.addEventListener('drop', handleDrop, false);
        
        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            
            fileInput.files = files;
            
            // Update file name if only one file is selected
            if (files.length === 1) {
                const fileName = files[0].name;
                document.getElementById('document_name').value = fileName.split('.')[0];
            }
        }
        
        // Update document name when file is selected
        fileInput.addEventListener('change', function() {
            if (this.files.length === 1) {
                const fileName = this.files[0].name;
                document.getElementById('document_name').value = fileName.split('.')[0];
            }
        });
    }
    
    // Set document ID and name for modals
    window.setMoveHRDocument = function(id, name) {
        document.getElementById('move_document_id').value = id;
        document.getElementById('move_document_name').textContent = name;
    };
    
    window.setRenameHRDocument = function(id, name) {
        document.getElementById('rename_document_id').value = id;
        document.getElementById('new_document_name').value = name;
    };
    
    window.setDeleteHRDocument = function(id, name) {
        document.getElementById('delete_hr_document_id').value = id;
        document.getElementById('delete_hr_document_name').textContent = name;
    };
    
    window.setConfidentialityDocument = function(id, name, confidentiality) {
        document.getElementById('confidentiality_document_id').value = id;
        document.getElementById('confidentiality_document_name').textContent = name;
        document.getElementById('new_confidentiality').value = confidentiality;
    };
    
    // Handle document downloads
    window.downloadHRDocument = function(id) {
        // In a real app, this would trigger a download of the actual file
        alert('Downloading HR document #' + id);
    };
    
    // Handle audit log view
    window.viewAuditLog = function(id) {
        // In a real app, this would fetch the audit log for the document
        document.getElementById('audit_document_name').textContent = 'Document #' + id;
        // Sample audit log entries would be populated here
    };
    
    // Handle audit log printing
    window.printAuditLog = function() {
        // In a real app, this would print the audit log
        window.print();
    };
    
    // Handle document viewing
    const viewDocumentLinks = document.querySelectorAll('.view-document');
    viewDocumentLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const documentId = this.getAttribute('data-id');
            // In a real app, this would open the document for viewing
            window.location.href = '<?php echo BASE_URL; ?>pages/documents/view.php?id=' + documentId + '&type=hr';
        });
    });
});
</script>

<?php include "includes/footer.php"; ?>