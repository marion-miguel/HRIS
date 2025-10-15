<?php
/**
 * Documents - Employee View
 * 
 * This file provides a view for employees to access and manage their documents
 * including personal files, company policies, and HR documents.
 * 
 * PHP version 7.4+
 * 
 * @category   Documents
 * @package    HRIS
 * @author     HRIS Team
 * @version    1.0.0
 */

// Set the page title and specific CSS/JS files to include
$pageTitle = "Documents";
$pageCss = ["documents", "tables"];
$pageJs = ["documents"];

// Include the header
include_once "../includes/header.php";

// Get employee ID from the session
$employeeId = $_SESSION['employee_id'] ?? 0;

// Using relative path import
include_once "shared/helpers/functions.php";
include_once "shared/helpers/date-helper.php";

// Get document category from query string if provided
$category = $_GET['category'] ?? 'all';

// Mock data for demonstration - in production, this would come from the database
$categories = [
    'all' => 'All Documents',
    'personal' => 'Personal Documents',
    'employment' => 'Employment Documents',
    'performance' => 'Performance Documents',
    'payroll' => 'Payroll Documents',
    'policies' => 'Company Policies',
    'forms' => 'HR Forms'
];

$documents = [
    [
        'id' => 1,
        'name' => 'Employment Contract',
        'filename' => 'employment_contract.pdf',
        'category' => 'employment',
        'type' => 'PDF',
        'size' => '2.4 MB',
        'date_uploaded' => '2025-01-15',
        'uploaded_by' => 'HR Department'
    ],
    [
        'id' => 2,
        'name' => 'Performance Review - Q1 2025',
        'filename' => 'performance_review_q1_2025.pdf',
        'category' => 'performance',
        'type' => 'PDF',
        'size' => '1.8 MB',
        'date_uploaded' => '2025-04-05',
        'uploaded_by' => 'John Smith'
    ],
    [
        'id' => 3,
        'name' => 'SSS Form',
        'filename' => 'sss_form.pdf',
        'category' => 'employment',
        'type' => 'PDF',
        'size' => '1.2 MB',
        'date_uploaded' => '2025-01-15',
        'uploaded_by' => 'HR Department'
    ],
    [
        'id' => 4,
        'name' => 'Employee Handbook 2025',
        'filename' => 'employee_handbook_2025.pdf',
        'category' => 'policies',
        'type' => 'PDF',
        'size' => '5.6 MB',
        'date_uploaded' => '2025-01-10',
        'uploaded_by' => 'HR Department'
    ],
    [
        'id' => 5,
        'name' => 'Payslip - March 2025',
        'filename' => 'payslip_march_2025.pdf',
        'category' => 'payroll',
        'type' => 'PDF',
        'size' => '0.5 MB',
        'date_uploaded' => '2025-04-15',
        'uploaded_by' => 'System'
    ],
    [
        'id' => 6,
        'name' => 'Payslip - February 2025',
        'filename' => 'payslip_february_2025.pdf',
        'category' => 'payroll',
        'type' => 'PDF',
        'size' => '0.5 MB',
        'date_uploaded' => '2025-03-15',
        'uploaded_by' => 'System'
    ],
    [
        'id' => 7,
        'name' => 'Leave Request Form',
        'filename' => 'leave_request_form.docx',
        'category' => 'forms',
        'type' => 'DOCX',
        'size' => '0.3 MB',
        'date_uploaded' => '2025-01-10',
        'uploaded_by' => 'HR Department'
    ],
    [
        'id' => 8,
        'name' => 'Medical Certificate',
        'filename' => 'medical_certificate.pdf',
        'category' => 'personal',
        'type' => 'PDF',
        'size' => '1.1 MB',
        'date_uploaded' => '2025-02-20',
        'uploaded_by' => 'Employee'
    ],
    [
        'id' => 9,
        'name' => 'PhilHealth ID',
        'filename' => 'philhealth_id.jpg',
        'category' => 'personal',
        'type' => 'JPG',
        'size' => '0.8 MB',
        'date_uploaded' => '2025-01-15',
        'uploaded_by' => 'Employee'
    ],
    [
        'id' => 10,
        'name' => 'Goal Setting Document - 2025',
        'filename' => 'goal_setting_2025.pdf',
        'category' => 'performance',
        'type' => 'PDF',
        'size' => '1.3 MB',
        'date_uploaded' => '2025-01-25',
        'uploaded_by' => 'John Smith'
    ]
];

