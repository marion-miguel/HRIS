<?php
// Employee Management - 201 File Management
// File: admin/pages/employees/masterfile.php

// Set page-specific variables
$pageTitle = '201 File Management';
$currentPage = 'employees';
$pageCss = ['forms', 'tables'];
$pageJs = ['forms', 'main'];

// Include shared configuration
require_once __DIR__ . '/../../../shared/config/config.php';
require_once __DIR__ . '/../../../shared/helpers/functions.php';

// Get employee ID from URL
$employeeId = $_GET['id'] ?? '';

if (empty($employeeId)) {
    header('Location: index.php');
    exit;
}

// Mock employee data
$employee = [
    'id' => '800001',
    'employee_id' => '800001',
    'first_name' => 'Juan',
    'middle_name' => 'Dela',
    'last_name' => 'Cruz',
    'position' => 'Sales Manager',
    'department' => 'Sales',
    'site' => 'CAO'
];

// Mock document categories
$documentCategories = [
    'personal' => 'Personal Documents',
    'employment' => 'Employment Documents',
    'benefits' => 'Benefits & Government IDs',
    'performance' => 'Performance Records',
    'training' => 'Training & Certifications',
    'disciplinary' => 'Disciplinary Actions',
    'medical' => 'Medical Records'
];

// Mock existing documents
$documents = [
    [
        'id' => 1,
        'category' => 'personal',
        'document_type' => 'Birth Certificate',
        'file_name' => 'juan_cruz_birth_certificate.pdf',
        'file_size' => '1.2 MB',
        'uploaded_by' => 'HR Staff',
        'uploaded_date' => '2023-01-15 10:30:00',
        'status' => 'Verified'
    ],
    [
        'id' => 2,
        'category' => 'personal',
        'document_type' => 'Valid ID',
        'file_name' => 'juan_cruz_drivers_license.pdf',
        'file_size' => '850 KB',
        'uploaded_by' => 'Employee',
        'uploaded_date' => '2023-01-15 11:15:00',
        'status' => 'Verified'
    ],
    [
        'id' => 3,
        'category' => 'employment',
        'document_type' => 'Employment Contract',
        'file_name' => 'juan_cruz_employment_contract_2023.pdf',
        'file_size' => '2.1 MB',
        'uploaded_by' => 'HR Manager',
        'uploaded_date' => '2023-01-15 14:00:00',
        'status' => 'Active'
    ],
    [
        'id' => 4,
        'category' => 'benefits',
        'document_type' => 'SSS E4 Form',
        'file_name' => 'juan_cruz_sss_e4_form.pdf',
        'file_size' => '450 KB',
        'uploaded_by' => 'HR Staff',
        'uploaded_date' => '2023-01-20 09:45:00',
        'status' => 'Submitted'
    ],
    [
        'id' => 5,
        'category' => 'performance',
        'document_type' => 'Performance Evaluation',
        'file_name' => 'juan_cruz_performance_q2_2024.pdf',
        'file_size' => '1.8 MB',
        'uploaded_by' => 'Direct Supervisor',
        'uploaded_date' => '2024-07-15 16:30:00',
        'status' => 'Completed'
    ]
];

// Handle file upload
$uploadSuccess = false;
$uploadError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['document'])) {
    $category = $_POST['category'] ?? '';
    $documentType = $_POST['document_type'] ?? '';
    $description = $_POST['description'] ?? '';
    
    // Validate inputs
    if (empty($category) || empty($documentType)) {
        $uploadError = 'Please select document category and type.';
    } elseif (!isset($_FILES['document']) || $_FILES['document']['error'] !== UPLOAD_ERR_OK) {
        $uploadError = 'Please select a file to upload.';
    } else {
        // In real implementation, handle file upload here
        $uploadSuccess = true;
    }
}

$fullName = trim($employee['first_name'] . ' ' . $employee['middle_name'] . ' ' . $employee['last_name']);

// Include header with sidebar
include '../../includes/header.php';
?>

