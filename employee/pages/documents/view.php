<?php
/**
 * Document Viewer - Employee View
 * 
 * This file provides a view for employees to view individual document details
 * and content, with options to download or print.
 * 
 * PHP version 7.4+
 * 
 * @category   Documents
 * @package    HRIS
 * @author     HRIS Team
 * @version    1.0.0
 */

// Set the page title and specific CSS/JS files to include
$pageTitle = "View Document";
$pageCss = ["documents", "viewer"];
$pageJs = ["documents", "viewer"];

// Include the header
include_once "../includes/header.php";

// Get employee ID from the session
$employeeId = $_SESSION['employee_id'] ?? 0;

// Using relative path import
include_once "shared/helpers/functions.php";
include_once "shared/helpers/date-helper.php";

// Get document ID from query string
$documentId = $_GET['id'] ?? 0;

// Mock data for demonstration - in production, this would come from the database
$documents = [
    1 => [
        'id' => 1,
        'name' => 'Employment Contract',
        'filename' => 'employment_contract.pdf',
        'category' => 'employment',
        'type' => 'PDF',
        'size' => '2.4 MB',
        'date_uploaded' => '2025-01-15',
        'uploaded_by' => 'HR Department',
        'description' => 'Official employment contract and terms of employment.',
        'tags' => ['contract', 'employment', 'legal'],
        'related_documents' => [3, 4],
        'access_level' => 'Restricted',
        'version' => '1.0',
        'status' => 'Active',
        'last_viewed' => '2025-04-01',
        'expiry_date' => '2028-01-15'
    ],
    2 => [
        'id' => 2,
        'name' => 'Performance Review - Q1 2025',
        'filename' => 'performance_review_q1_2025.pdf',
        'category' => 'performance',
        'type' => 'PDF',
        'size' => '1.8 MB',
        'date_uploaded' => '2025-04-05',
        'uploaded_by' => 'John Smith',
        'description' => 'Q1 2025 performance review including feedback and development plan.',
        'tags' => ['performance', 'review', 'q1', '2025'],
        'related_documents' => [10],
        'access_level' => 'Restricted',
        'version' => '1.0',
        'status' => 'Active',
        'last_viewed' => null,
        'expiry_date' => null
    ],
    3 => [
        'id' => 3,
        'name' => 'SSS Form',
        'filename' => 'sss_form.pdf',
        'category' => 'employment',
        'type' => 'PDF',
        'size' => '1.2 MB',
        'date_uploaded' => '2025-01-15',
        'uploaded_by' => 'HR Department',
        'description' => 'Social Security System registration form.',
        'tags' => ['sss', 'government', 'benefits'],
        'related_documents' => [1],
        'access_level' => 'Restricted',
        'version' => '1.0',
        'status' => 'Active',
        'last_viewed' => null,
        'expiry_date' => null
    ],
    4 => [
        'id' => 4,
        'name' => 'Employee Handbook 2025',
        'filename' => 'employee_handbook_2025.pdf',
        'category' => 'policies',
        'type' => 'PDF',
        'size' => '5.6 MB',
        'date_uploaded' => '2025-01-10',
        'uploaded_by' => 'HR Department',
        'description' => 'Company policies, procedures, and guidelines for employees.',
        'tags' => ['handbook', 'policies', 'guidelines'],
        'related_documents' => [],
        'access_level' => 'Public',
        'version' => '2.1',
        'status' => 'Active',
        'last_viewed' => null,
        'expiry_date' => '2026-01-01'
    ],
    5 => [
        'id' => 5,
        'name' => 'Payslip - March 2025',
        'filename' => 'payslip_march_2025.pdf',
        'category' => 'payroll',
        'type' => 'PDF',
        'size' => '0.5 MB',
        'date_uploaded' => '2025-04-15',
        'uploaded_by' => 'System',
        'description' => 'Salary statement for March 2025.',
        'tags' => ['payslip', 'salary', 'march', '2025'],
        'related_documents' => [6],
        'access_level' => 'Restricted',
        'version' => '1.0',
        'status' => 'Active',
        'last_viewed' => null,
        'expiry_date' => null
    ],
    6 => [
        'id' => 6,
        'name' => 'Payslip - February 2025',
        'filename' => 'payslip_february_2025.pdf',
        'category' => 'payroll',
        'type' => 'PDF',
        'size' => '0.5 MB',
        'date_uploaded' => '2025-03-15',
        'uploaded_by' => 'System',
        'description' => 'Salary statement for February 2025.',
        'tags' => ['payslip', 'salary', 'february', '2025'],
        'related_documents' => [5],
        'access_level' => 'Restricted',
        'version' => '1.0',
        'status' => 'Active',
        'last_viewed' => null,
        'expiry_date' => null
    ],
    7 => [
        'id' => 7,
        'name' => 'Leave Request Form',
        'filename' => 'leave_request_form.docx',
        'category' => 'forms',
        'type' => 'DOCX',
        'size' => '0.3 MB',
        'date_uploaded' => '2025-01-10',
        'uploaded_by' => 'HR Department',
        'description' => 'Standard form for requesting leave.',
        'tags' => ['leave', 'form', 'request'],
        'related_documents' => [],
        'access_level' => 'Public',
        'version' => '1.1',
        'status' => 'Active',
        'last_viewed' => null,
        'expiry_date' => null
    ],
    8 => [
        'id' => 8,
        'name' => 'Medical Certificate',
        'filename' => 'medical_certificate.pdf',
        'category' => 'personal',
        'type' => 'PDF',
        'size' => '1.1 MB',
        'date_uploaded' => '2025-02-20',
        'uploaded_by' => 'Employee',
        'description' => 'Medical certificate for sick leave taken in February 2025.',
        'tags' => ['medical', 'certificate', 'sick leave'],
        'related_documents' => [],
        'access_level' => 'Restricted',
        'version' => '1.0',
        'status' => 'Active',
        'last_viewed' => null,
        'expiry_date' => null
    ],
    9 => [
        'id' => 9,
        'name' => 'PhilHealth ID',
        'filename' => 'philhealth_id.jpg',
        'category' => 'personal',
        'type' => 'JPG',
        'size' => '0.8 MB',
        'date_uploaded' => '2025-01-15',
        'uploaded_by' => 'Employee',
        'description' => 'Copy of PhilHealth Identification Card.',
        'tags' => ['philhealth', 'id', 'government'],
        'related_documents' => [],
        'access_level' => 'Restricted',
        'version' => '1.0',
        'status' => 'Active',
        'last_viewed' => null,
        'expiry_date' => null
    ],
    10 => [
        'id' => 10,
        'name' => 'Goal Setting Document - 2025',
        'filename' => 'goal_setting_2025.pdf',
        'category' => 'performance',
        'type' => 'PDF',
        'size' => '1.3 MB',
        'date_uploaded' => '2025-01-25',
        'uploaded_by' => 'John Smith',
        'description' => 'Annual performance goals and objectives for 2025.',
        'tags' => ['goals', 'performance', 'kpi', '2025'],
        'related_documents' => [2],
        'access_level' => 'Restricted',
        'version' => '1.0',
        'status' => 'Active',
        'last_viewed' => null,
        'expiry_date' => null
    ]
];