// Filter documents by category if needed
$filteredDocuments = ($category !== 'all') 
    ? array_filter($documents, function($doc) use ($category) {
          return $doc['category'] === $category;
      })
    : $documents;

// Get document types for filter
$documentTypes = array_unique(array_map(function($doc) {
    return $doc['type'];
}, $documents));

// Helper function to get file icon class based on file type
function getFileIconClass($type) {
    switch (strtoupper($type)) {
        case 'PDF':
            return 'fa-file-pdf';
        case 'DOCX':
        case 'DOC':
            return 'fa-file-word';
        case 'XLSX':
        case 'XLS':
            return 'fa-file-excel';
        case 'JPG':
        case 'JPEG':
        case 'PNG':
            return 'fa-file-image';
        default:
            return 'fa-file';
    }
}

// Helper function to get category label
function getCategoryLabel($category) {
    $labels = [
        'personal' => 'Personal',
        'employment' => 'Employment',
        'performance' => 'Performance',
        'payroll' => 'Payroll',
        'policies' => 'Policies',
        'forms' => 'Forms'
    ];
    
    return $labels[$category] ?? ucfirst($category);
}

// Helper function to format file size
function formatFileSize($size) {
    if ($size >= 1024 * 1024) {
        return round($size / (1024 * 1024), 2) . ' MB';
    } elseif ($size >= 1024) {
        return round($size / 1024, 2) . ' KB';
    } else {
        return $size . ' bytes';
    }
}
?>

