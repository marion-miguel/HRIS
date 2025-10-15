<?php
/**
 * Document Vault
 * 
 * Main document management interface that allows administrators
 * to access, manage, and organize all company documents
 * 
 * @package HRIS
 * @subpackage Documents
 */

// Set page title and current menu item
$pageTitle = "Document Vault";
$currentPage = "documents";

// Include required files
require_once "includes/config.php";
require_once "includes/auth.php";
require_once "includes/functions.php";

// Only admin and HR personnel can access this page
if (!hasPermission('view_documents')) {
    header("Location: " . BASE_URL . "access-denied.php");
    exit();
}

// Load CSS and JS files for this page
$pageCss = ['tables', 'documents', 'modals'];
$pageJs = ['documents', 'tables', 'modal'];

// Get category and search parameters from query string
$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';
$departmentFilter = isset($_GET['department']) ? $_GET['department'] : '';

// Process form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create_folder':
                // In a real app, this would create a new folder in the database
                $successMessage = "Folder created successfully.";
                break;
            case 'delete_document':
                // In a real app, this would delete the document from the database
                $successMessage = "Document deleted successfully.";
                break;
            case 'move_document':
                // In a real app, this would move the document to a different folder
                $successMessage = "Document moved successfully.";
                break;
            case 'share_document':
                // In a real app, this would update document sharing permissions
                $successMessage = "Document sharing permissions updated.";
                break;
        }
    }
}

// Include header
include "includes/header.php";

// Sample data - in a real app, this would come from your database
$documentCategories = [
    'hr_policies' => 'HR Policies',
    'employee_handbook' => 'Employee Handbook',
    'forms' => 'Forms & Templates',
    'contracts' => 'Contracts & Agreements',
    'memos' => 'Memos & Announcements',
    'training' => 'Training Materials',
    'certifications' => 'Certifications',
    'procedures' => 'Standard Procedures',
    'reports' => 'Reports'
];

$departments = [
    'hr' => 'Human Resources',
    'finance' => 'Finance',
    'operations' => 'Operations',
    'sales' => 'Sales & Marketing',
    'it' => 'Information Technology',
    'admin' => 'Administration',
    'management' => 'Management'
];