<div class="page-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-title-section">
            <nav class="breadcrumb">
                <a href="../dashboard.php">Dashboard</a>
                <span>/</span>
                <a href="index.php">Employees</a>
                <span>/</span>
                <span>201 File Management</span>
            </nav>
            <h1 class="page-title">201 File Management</h1>
            <p class="page-subtitle">Employee document repository for: <strong><?php echo htmlspecialchars($fullName); ?></strong></p>
        </div>
        <div class="page-actions">
            <button type="button" class="btn btn-primary" onclick="showUploadModal()">
                <i class="fas fa-upload"></i>
                Upload Document
            </button>
            <a href="view.php?id=<?php echo $employeeId; ?>" class="btn btn-outline">
                <i class="fas fa-user"></i>
                Employee Details
            </a>
            <a href="index.php" class="btn btn-outline">
                <i class="fas fa-arrow-left"></i>
                Back to List
            </a>
        </div>
    </div>

    <!-- Employee Info Bar -->
    <div class="employee-info-bar">
        <div class="employee-avatar-small">
            <?php echo strtoupper(substr($employee['first_name'], 0, 1) . substr($employee['last_name'], 0, 1)); ?>
        </div>
        <div class="employee-summary">
            <h3><?php echo htmlspecialchars($fullName); ?></h3>
            <p><?php echo htmlspecialchars($employee['employee_id']); ?> • <?php echo htmlspecialchars($employee['position']); ?> • <?php echo htmlspecialchars($employee['site']); ?></p>
        </div>
        <div class="document-stats">
            <div class="stat-item">
                <span class="stat-number"><?php echo count($documents); ?></span>
                <span class="stat-label">Total Documents</span>
            </div>
            <div class="stat-item">
                <span class="stat-number"><?php echo count(array_filter($documents, fn($d) => $d['status'] === 'Verified')); ?></span>
                <span class="stat-label">Verified</span>
            </div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    <?php if ($uploadSuccess): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        Document uploaded successfully to employee's 201 file.
        <button type="button" class="alert-close" onclick="this.parentElement.style.display='none'">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <?php endif; ?>

    <?php if (!empty($uploadError)): ?>
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <?php echo htmlspecialchars($uploadError); ?>
        <button type="button" class="alert-close" onclick="this.parentElement.style.display='none'">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <?php endif; ?>

    <!-- Document Categories Tabs -->
    <div class="content-section">
        <div class="document-tabs">
            <div class="tab-navigation">
                <button class="tab-btn active" data-category="all">
                    <i class="fas fa-folder"></i>
                    All Documents
                    <span class="tab-count"><?php echo count($documents); ?></span>
                </button>
                <?php foreach ($documentCategories as $key => $name): ?>
                    <?php $categoryCount = count(array_filter($documents, fn($d) => $d['category'] === $key)); ?>
                    <button class="tab-btn" data-category="<?php echo $key; ?>">
                        <i class="fas fa-folder"></i>
                        <?php echo $name; ?>
                        <span class="tab-count"><?php echo $categoryCount; ?></span>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- Document Lists -->
            <div class="document-content">
                <!-- All Documents View -->
                <div class="document-list active" id="all-documents">
                    <div class="document-header">
                        <h4>All Documents</h4>
                        <div class="document-actions">
                            <div class="search-box">
                                <input type="text" placeholder="Search documents..." id="documentSearch">
                                <i class="fas fa-search"></i>
                            </div>
                            <select id="statusFilter" class="form-control">
                                <option value="">All Status</option>
                                <option value="Verified">Verified</option>
                                <option value="Pending">Pending</option>
                                <option value="Active">Active</option>
                                <option value="Submitted">Submitted</option>
                            </select>
                        </div>
                    </div>

                    <div class="documents-grid">
                        <?php foreach ($documents as $document): ?>
                        <div class="document-card" data-category="<?php echo $document['category']; ?>" data-status="<?php echo $document['status']; ?>">
                            <div class="document-icon">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div class="document-info">
                                <h5 class="document-title"><?php echo htmlspecialchars($document['document_type']); ?></h5>
                                <p class="document-filename"><?php echo htmlspecialchars($document['file_name']); ?></p>
                                <div class="document-meta">
                                    <span class="document-size"><?php echo $document['file_size']; ?></span>
                                    <span class="document-date"><?php echo formatDate($document['uploaded_date']); ?></span>
                                </div>
                                <div class="document-uploader">
                                    <i class="fas fa-user"></i>
                                    <?php echo htmlspecialchars($document['uploaded_by']); ?>
                                </div>
                            </div>
                            <div class="document-status">
                                <span class="status-badge status-<?php echo strtolower($document['status']); ?>">
                                    <?php echo $document['status']; ?>
                                </span>
                            </div>
                            <div class="document-actions">
                                <button type="button" class="btn btn-sm btn-outline" onclick="viewDocument(<?php echo $document['id']; ?>)" title="View">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-primary" onclick="downloadDocument(<?php echo $document['id']; ?>)" title="Download">
                                    <i class="fas fa-download"></i>
                                </button>
                                <div class="dropdown">
                                    <button type="button" class="btn btn-sm btn-ghost dropdown-toggle" title="More actions">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <button type="button" class="dropdown-item" onclick="replaceDocument(<?php echo $document['id']; ?>)">
                                            <i class="fas fa-sync"></i>
                                            Replace Document
                                        </button>
                                        <button type="button" class="dropdown-item" onclick="updateStatus(<?php echo $document['id']; ?>)">
                                            <i class="fas fa-edit"></i>
                                            Update Status
                                        </button>
                                        <div class="dropdown-divider"></div>
                                        <button type="button" class="dropdown-item text-danger" onclick="deleteDocument(<?php echo $document['id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                            Delete Document
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Category-specific views will be shown/hidden by JavaScript -->
                <?php foreach ($documentCategories as $key => $name): ?>
                <div class="document-list" id="<?php echo $key; ?>-documents" style="display: none;">
                    <div class="document-header">
                        <h4><?php echo $name; ?></h4>
                        <p class="category-description">
                            <?php
                            $descriptions = [
                                'personal' => 'Birth certificates, IDs, and other personal identification documents',
                                'employment' => 'Contracts, job descriptions, and employment-related agreements',
                                'benefits' => 'Government ID forms, benefit applications, and contribution records',
                                'performance' => 'Performance evaluations, reviews, and assessment records',
                                'training' => 'Training certificates, seminar attendance, and skill development records',
                                'disciplinary' => 'Disciplinary actions, warnings, and corrective measures',
                                'medical' => 'Medical certificates, health records, and fitness-to-work documents'
                            ];
                            echo $descriptions[$key] ?? '';
                            ?>
                        </p>
                    </div>
                    
                    <div class="documents-grid">
                        <?php foreach (array_filter($documents, fn($d) => $d['category'] === $key) as $document): ?>
                        <div class="document-card">
                            <div class="document-icon">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div class="document-info">
                                <h5 class="document-title"><?php echo htmlspecialchars($document['document_type']); ?></h5>
                                <p class="document-filename"><?php echo htmlspecialchars($document['file_name']); ?></p>
                                <div class="document-meta">
                                    <span class="document-size"><?php echo $document['file_size']; ?></span>
                                    <span class="document-date"><?php echo formatDate($document['uploaded_date']); ?></span>
                                </div>
                                <div class="document-uploader">
                                    <i class="fas fa-user"></i>
                                    <?php echo htmlspecialchars($document['uploaded_by']); ?>
                                </div>
                            </div>
                            <div class="document-status">
                                <span class="status-badge status-<?php echo strtolower($document['status']); ?>">
                                    <?php echo $document['status']; ?>
                                </span>
                            </div>
                            <div class="document-actions">
                                <button type="button" class="btn btn-sm btn-outline" onclick="viewDocument(<?php echo $document['id']; ?>)" title="View">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-primary" onclick="downloadDocument(<?php echo $document['id']; ?>)" title="Download">
                                    <i class="fas fa-download"></i>
                                </button>
                                <div class="dropdown">
                                    <button type="button" class="btn btn-sm btn-ghost dropdown-toggle" title="More actions">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <button type="button" class="dropdown-item" onclick="replaceDocument(<?php echo $document['id']; ?>)">
                                            <i class="fas fa-sync"></i>
                                            Replace Document
                                        </button>
                                        <button type="button" class="dropdown-item" onclick="updateStatus(<?php echo $document['id']; ?>)">
                                            <i class="fas fa-edit"></i>
                                            Update Status
                                        </button>
                                        <div class="dropdown-divider"></div>
                                        <button type="button" class="dropdown-item text-danger" onclick="deleteDocument(<?php echo $document['id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                            Delete Document
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Upload Document Modal -->
<div id="uploadDocumentModal" class="modal">
    <div class="modal-content modal-lg">
        <div class="modal-header">
            <h3>Upload Document to 201 File</h3>
            <button type="button" class="modal-close" onclick="closeModal('uploadDocumentModal')">&times;</button>
        </div>
        <form method="POST" enctype="multipart/form-data" id="uploadForm">
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="category" class="required">Document Category</label>
                        <select id="category" name="category" class="form-control" required>
                            <option value="">Select Category</option>
                            <?php foreach ($documentCategories as $key => $name): ?>
                                <option value="<?php echo $key; ?>"><?php echo htmlspecialchars($name); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="document_type" class="required">Document Type</label>
                        <input type="text" 
                               id="document_type" 
                               name="document_type" 
                               class="form-control" 
                               placeholder="e.g., Birth Certificate, Valid ID, Contract"
                               required>
                    </div>
                    
                    <div class="form-group span-2">
                        <label for="description">Description (Optional)</label>
                        <textarea id="description" 
                                  name="description" 
                                  rows="3" 
                                  class="form-control" 
                                  placeholder="Additional notes about this document..."></textarea>
                    </div>
                    
                    <div class="form-group span-2">
                        <label for="document" class="required">Select File</label>
                        <div class="file-upload-area" id="fileUploadArea">
                            <input type="file" 
                                   id="document" 
                                   name="document" 
                                   class="file-input" 
                                   accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                                   required>
                            <div class="file-upload-content">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <p>Click to select a file or drag and drop</p>
                                <p class="file-requirements">
                                    Supported formats: PDF, DOC, DOCX, JPG, PNG<br>
                                    Maximum file size: 10MB
                                </p>
                            </div>
                            <div class="file-preview" id="filePreview" style="display: none;">
                                <div class="file-info">
                                    <i class="fas fa-file"></i>
                                    <span class="file-name"></span>
                                    <span class="file-size"></span>
                                </div>
                                <button type="button" class="file-remove" onclick="removeFile()">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-upload"></i>
                    Upload Document
                </button>
                <button type="button" class="btn btn-outline" onclick="closeModal('uploadDocumentModal')">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Document Viewer Modal -->