<!-- Main content container -->
<div class="content-container">
    <div class="page-header">
        <h1>Documents</h1>
        <p>Access and manage your documents</p>
    </div>
    
    <!-- Category tabs -->
    <div class="category-tabs">
        <ul class="tabs">
            <?php foreach ($categories as $key => $label): ?>
                <li class="tab <?php echo ($category === $key) ? 'active' : ''; ?>">
                    <a href="employee/pages/documents/index.php?category=<?php echo $key; ?>">
                        <?php echo $label; ?>
                        <?php if ($key === 'all'): ?>
                            <span class="count"><?php echo count($documents); ?></span>
                        <?php else: ?>
                            <span class="count"><?php echo count(array_filter($documents, function($doc) use ($key) {
                                return $doc['category'] === $key;
                            })); ?></span>
                        <?php endif; ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    
    <!-- Document search and filters -->
    <div class="document-filters">
        <div class="search-box">
            <input type="text" id="document-search" placeholder="Search documents...">
            <button type="button"><i class="fa fa-search"></i></button>
        </div>
        
        <div class="filter-group">
            <label for="type-filter">Type:</label>
            <select id="type-filter" class="form-control">
                <option value="all">All Types</option>
                <?php foreach ($documentTypes as $type): ?>
                    <option value="<?php echo $type; ?>"><?php echo $type; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="filter-group">
            <label for="date-filter">Date:</label>
            <select id="date-filter" class="form-control">
                <option value="all">All Dates</option>
                <option value="today">Today</option>
                <option value="week">This Week</option>
                <option value="month">This Month</option>
                <option value="quarter">This Quarter</option>
                <option value="year">This Year</option>
            </select>
        </div>
    </div>
    
    <!-- Documents list -->
    <div class="card full-width">
        <div class="card-body">
            <?php if (empty($filteredDocuments)): ?>
                <div class="empty-state">
                    <i class="fa fa-file-alt"></i>
                    <p>No documents found in this category.</p>
                </div>
            <?php else: ?>
                <div class="document-grid">
                    <?php foreach ($filteredDocuments as $document): ?>
                        <div class="document-card" data-type="<?php echo $document['type']; ?>" data-category="<?php echo $document['category']; ?>">
                            <div class="document-icon">
                                <i class="far <?php echo getFileIconClass($document['type']); ?>"></i>
                                <span class="type-label"><?php echo $document['type']; ?></span>
                            </div>
                            <div class="document-details">
                                <h3 class="document-name"><?php echo $document['name']; ?></h3>
                                <div class="document-meta">
                                    <span class="document-size"><?php echo $document['size']; ?></span>
                                    <span class="document-date"><?php echo formatDate($document['date_uploaded']); ?></span>
                                </div>
                                <div class="document-category">
                                    <span class="category-label category-<?php echo $document['category']; ?>">
                                        <?php echo getCategoryLabel($document['category']); ?>
                                    </span>
                                </div>
                            </div>
                            <div class="document-actions">
                                <a href="employee/pages/documents/view.php?id=<?php echo $document['id']; ?>" class="btn btn-sm btn-primary">
                                    <i class="fa fa-eye"></i> View
                                </a>
                                <a href="#" class="btn btn-sm btn-secondary document-download" data-id="<?php echo $document['id']; ?>">
                                    <i class="fa fa-download"></i> Download
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Upload document section (if applicable) -->
    <?php if (in_array($category, ['personal'])): ?>
        <div class="card full-width">
            <div class="card-header">
                <h2>Upload Document</h2>
            </div>
            <div class="card-body">
                <div class="upload-container">
                    <div class="upload-area" id="upload-area">
                        <i class="fa fa-cloud-upload-alt"></i>
                        <p>Drag and drop files here or <span class="upload-link">browse files</span></p>
                        <p class="upload-types">Supported file types: PDF, DOCX, JPG, PNG</p>
                        <input type="file" id="file-upload" class="hidden-input" multiple>
                    </div>
                    
                    <div class="upload-list" id="upload-list">
                        <!-- Upload progress will be shown here -->
                    </div>
                    
                    <div class="upload-actions">
                        <button type="button" id="start-upload" class="btn btn-primary" disabled>
                            Upload Files
                        </button>
                        <button type="button" id="clear-files" class="btn btn-secondary" disabled>
                            Clear Files
                        </button>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Company policies quick links (if on policies category) -->
    <?php if ($category === 'policies'): ?>
        <div class="card full-width">
            <div class="card-header">
                <h2>Important Company Policies</h2>
            </div>
            <div class="card-body">
                <div class="policy-links">
                    <a href="#" class="policy-link">
                        <i class="fa fa-file-alt"></i>
                        <span>Employee Handbook</span>
                    </a>
                    <a href="#" class="policy-link">
                        <i class="fa fa-file-alt"></i>
                        <span>Code of Conduct</span>
                    </a>
                    <a href="#" class="policy-link">
                        <i class="fa fa-file-alt"></i>
                        <span>Leave Policy</span>
                    </a>
                    <a href="#" class="policy-link">
                        <i class="fa fa-file-alt"></i>
                        <span>IT Security Policy</span>
                    </a>
                    <a href="#" class="policy-link">
                        <i class="fa fa-file-alt"></i>
                        <span>Health and Safety Guidelines</span>
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    // This would normally be in documents.js, but including here for completeness
    document.addEventListener('DOMContentLoaded', function() {
        // Search functionality
        const searchInput = document.getElementById('document-search');
        const typeFilter = document.getElementById('type-filter');
        const dateFilter = document.getElementById('date-filter');
        const documentCards = document.querySelectorAll('.document-card');
        
        // Handle document search
        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                const searchTerm = this.value.toLowerCase();
                filterDocuments();
            });
        }
        
        // Handle type filter
        if (typeFilter) {
            typeFilter.addEventListener('change', function() {
                filterDocuments();
            });
        }
        
        // Handle date filter
        if (dateFilter) {
            dateFilter.addEventListener('change', function() {
                filterDocuments();
            });
        }
        
        function filterDocuments() {
            const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
            const selectedType = typeFilter ? typeFilter.value : 'all';
            const selectedDate = dateFilter ? dateFilter.value : 'all';
            
            documentCards.forEach(card => {
                const documentName = card.querySelector('.document-name').textContent.toLowerCase();
                const documentType = card.getAttribute('data-type');
                const documentCategory = card.getAttribute('data-category');
                // Filter by search term
                const matchesSearch = searchTerm === '' || documentName.includes(searchTerm);
                
                // Filter by document type
                const matchesType = selectedType === 'all' || documentType === selectedType;
                
                // Filter by date (this would be more sophisticated in production)
                const matchesDate = selectedDate === 'all'; // Simplified for demo
                
                // Show/hide card based on filters
                if (matchesSearch && matchesType && matchesDate) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Show empty state if no documents match filters
            const visibleDocuments = document.querySelectorAll('.document-card:not([style*="display: none"])');
            const emptyState = document.querySelector('.empty-state');
            
            if (visibleDocuments.length === 0 && emptyState === null) {
                const documentGrid = document.querySelector('.document-grid');
                
                if (documentGrid) {
                    const newEmptyState = document.createElement('div');
                    newEmptyState.className = 'empty-state';
                    newEmptyState.innerHTML = `
                        <i class="fa fa-search"></i>
                        <p>No documents match your search criteria.</p>
                    `;
                    
                    documentGrid.innerHTML = '';
                    documentGrid.appendChild(newEmptyState);
                }
            } else if (visibleDocuments.length > 0 && emptyState !== null) {
                emptyState.remove();
            }
        }
        
        // Upload functionality (simplified for demonstration)
        const uploadArea = document.getElementById('upload-area');
        const fileInput = document.getElementById('file-upload');
        const uploadList = document.getElementById('upload-list');
        const startUploadBtn = document.getElementById('start-upload');
        const clearFilesBtn = document.getElementById('clear-files');
        
        if (uploadArea && fileInput) {
            // Handle click on browse files
            const uploadLink = uploadArea.querySelector('.upload-link');
            if (uploadLink) {
                uploadLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    fileInput.click();
                });
            }
            
            // Handle file selection
            fileInput.addEventListener('change', function() {
                handleFiles(this.files);
            });
            
            // Handle drag and drop
            uploadArea.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.classList.add('dragover');
            });
            
            uploadArea.addEventListener('dragleave', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
            });
            
            uploadArea.addEventListener('drop', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
                
                handleFiles(e.dataTransfer.files);
            });
            
            // Handle clear files
            if (clearFilesBtn) {
                clearFilesBtn.addEventListener('click', function() {
                    uploadList.innerHTML = '';
                    fileInput.value = '';
                    startUploadBtn.disabled = true;
                    clearFilesBtn.disabled = true;
                });
            }
            
            // Handle start upload
            if (startUploadBtn) {
                startUploadBtn.addEventListener('click', function() {
                    // In a real application, this would send the files to the server
                    // For demonstration, we'll just show a success message
                    
                    const fileItems = uploadList.querySelectorAll('.file-item');
                    
                    fileItems.forEach(item => {
                        const progressBar = item.querySelector('.progress-bar');
                        const progressText = item.querySelector('.progress-text');
                        
                        // Simulate upload progress
                        let progress = 0;
                        const interval = setInterval(() => {
                            progress += 10;
                            progressBar.style.width = progress + '%';
                            progressText.textContent = progress + '%';
                            
                            if (progress >= 100) {
                                clearInterval(interval);
                                
                                // Show success
                                item.classList.add('upload-success');
                                item.querySelector('.file-status').innerHTML = '<i class="fa fa-check-circle"></i> Uploaded';
                            }
                        }, 200);
                    });
                    
                    // Disable buttons during upload
                    startUploadBtn.disabled = true;
                    clearFilesBtn.disabled = true;
                });
            }
            
            // Handle files selected for upload
            function handleFiles(files) {
                if (files.length > 0) {
                    uploadList.innerHTML = '';
                    
                    for (let i = 0; i < files.length; i++) {
                        const file = files[i];
                        const fileExtension = file.name.split('.').pop().toLowerCase();
                        const allowedExtensions = ['pdf', 'docx', 'doc', 'jpg', 'jpeg', 'png'];
                        
                        if (allowedExtensions.includes(fileExtension)) {
                            // Create file item
                            const fileItem = document.createElement('div');
                            fileItem.className = 'file-item';
                            
                            // Get file type icon
                            let fileIconClass = 'fa-file';
                            if (fileExtension === 'pdf') {
                                fileIconClass = 'fa-file-pdf';
                            } else if (['docx', 'doc'].includes(fileExtension)) {
                                fileIconClass = 'fa-file-word';
                            } else if (['jpg', 'jpeg', 'png'].includes(fileExtension)) {
                                fileIconClass = 'fa-file-image';
                            }
                            
                            // Format file size
                            let formattedSize;
                            if (file.size > 1024 * 1024) {
                                formattedSize = (file.size / (1024 * 1024)).toFixed(2) + ' MB';
                            } else if (file.size > 1024) {
                                formattedSize = (file.size / 1024).toFixed(2) + ' KB';
                            } else {
                                formattedSize = file.size + ' bytes';
                            }
                            
                            fileItem.innerHTML = `
                                <div class="file-info">
                                    <i class="far ${fileIconClass} file-icon"></i>
                                    <div class="file-details">
                                        <div class="file-name">${file.name}</div>
                                        <div class="file-size">${formattedSize}</div>
                                    </div>
                                </div>
                                <div class="file-status">Ready to upload</div>
                                <div class="file-progress">
                                    <div class="progress-container">
                                        <div class="progress-bar" style="width: 0%">
                                            <span class="progress-text">0%</span>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="remove-file">
                                    <i class="fa fa-times"></i>
                                </button>
                            `;
                            
                            uploadList.appendChild(fileItem);
                            
                            // Handle remove button
                            const removeButton = fileItem.querySelector('.remove-file');
                            removeButton.addEventListener('click', function() {
                                fileItem.remove();
                                
                                // Check if any files remain
                                if (uploadList.children.length === 0) {
                                    startUploadBtn.disabled = true;
                                    clearFilesBtn.disabled = true;
                                }
                            });
                        } else {
                            // Create error item for unsupported file
                            const fileItem = document.createElement('div');
                            fileItem.className = 'file-item error';
                            fileItem.innerHTML = `
                                <div class="file-info">
                                    <i class="far fa-file file-icon"></i>
                                    <div class="file-details">
                                        <div class="file-name">${file.name}</div>
                                        <div class="file-error">Unsupported file type</div>
                                    </div>
                                </div>
                                <button type="button" class="remove-file">
                                    <i class="fa fa-times"></i>
                                </button>
                            `;
                            
                            uploadList.appendChild(fileItem);
                            
                            // Handle remove button
                            const removeButton = fileItem.querySelector('.remove-file');
                            removeButton.addEventListener('click', function() {
                                fileItem.remove();
                            });
                        }
                    }
                    
                    // Enable buttons if there are valid files
                    const validFiles = uploadList.querySelectorAll('.file-item:not(.error)');
                    if (validFiles.length > 0) {
                        startUploadBtn.disabled = false;
                        clearFilesBtn.disabled = false;
                    }
                }
            }
        }
        
        // Download functionality (simplified for demonstration)
        const downloadButtons = document.querySelectorAll('.document-download');
        
        downloadButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                const documentId = this.getAttribute('data-id');
                const documentName = this.closest('.document-card').querySelector('.document-name').textContent;
                
                // In a real application, this would download the file
                // For demonstration, we'll just show an alert
                alert(`Document "${documentName}" would be downloaded here.`);
            });
        });
    });
</script>

<?php
// Include the footer
include_once "../includes/footer.php";
?>