// Sample documents
$documents = [
    [
        'id' => 1,
        'name' => 'Employee Handbook 2025',
        'category' => 'employee_handbook',
        'type' => 'pdf',
        'size' => '2.4 MB',
        'department' => 'hr',
        'created_by' => 'HR Manager',
        'created_date' => '2025-01-15',
        'modified_date' => '2025-02-10',
        'access_level' => 'all',
        'is_folder' => false
    ],
    [
        'id' => 2,
        'name' => 'Leave Policy',
        'category' => 'hr_policies',
        'type' => 'docx',
        'size' => '350 KB',
        'department' => 'hr',
        'created_by' => 'HR Director',
        'created_date' => '2023-08-22',
        'modified_date' => '2025-01-05',
        'access_level' => 'hr',
        'is_folder' => false
    ],
    [
        'id' => 3,
        'name' => 'Attendance Policy',
        'category' => 'hr_policies',
        'type' => 'pdf',
        'size' => '420 KB',
        'department' => 'hr',
        'created_by' => 'HR Manager',
        'created_date' => '2023-11-10',
        'modified_date' => '2024-06-15',
        'access_level' => 'all',
        'is_folder' => false
    ],
    [
        'id' => 4,
        'name' => 'Expense Claim Form',
        'category' => 'forms',
        'type' => 'xlsx',
        'size' => '125 KB',
        'department' => 'finance',
        'created_by' => 'Finance Manager',
        'created_date' => '2024-02-28',
        'modified_date' => '2024-03-15',
        'access_level' => 'all',
        'is_folder' => false
    ],
    [
        'id' => 5,
        'name' => 'Performance Appraisal Templates',
        'category' => 'forms',
        'type' => 'folder',
        'department' => 'hr',
        'created_by' => 'HR Director',
        'created_date' => '2024-08-10',
        'modified_date' => '2025-09-22',
        'access_level' => 'hr',
        'is_folder' => true,
        'items' => 5
    ],
    [
        'id' => 6,
        'name' => 'Employment Contract Template',
        'category' => 'contracts',
        'type' => 'docx',
        'size' => '480 KB',
        'department' => 'hr',
        'created_by' => 'Legal Consultant',
        'created_date' => '2023-05-20',
        'modified_date' => '2024-11-12',
        'access_level' => 'hr',
        'is_folder' => false
    ],
    [
        'id' => 7,
        'name' => 'Annual General Meeting Minutes',
        'category' => 'reports',
        'type' => 'pdf',
        'size' => '1.8 MB',
        'department' => 'management',
        'created_by' => 'Executive Assistant',
        'created_date' => '2025-03-15',
        'modified_date' => '2025-03-15',
        'access_level' => 'management',
        'is_folder' => false
    ],
    [
        'id' => 8,
        'name' => 'IT Security Guidelines',
        'category' => 'procedures',
        'type' => 'pdf',
        'size' => '3.2 MB',
        'department' => 'it',
        'created_by' => 'IT Manager',
        'created_date' => '2024-09-05',
        'modified_date' => '2025-01-18',
        'access_level' => 'all',
        'is_folder' => false
    ],
    [
        'id' => 9,
        'name' => 'Office Renovation Announcement',
        'category' => 'memos',
        'type' => 'pdf',
        'size' => '280 KB',
        'department' => 'admin',
        'created_by' => 'Admin Manager',
        'created_date' => '2025-08-25',
        'modified_date' => '2025-08-25',
        'access_level' => 'all',
        'is_folder' => false
    ],
    [
        'id' => 10,
        'name' => 'New Employee Orientation',
        'category' => 'training',
        'type' => 'folder',
        'department' => 'hr',
        'created_by' => 'Training Coordinator',
        'created_date' => '2024-07-12',
        'modified_date' => '2025-05-30',
        'access_level' => 'hr',
        'is_folder' => true,
        'items' => 8
    ],
    [
        'id' => 11,
        'name' => 'Sales Targets 2025',
        'category' => 'reports',
        'type' => 'xlsx',
        'size' => '1.5 MB',
        'department' => 'sales',
        'created_by' => 'Sales Director',
        'created_date' => '2025-01-05',
        'modified_date' => '2025-06-20',
        'access_level' => 'sales',
        'is_folder' => false
    ],
    [
        'id' => 12,
        'name' => 'ISO Certification Documents',
        'category' => 'certifications',
        'type' => 'folder',
        'department' => 'operations',
        'created_by' => 'Quality Manager',
        'created_date' => '2023-12-10',
        'modified_date' => '2025-04-25',
        'access_level' => 'management',
        'is_folder' => true,
        'items' => 12
    ],
    [
        'id' => 13,
        'name' => 'Health and Safety Procedures',
        'category' => 'procedures',
        'type' => 'pdf',
        'size' => '4.1 MB',
        'department' => 'operations',
        'created_by' => 'Safety Officer',
        'created_date' => '2024-03-18',
        'modified_date' => '2025-02-05',
        'access_level' => 'all',
        'is_folder' => false
    ]
];

// Filter documents based on category
$filteredDocuments = $documents;
if ($category !== 'all') {
    $filteredDocuments = array_filter($documents, function($document) use ($category) {
        return $document['category'] === $category;
    });
}