<div id="documentViewerModal" class="modal modal-fullscreen">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="viewerTitle">Document Viewer</h3>
            <div class="viewer-actions">
                <button type="button" class="btn btn-outline" onclick="downloadCurrentDocument()">
                    <i class="fas fa-download"></i>
                    Download
                </button>
                <button type="button" class="btn btn-outline" onclick="printCurrentDocument()">
                    <i class="fas fa-print"></i>
                    Print
                </button>
            </div>
            <button type="button" class="modal-close" onclick="closeModal('documentViewerModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="document-viewer" id="documentViewer">
                <!-- Document content will be loaded here -->
                <div class="viewer-placeholder">
                    <i class="fas fa-file-alt"></i>
                    <p>Loading document...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Document management JavaScript
document.addEventListener('DOMContentLoaded', function() {
    initializeDocumentTabs();
    initializeFileUpload();
    initializeDocumentSearch();
});

function initializeDocumentTabs() {
    const tabBtns = document.querySelectorAll('.tab-btn');
    const documentLists = document.querySelectorAll('.document-list');
    
    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const category = this.dataset.category;
            
            // Remove active class from all tabs and lists
            tabBtns.forEach(b => b.classList.remove('active'));
            documentLists.forEach(l => l.style.display = 'none');
            
            // Add active class to clicked tab
            this.classList.add('active');
            
            // Show corresponding document list
            if (category === 'all') {
                document.getElementById('all-documents').style.display = 'block';
                document.getElementById('all-documents').classList.add('active');
            } else {
                const targetList = document.getElementById(category + '-documents');
                if (targetList) {
                    targetList.style.display = 'block';
                }
            }
        });
    });
}