// Check if document exists
if (!isset($documents[$documentId])) {
    // Document not found - redirect to documents index
    header("Location: employee/pages/documents/index.php");
    exit;
}

// Get document data
$document = $documents[$documentId];

// Update last viewed timestamp (in a real application)
// $document['last_viewed'] = date('Y-m-d');

// Get related documents
$relatedDocuments = [];
foreach ($document['related_documents'] as $relId) {
    if (isset($documents[$relId])) {
        $relatedDocuments[] = $documents[$relId];
    }
}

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
?>

<!-- Main content container -->
<div class="content-container">
    <div class="page-header">
        <div class="header-content">
            <h1><?php echo $document['name']; ?></h1>
            <p>Category: <?php echo getCategoryLabel($document['category']); ?></p>
        </div>
        <div class="header-actions">
            <a href="employee/pages/documents/index.php?category=<?php echo $document['category']; ?>" class="btn btn-secondary">
                <i class="fa fa-arrow-left"></i> Back to Documents
            </a>
        </div>
    </div>
    
    <div class="document-view-container">
        <!-- Document viewer -->
        <div class="document-viewer">
            <div class="viewer-toolbar">
                <div class="toolbar-left">
                    <button type="button" class="toolbar-button" id="zoom-out">
                        <i class="fa fa-search-minus"></i>
                    </button>
                    <span id="zoom-level">100%</span>
                    <button type="button" class="toolbar-button" id="zoom-in">
                        <i class="fa fa-search-plus"></i>
                    </button>
                </div>
                <div class="toolbar-center">
                    <button type="button" class="toolbar-button" id="prev-page">
                        <i class="fa fa-chevron-left"></i>
                    </button>
                    <span id="page-display">Page <span id="current-page">1</span> of <span id="total-pages">1</span></span>
                    <button type="button" class="toolbar-button" id="next-page">
                        <i class="fa fa-chevron-right"></i>
                    </button>
                </div>
                <div class="toolbar-right">
                    <button type="button" class="toolbar-button" id="download-document">
                        <i class="fa fa-download"></i> Download
                    </button>
                    <button type="button" class="toolbar-button" id="print-document">
                        <i class="fa fa-print"></i> Print
                    </button>
                </div>
            </div>
            
            <div class="viewer-content">
                <?php if ($document['type'] === 'PDF'): ?>
                    <!-- PDF viewer placeholder -->
                    <div class="pdf-viewer">
                        <div class="pdf-placeholder">
                            <i class="far <?php echo getFileIconClass($document['type']); ?>"></i>
                            <p>PDF Viewer would be displayed here.</p>
                            <p>In a production environment, this would use a PDF.js viewer or iframe to display the actual document content.</p>
                        </div>
                    </div>
                <?php elseif (in_array($document['type'], ['DOCX', 'DOC'])): ?>
                    <!-- Word document placeholder -->
                    <div class="docx-viewer">
                        <div class="docx-placeholder">
                            <i class="far <?php echo getFileIconClass($document['type']); ?>"></i>
                            <p>Word Document Viewer would be displayed here.</p>
                            <p>In a production environment, this would use a document viewer to display the content.</p>
                        </div>
                    </div>
                <?php elseif (in_array($document['type'], ['JPG', 'JPEG', 'PNG'])): ?>
                    <!-- Image viewer placeholder -->
                    <div class="image-viewer">
                        <div class="image-placeholder">
                            <i class="far <?php echo getFileIconClass($document['type']); ?>"></i>
                            <p>Image Viewer would be displayed here.</p>
                            <p>In a production environment, this would display the actual image content.</p>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Unsupported document type -->
                    <div class="unsupported-viewer">
                        <div class="unsupported-placeholder">
                            <i class="far <?php echo getFileIconClass($document['type']); ?>"></i>
                            <p>This document type cannot be previewed.</p>
                            <p>Please download the document to view its contents.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Document details sidebar -->
        <div class="document-sidebar">
            <div class="document-info">
                <div class="document-icon">
                    <i class="far <?php echo getFileIconClass($document['type']); ?>"></i>
                    <span class="type-label"><?php echo $document['type']; ?></span>
                </div>
                
                <div class="info-section">
                    <h3>Document Details</h3>
                    <div class="info-item">
                        <label>Filename:</label>
                        <span><?php echo $document['filename']; ?></span>
                    </div>
                    <div class="info-item">
                        <label>Size:</label>
                        <span><?php echo $document['size']; ?></span>
                    </div>
                    <div class="info-item">
                        <label>Uploaded:</label>
                        <span><?php echo formatDate($document['date_uploaded']); ?></span>
                    </div>
                    <div class="info-item">
                        <label>Uploaded By:</label>
                        <span><?php echo $document['uploaded_by']; ?></span>
                    </div>
                    <?php if ($document['version']): ?>
                        <div class="info-item">
                            <label>Version:</label>
                            <span><?php echo $document['version']; ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if ($document['status']): ?>
                        <div class="info-item">
                            <label>Status:</label>
                            <span class="status-<?php echo strtolower($document['status']); ?>"><?php echo $document['status']; ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if ($document['expiry_date']): ?>
                        <div class="info-item">
                            <label>Expires:</label>
                            <span><?php echo formatDate($document['expiry_date']); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
                
                <?php if ($document['description']): ?>
                    <div class="info-section">
                        <h3>Description</h3>
                        <div class="document-description">
                            <p><?php echo $document['description']; ?></p>
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($document['tags'])): ?>
                    <div class="info-section">
                        <h3>Tags</h3>
                        <div class="document-tags">
                            <?php foreach ($document['tags'] as $tag): ?>
                                <span class="tag"><?php echo $tag; ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($relatedDocuments)): ?>
                    <div class="info-section">
                        <h3>Related Documents</h3>
                        <div class="related-documents">
                            <ul class="related-list">
                                <?php foreach ($relatedDocuments as $relDoc): ?>
                                    <li class="related-item">
                                        <a href="employee/pages/documents/view.php?id=<?php echo $relDoc['id']; ?>" class="related-link">
                                            <i class="far <?php echo getFileIconClass($relDoc['type']); ?>"></i>
                                            <span><?php echo $relDoc['name']; ?></span>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div class="document-actions">
                    <a href="#" class="btn btn-primary btn-block document-download" data-id="<?php echo $document['id']; ?>">
                        <i class="fa fa-download"></i> Download Document
                    </a>
                    <?php if ($document['category'] === 'personal'): ?>
                        <a href="#" class="btn btn-secondary btn-block document-replace" data-id="<?php echo $document['id']; ?>">
                            <i class="fa fa-exchange-alt"></i> Replace Document
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // This would normally be in viewer.js, but including here for completeness
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize zoom level
        let zoomLevel = 100;
        const zoomLevelDisplay = document.getElementById('zoom-level');
        const zoomIn = document.getElementById('zoom-in');
        const zoomOut = document.getElementById('zoom-out');
        const viewerContent = document.querySelector('.viewer-content');
        
        // Initialize pagination
        let currentPage = 1;
        let totalPages = 1;
        const currentPageDisplay = document.getElementById('current-page');
        const totalPagesDisplay = document.getElementById('total-pages');
        const prevPage = document.getElementById('prev-page');
        const nextPage = document.getElementById('next-page');
        
        // Document actions
        const downloadButton = document.getElementById('download-document');
        const printButton = document.getElementById('print-document');
        const sidebarDownload = document.querySelector('.document-download');
        const sidebarReplace = document.querySelector('.document-replace');
        
        // Handle zoom in
        if (zoomIn) {
            zoomIn.addEventListener('click', function() {
                if (zoomLevel < 200) {
                    zoomLevel += 25;
                    updateZoom();
                }
            });
        }
        
        // Handle zoom out
        if (zoomOut) {
            zoomOut.addEventListener('click', function() {
                if (zoomLevel > 50) {
                    zoomLevel -= 25;
                    updateZoom();
                }
            });
        }
        
        // Update zoom level display and apply zoom
        function updateZoom() {
            if (zoomLevelDisplay) {
                zoomLevelDisplay.textContent = zoomLevel + '%';
            }
            
            if (viewerContent) {
                viewerContent.style.transform = `scale(${zoomLevel / 100})`;
            }
        }
        
        // Handle previous page
        if (prevPage) {
            prevPage.addEventListener('click', function() {
                if (currentPage > 1) {
                    currentPage--;
                    updatePagination();
                }
            });
        }
        
        // Handle next page
        if (nextPage) {
            nextPage.addEventListener('click', function() {
                if (currentPage < totalPages) {
                    currentPage++;
                    updatePagination();
                }
            });
        }
        
        // Update pagination display
        function updatePagination() {
            if (currentPageDisplay) {
                currentPageDisplay.textContent = currentPage;
            }
            
            // Enable/disable pagination buttons
            if (prevPage) {
                prevPage.disabled = currentPage <= 1;
            }
            
            if (nextPage) {
                nextPage.disabled = currentPage >= totalPages;
            }
            
            // In a real application, we would load the appropriate page content here
        }
        
        // Handle download button
        if (downloadButton) {
            downloadButton.addEventListener('click', function(e) {
                e.preventDefault();
                downloadDocument();
            });
        }
        
        // Handle print button
        if (printButton) {
            printButton.addEventListener('click', function(e) {
                e.preventDefault();
                printDocument();
            });
        }
        
        // Handle sidebar download button
        if (sidebarDownload) {
            sidebarDownload.addEventListener('click', function(e) {
                e.preventDefault();
                downloadDocument();
            });
        }
        
        // Handle sidebar replace button
        if (sidebarReplace) {
            sidebarReplace.addEventListener('click', function(e) {
                e.preventDefault();
                
                // In a real application, this would open a file upload dialog
                alert('Replace document functionality would be implemented here.');
            });
        }
        
        // Download document function
        function downloadDocument() {
            // In a real application, this would download the file
            alert('Document "<?php echo $document['name']; ?>" would be downloaded here.');
        }
        
        // Print document function
        function printDocument() {
            // In a real application, this would print the document
            alert('Document "<?php echo $document['name']; ?>" would be printed here.');
        }
        
        // Initialize UI
        updateZoom();
        updatePagination();
    });
</script>

<?php
// Include the footer
include_once "../includes/footer.php";
?>