// Filter by department if selected
if ($departmentFilter !== '') {
    $filteredDocuments = array_filter($filteredDocuments, function($document) use ($departmentFilter) {
        return $document['department'] === $departmentFilter;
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
if (isset($_GET['folder_id'])) {
    $folderId = $_GET['folder_id'];
    // In a real app, you would fetch the folder content from the database
    // For demo purposes, let's use sample data
    if ($folderId == 5) {
        $folderContent = [
            [
                'id' => 51,
                'name' => 'Sales Team Appraisal Template',
                'category' => 'forms',
                'type' => 'docx',
                'size' => '320 KB',
                'department' => 'hr',
                'created_by' => 'HR Director',
                'created_date' => '2024-08-10',
                'modified_date' => '2025-08-22',
                'access_level' => 'hr',
                'is_folder' => false
            ],
            [
                'id' => 52,
                'name' => 'Management Appraisal Template',
                'category' => 'forms',
                'type' => 'docx',
                'size' => '350 KB',
                'department' => 'hr',
                'created_by' => 'HR Director',
                'created_date' => '2024-08-10',
                'modified_date' => '2025-07-15',
                'access_level' => 'hr',
                'is_folder' => false
            ],
            [
                'id' => 53,
                'name' => 'IT Staff Appraisal Template',
                'category' => 'forms',
                'type' => 'docx',
                'size' => '310 KB',
                'department' => 'hr',
                'created_by' => 'HR Manager',
                'created_date' => '2024-08-12',
                'modified_date' => '2025-06-30',
                'access_level' => 'hr',
                'is_folder' => false
            ],
            [
                'id' => 54,
                'name' => 'Admin Staff Appraisal Template',
                'category' => 'forms',
                'type' => 'docx',
                'size' => '290 KB',
                'department' => 'hr',
                'created_by' => 'HR Manager',
                'created_date' => '2024-08-15',
                'modified_date' => '2025-06-30',
                'access_level' => 'hr',
                'is_folder' => false
            ],
            [
                'id' => 55,
                'name' => 'Performance Rating Guidelines',
                'category' => 'forms',
                'type' => 'pdf',
                'size' => '420 KB',
                'department' => 'hr',
                'created_by' => 'HR Director',
                'created_date' => '2024-08-10',
                'modified_date' => '2024-09-05',
                'access_level' => 'hr',
                'is_folder' => false
            ]
        ];
        
        // Find the current folder in the documents array
        foreach ($documents as $doc) {
            if ($doc['id'] == $folderId) {
                $currentFolder = $doc;
                break;
            }
        }
    } elseif ($folderId == 10) {
        $folderContent = [
            [
                'id' => 101,
                'name' => 'Company Introduction Slides',
                'category' => 'training',
                'type' => 'pptx',
                'size' => '5.8 MB',
                'department' => 'hr',
                'created_by' => 'Training Coordinator',
                'created_date' => '2024-07-12',
                'modified_date' => '2025-05-30',
                'access_level' => 'hr',
                'is_folder' => false
            ],
            [
                'id' => 102,
                'name' => 'HR Policies Overview',
                'category' => 'training',
                'type' => 'pdf',
                'size' => '2.1 MB',
                'department' => 'hr',
                'created_by' => 'HR Manager',
                'created_date' => '2024-07-15',
                'modified_date' => '2025-03-10',
                'access_level' => 'hr',
                'is_folder' => false
            ],
            [
                'id' => 103,
                'name' => 'IT Systems Training',
                'category' => 'training',
                'type' => 'pdf',
                'size' => '3.2 MB',
                'department' => 'it',
                'created_by' => 'IT Manager',
                'created_date' => '2024-08-05',
                'modified_date' => '2025-02-18',
                'access_level' => 'hr',
                'is_folder' => false
            ],
            [
                'id' => 104,
                'name' => 'Onboarding Checklist',
                'category' => 'training',
                'type' => 'docx',
                'size' => '180 KB',
                'department' => 'hr',
                'created_by' => 'HR Manager',
                'created_date' => '2024-07-20',
                'modified_date' => '2025-04-15',
                'access_level' => 'hr',
                'is_folder' => false
            ],
            [
                'id' => 105,
                'name' => 'Benefits Overview Video',
                'category' => 'training',
                'type' => 'mp4',
                'size' => '45.5 MB',
                'department' => 'hr',
                'created_by' => 'HR Director',
                'created_date' => '2024-09-10',
                'modified_date' => '2024-09-10',
                'access_level' => 'hr',
                'is_folder' => false
            ],
            [
                'id' => 106,
                'name' => 'Code of Conduct',
                'category' => 'training',
                'type' => 'pdf',
                'size' => '1.8 MB',
                'department' => 'management',
                'created_by' => 'CEO Office',
                'created_date' => '2023-11-25',
                'modified_date' => '2023-11-25',
                'access_level' => 'hr',
                'is_folder' => false
            ],
            [
                'id' => 107,
                'name' => 'Employee Forms Guide',
                'category' => 'training',
                'type' => 'pdf',
                'size' => '890 KB',
                'department' => 'hr',
                'created_by' => 'HR Manager',
                'created_date' => '2024-07-28',
                'modified_date' => '2025-01-15',
                'access_level' => 'hr',
                'is_folder' => false
            ],
            [
                'id' => 108,
                'name' => 'First Day Schedule Template',
                'category' => 'training',
                'type' => 'docx',
                'size' => '120 KB',
                'department' => 'hr',
                'created_by' => 'Training Coordinator',
                'created_date' => '2024-08-02',
                'modified_date' => '2025-05-12',
                'access_level' => 'hr',
                'is_folder' => false
            ]
        ];
        
        // Find the current folder in the documents array
        foreach ($documents as $doc) {
            if ($doc['id'] == $folderId) {
                $currentFolder = $doc;
                break;
            }
        }
    } elseif ($folderId == 12) {
        $folderContent = [
            [
                'id' => 121,
                'name' => 'ISO 9001:2025 Certificate',
                'category' => 'certifications',
                'type' => 'pdf',
                'size' => '1.2 MB',
                'department' => 'operations',
                'created_by' => 'Quality Manager',
                'created_date' => '2025-01-15',
                'modified_date' => '2025-01-15',
                'access_level' => 'management',
                'is_folder' => false
            ],
            [
                'id' => 122,
                'name' => 'ISO 27001 Documentation',
                'category' => 'certifications',
                'type' => 'folder',
                'department' => 'operations',
                'created_by' => 'Quality Manager',
                'created_date' => '2024-06-10',
                'modified_date' => '2025-04-25',
                'access_level' => 'management',
                'is_folder' => true,
                'items' => 5
            ]
        ];
        
        // Find the current folder in the documents array
        foreach ($documents as $doc) {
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
        case 'mp4':
            return 'fa-file-video text-info';
        case 'folder':
            return 'fa-folder text-warning';
        default:
            return 'fa-file text-secondary';
    }
}
?>

<div class="page-content">
    <!-- Page header -->
    <div class="page-header">
        <h1><i class="fa fa-folder-open"></i> Document Vault</h1>
        <div class="header-actions">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadDocumentModal">
                <i class="fa fa-upload"></i> Upload Document
            </button>
            <div class="btn-group ms-2">
                <button type="button" class="btn btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fa fa-folder-plus"></i> New
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#newFolderModal">New Folder</a></li>
                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#newDocumentModal">New Document</a></li>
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
                    <h4>Document Categories</h4>
                </div>
                <ul class="document-categories">
                    <li class="<?php echo $category === 'all' ? 'active' : ''; ?>">
                        <a href="<?php echo BASE_URL; ?>pages/documents/index.php">
                            <i class="fa fa-folder-open"></i> All Documents
                        </a>
                    </li>
                    <?php foreach ($documentCategories as $key => $name): ?>
                        <li class="<?php echo $category === $key ? 'active' : ''; ?>">
                            <a href="<?php echo BASE_URL; ?>pages/documents/index.php?category=<?php echo $key; ?>">
                                <i class="fa fa-folder"></i> <?php echo $name; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                
                <div class="sidebar-header mt-4">
                    <h4>Departments</h4>
                </div>
                <ul class="document-departments">
                    <?php foreach ($departments as $key => $name): ?>
                        <li class="<?php echo $departmentFilter === $key ? 'active' : ''; ?>">
                            <a href="<?php echo BASE_URL; ?>pages/documents/index.php<?php echo $category !== 'all' ? '?category=' . $category . '&' : '?'; ?>department=<?php echo $key; ?>">
                                <i class="fa fa-building"></i> <?php echo $name; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        
        <!-- Main content - document list -->
        <div class="col-md-9">
            <!-- Breadcrumb navigation -->
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>pages/documents/index.php">Document Vault</a></li>
                    <?php if (isset($_GET['category']) && $_GET['category'] !== 'all'): ?>
                        <li class="breadcrumb-item">
                            <a href="<?php echo BASE_URL; ?>pages/documents/index.php?category=<?php echo $category; ?>">
                                <?php echo $documentCategories[$category]; ?>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if (isset($_GET['folder_id']) && $currentFolder): ?>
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
                            <h4><i class="fa fa-folder-open text-warning"></i> <?php echo $currentFolder['name']; ?></h4>
                        <?php else: ?>
                            <h4>
                                <?php if ($category !== 'all'): ?>
                                    <i class="fa fa-folder-open text-warning"></i> <?php echo $documentCategories[$category]; ?>
                                <?php else: ?>
                                    <i class="fa fa-folder-open"></i> All Documents
                                <?php endif; ?>
                                <?php if ($departmentFilter !== ''): ?>
                                    <span class="badge bg-secondary"><?php echo $departments[$departmentFilter]; ?></span>
                                <?php endif; ?>
                            </h4>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <form method="get" action="<?php echo BASE_URL; ?>pages/documents/index.php" class="search-form">
                            <?php if ($category !== 'all'): ?>
                                <input type="hidden" name="category" value="<?php echo $category; ?>">
                            <?php endif; ?>
                            <?php if ($departmentFilter !== ''): ?>
                                <input type="hidden" name="department" value="<?php echo $departmentFilter; ?>">
                            <?php endif; ?>
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Search documents..." value="<?php echo htmlspecialchars($searchTerm); ?>">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fa fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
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
                                        <th>Modified</th>
                                        <th>Department</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($folderContent as $doc): ?>
                                        <tr>
                                            <td>
                                                <?php if ($doc['is_folder']): ?>
                                                    <a href="<?php echo BASE_URL; ?>pages/documents/index.php?folder_id=<?php echo $doc['id']; ?>">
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
                                            <td><?php echo date('M d, Y', strtotime($doc['modified_date'])); ?></td>
                                            <td><?php echo $departments[$doc['department']]; ?></td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="fa fa-ellipsis-v"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                                        <?php if (!$doc['is_folder']): ?>
                                                            <li><a class="dropdown-item view-document" href="#" data-id="<?php echo $doc['id']; ?>"><i class="fa fa-eye me-2"></i> View</a></li>
                                                            <li><a class="dropdown-item" href="#" onclick="downloadDocument(<?php echo $doc['id']; ?>)"><i class="fa fa-download me-2"></i> Download</a></li>
                                                        <?php endif; ?>
                                                        <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#shareDocumentModal" onclick="setShareDocument(<?php echo $doc['id']; ?>, '<?php echo $doc['name']; ?>')"><i class="fa fa-share-alt me-2"></i> Share</a></li>
                                                        <?php if (hasPermission('edit_documents')): ?>
                                                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#moveDocumentModal" onclick="setMoveDocument(<?php echo $doc['id']; ?>, '<?php echo $doc['name']; ?>')"><i class="fa fa-folder-open me-2"></i> Move</a></li>
                                                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#renameDocumentModal" onclick="setRenameDocument(<?php echo $doc['id']; ?>, '<?php echo $doc['name']; ?>')"><i class="fa fa-edit me-2"></i> Rename</a></li>
                                                            <li><hr class="dropdown-divider"></li>
                                                            <li><a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#deleteDocumentModal" onclick="setDeleteDocument(<?php echo $doc['id']; ?>, '<?php echo $doc['name']; ?>')"><i class="fa fa-trash-alt me-2"></i> Delete</a></li>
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
                            <i class="fa fa-info-circle"></i> No documents found matching your criteria.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Category</th>
                                        <th>Type</th>
                                        <th>Size</th>
                                        <th>Modified</th>
                                        <th>Department</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($filteredDocuments as $doc): ?>
                                        <tr>
                                            <td>
                                                <?php if ($doc['is_folder']): ?>
                                                    <a href="<?php echo BASE_URL; ?>pages/documents/index.php?folder_id=<?php echo $doc['id']; ?>">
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
                                            <td><?php echo $documentCategories[$doc['category']]; ?></td>
                                            <td><?php echo strtoupper($doc['type']); ?></td>
                                            <td><?php echo isset($doc['size']) ? $doc['size'] : ($doc['is_folder'] ? $doc['items'] . ' items' : ''); ?></td>
                                            <td><?php echo date('M d, Y', strtotime($doc['modified_date'])); ?></td>
                                            <td><?php echo $departments[$doc['department']]; ?></td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="fa fa-ellipsis-v"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                                        <?php if (!$doc['is_folder']): ?>
                                                            <li><a class="dropdown-item view-document" href="#" data-id="<?php echo $doc['id']; ?>"><i class="fa fa-eye me-2"></i> View</a></li>
                                                            <li><a class="dropdown-item" href="#" onclick="downloadDocument(<?php echo $doc['id']; ?>)"><i class="fa fa-download me-2"></i> Download</a></li>
                                                        <?php endif; ?>
                                                        <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#shareDocumentModal" onclick="setShareDocument(<?php echo $doc['id']; ?>, '<?php echo $doc['name']; ?>')"><i class="fa fa-share-alt me-2"></i> Share</a></li>
                                                        <?php if (hasPermission('edit_documents')): ?>
                                                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#moveDocumentModal" onclick="setMoveDocument(<?php echo $doc['id']; ?>, '<?php echo $doc['name']; ?>')"><i class="fa fa-folder-open me-2"></i> Move</a></li>
                                                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#renameDocumentModal" onclick="setRenameDocument(<?php echo $doc['id']; ?>, '<?php echo $doc['name']; ?>')"><i class="fa fa-edit me-2"></i> Rename</a></li>
                                                            <li><hr class="dropdown-divider"></li>
                                                            <li><a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#deleteDocumentModal" onclick="setDeleteDocument(<?php echo $doc['id']; ?>, '<?php echo $doc['name']; ?>')"><i class="fa fa-trash-alt me-2"></i> Delete</a></li>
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

<!-- Upload Document Modal -->
<div class="modal fade" id="uploadDocumentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo BASE_URL; ?>pages/documents/upload.php" method="post" enctype="multipart/form-data">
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
                                    <?php foreach ($documentCategories as $key => $name): ?>
                                        <option value="<?php echo $key; ?>"><?php echo $name; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="document_department">Department</label>
                                <select id="document_department" name="document_department" class="form-select" required>
                                    <option value="">-- Select Department --</option>
                                    <?php foreach ($departments as $key => $name): ?>
                                        <option value="<?php echo $key; ?>"><?php echo $name; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="document_access">Access Level</label>
                                <select id="document_access" name="document_access" class="form-select" required>
                                    <option value="all">All Employees</option>
                                    <option value="hr">HR Only</option>
                                    <option value="management">Management Only</option>
                                    <option value="department">Department Only</option>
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

<!-- New Folder Modal -->
<div class="modal fade" id="newFolderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New Folder</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo BASE_URL; ?>pages/documents/index.php" method="post">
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
                            <?php foreach ($documentCategories as $key => $name): ?>
                                <option value="<?php echo $key; ?>" <?php echo isset($_GET['category']) && $_GET['category'] === $key ? 'selected' : ''; ?>><?php echo $name; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="folder_department">Department</label>
                        <select id="folder_department" name="folder_department" class="form-select" required>
                            <option value="">-- Select Department --</option>
                            <?php foreach ($departments as $key => $name): ?>
                                <option value="<?php echo $key; ?>"><?php echo $name; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="folder_access">Access Level</label>
                        <select id="folder_access" name="folder_access" class="form-select" required>
                            <option value="all">All Employees</option>
                            <option value="hr">HR Only</option>
                            <option value="management">Management Only</option>
                            <option value="department">Department Only</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Folder</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Move Document Modal -->
<div class="modal fade" id="moveDocumentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Move Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo BASE_URL; ?>pages/documents/index.php" method="post">
                <input type="hidden" name="action" value="move_document">
                <input type="hidden" name="document_id" id="move_document_id">
                
                <div class="modal-body">
                    <p>Move <strong id="move_document_name"></strong> to:</p>
                    
                    <div class="form-group mb-3">
                        <label for="move_category">Category</label>
                        <select id="move_category" name="move_category" class="form-select" required>
                            <?php foreach ($documentCategories as $key => $name): ?>
                                <option value="<?php echo $key; ?>"><?php echo $name; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="move_folder">Folder (Optional)</label>
                        <select id="move_folder" name="move_folder" class="form-select">
                            <option value="">-- Root Folder --</option>
                            <option value="5">Performance Appraisal Templates</option>
                            <option value="10">New Employee Orientation</option>
                            <option value="12">ISO Certification Documents</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Move</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Share Document Modal -->
<div class="modal fade" id="shareDocumentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Share Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo BASE_URL; ?>pages/documents/index.php" method="post">
                <input type="hidden" name="action" value="share_document">
                <input type="hidden" name="document_id" id="share_document_id">
                
                <div class="modal-body">
                    <p>Share <strong id="share_document_name"></strong> with:</p>
                    
                    <div class="form-group mb-3">
                        <label for="share_type">Access Level</label>
                        <select id="share_type" name="share_type" class="form-select" required onchange="toggleShareOptions()">
                            <option value="public">Public (All Employees)</option>
                            <option value="department">Department Only</option>
                            <option value="specific">Specific Employees</option>
                        </select>
                    </div>
                    
                    <div id="department_options" style="display: none;">
                        <div class="form-group mb-3">
                            <label for="share_department">Department</label>
                            <select id="share_department" name="share_department" class="form-select">
                                <?php foreach ($departments as $key => $name): ?>
                                    <option value="<?php echo $key; ?>"><?php echo $name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div id="employee_options" style="display: none;">
                        <div class="form-group mb-3">
                            <label for="share_employees">Select Employees</label>
                            <select id="share_employees" name="share_employees[]" class="form-select" multiple size="5">
                                <option value="user1">Juan Cruz (Sales Representative)</option>
                                <option value="user2">Maria Santos (Marketing Coordinator)</option>
                                <option value="user3">Carlos Reyes (Finance Analyst)</option>
                                <option value="user4">Ana Lim (Operations Supervisor)</option>
                                <option value="user5">Miguel Tan (IT Support)</option>
                                <!-- More employees would be listed here -->
                            </select>
                            <small class="form-text text-muted">Hold Ctrl/Cmd to select multiple employees</small>
                        </div>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="share_permission">Permission</label>
                        <select id="share_permission" name="share_permission" class="form-select" required>
                            <option value="view">View Only</option>
                            <option value="edit">View and Edit</option>
                        </select>
                    </div>
                    
                    <div class="form-group mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="notify_users" name="notify_users" checked>
                            <label class="form-check-label" for="notify_users">
                                Notify users about this document
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="share_message">Message (Optional)</label>
                        <textarea id="share_message" name="share_message" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Share</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Document Modal -->
<div class="modal fade" id="deleteDocumentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo BASE_URL; ?>pages/documents/index.php" method="post">
                <input type="hidden" name="action" value="delete_document">
                <input type="hidden" name="document_id" id="delete_document_id">
                
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <i class="fa fa-exclamation-triangle"></i> Warning: This action cannot be undone!
                    </div>
                    <p>Are you sure you want to delete <strong id="delete_document_name"></strong>?</p>
                    
                    <div class="form-group">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="confirm_delete" name="confirm_delete" required>
                            <label class="form-check-label" for="confirm_delete">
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

<!-- Rename Document Modal -->
<div class="modal fade" id="renameDocumentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Rename Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo BASE_URL; ?>pages/documents/index.php" method="post">
                <input type="hidden" name="action" value="rename_document">
                <input type="hidden" name="document_id" id="rename_document_id">
                
                <div class="modal-body">
                    <div class="form-group">
                        <label for="new_document_name">New Name</label>
                        <input type="text" id="new_document_name" name="new_document_name" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Rename</button>
                </div>
            </form>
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
    
    // Toggle share options based on selected type
    window.toggleShareOptions = function() {
        const shareType = document.getElementById('share_type').value;
        const departmentOptions = document.getElementById('department_options');
        const employeeOptions = document.getElementById('employee_options');
        
        if (shareType === 'department') {
            departmentOptions.style.display = 'block';
            employeeOptions.style.display = 'none';
        } else if (shareType === 'specific') {
            departmentOptions.style.display = 'none';
            employeeOptions.style.display = 'block';
        } else {
            departmentOptions.style.display = 'none';
            employeeOptions.style.display = 'none';
        }
    };
    
    // Set document ID and name for modals
    window.setMoveDocument = function(id, name) {
        document.getElementById('move_document_id').value = id;
        document.getElementById('move_document_name').textContent = name;
    };
    
    window.setShareDocument = function(id, name) {
        document.getElementById('share_document_id').value = id;
        document.getElementById('share_document_name').textContent = name;
    };
    
    window.setDeleteDocument = function(id, name) {
        document.getElementById('delete_document_id').value = id;
        document.getElementById('delete_document_name').textContent = name;
    };
    
    window.setRenameDocument = function(id, name) {
        document.getElementById('rename_document_id').value = id;
        document.getElementById('new_document_name').value = name;
    };
    
    // Handle document downloads
    window.downloadDocument = function(id) {
        // In a real app, this would trigger a download of the actual file
        alert('Downloading document #' + id);
    };
    
    // Handle document viewing
    const viewDocumentLinks = document.querySelectorAll('.view-document');
    viewDocumentLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const documentId = this.getAttribute('data-id');
            // In a real app, this would open the document for viewing
            window.location.href = '<?php echo BASE_URL; ?>pages/documents/view.php?id=' + documentId;
        });
    });
});
</script>

<?php include "includes/footer.php"; ?>