function initializeFileUpload() {
    const fileInput = document.getElementById('document');
    const uploadArea = document.getElementById('fileUploadArea');
    const filePreview = document.getElementById('filePreview');
    
    // Handle file selection
    fileInput.addEventListener('change', handleFileSelect);
    
    // Handle drag and drop
    uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        uploadArea.classList.add('drag-over');
    });
    
    uploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        uploadArea.classList.remove('drag-over');
    });
    
    uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        uploadArea.classList.remove('drag-over');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fileInput.files = files;
            handleFileSelect();
        }
    });
}

function handleFileSelect() {
    const fileInput = document.getElementById('document');
    const filePreview = document.getElementById('filePreview');
    const uploadContent = document.querySelector('.file-upload-content');
    
    if (fileInput.files.length > 0) {
        const file = fileInput.files[0];
        const fileName = file.name;
        const fileSize = formatFileSize(file.size);
        
        // Show file preview
        filePreview.querySelector('.file-name').textContent = fileName;
        filePreview.querySelector('.file-size').textContent = fileSize;
        filePreview.style.display = 'block';
        uploadContent.style.display = 'none';
    } else {
        // Hide file preview
        filePreview.style.display = 'none';
        uploadContent.style.display = 'block';
    }
}

function removeFile() {
    const fileInput = document.getElementById('document');
    const filePreview = document.getElementById('filePreview');
    const uploadContent = document.querySelector('.file-upload-content');
    
    fileInput.value = '';
    filePreview.style.display = 'none';
    uploadContent.style.display = 'block';
}

function initializeDocumentSearch() {
    const searchInput = document.getElementById('documentSearch');
    const statusFilter = document.getElementById('statusFilter');
    
    searchInput.addEventListener('input', filterDocuments);
    statusFilter.addEventListener('change', filterDocuments);
}

function filterDocuments() {
    const searchTerm = document.getElementById('documentSearch').value.toLowerCase();
    const statusFilter = document.getElementById('statusFilter').value.toLowerCase();
    const documentCards = document.querySelectorAll('.document-card');
    
    documentCards.forEach(card => {
        const documentTitle = card.querySelector('.document-title').textContent.toLowerCase();
        const documentFilename = card.querySelector('.document-filename').textContent.toLowerCase();
        const documentStatus = card.dataset.status.toLowerCase();
        
        const matchesSearch = documentTitle.includes(searchTerm) || documentFilename.includes(searchTerm);
        const matchesStatus = !statusFilter || documentStatus === statusFilter;
        
        card.style.display = (matchesSearch && matchesStatus) ? 'block' : 'none';
    });
}

// Modal functions
function showUploadModal() {
    document.getElementById('uploadDocumentModal').style.display = 'flex';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Document actions
function viewDocument(documentId) {
    document.getElementById('documentViewerModal').style.display = 'flex';
    document.getElementById('viewerTitle').textContent = 'Document Viewer - Document #' + documentId;
    
    // In real implementation, load document content
    const viewer = document.getElementById('documentViewer');
    viewer.innerHTML = '<div class="viewer-placeholder"><i class="fas fa-file-pdf"></i><p>Document content would be displayed here</p></div>';
}

function downloadDocument(documentId) {
    // In real implementation, trigger download
    alert('Download document #' + documentId);
}

function replaceDocument(documentId) {
    // In real implementation, open replace document modal
    alert('Replace document #' + documentId);
}

function updateStatus(documentId) {
    // In real implementation, open status update modal
    alert('Update status for document #' + documentId);
}

function deleteDocument(documentId) {
    if (confirm('Are you sure you want to delete this document? This action cannot be undone.')) {
        // In real implementation, delete document
        alert('Delete document #' + documentId);
    }
}

function downloadCurrentDocument() {
    alert('Download current document');
}

function printCurrentDocument() {
    window.print();
}

// Utility functions
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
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
</script>

<?php include '../../includes/footer.php'; ?>