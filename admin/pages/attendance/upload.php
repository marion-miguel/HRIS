<?php
/**
 * HRIS - Biometric Upload
 * Admin Portal - Upload and Process Biometric Data
 * File: admin/pages/attendance/upload.php
 */

// Page configuration
$pageTitle = 'Biometric Upload';
$currentPage = 'attendance';
$pageCss = ['forms', 'tables'];
$pageJs = ['attendance', 'forms'];

// Sample sites data
$sites = [
    ['code' => 'AMC_NE', 'name' => 'AMC Nueva Ecija', 'series' => '200XXX'],
    ['code' => 'WB_LUC', 'name' => 'Wise Buy Lucena', 'series' => '300XXX'],
    ['code' => 'WC_MAL', 'name' => 'Wise Choice Malabon', 'series' => '400XXX'],
    ['code' => 'BR_CAA', 'name' => 'Bravo CAA', 'series' => '500XXX'],
    ['code' => 'CAO', 'name' => 'Central Admin Office', 'series' => '800XXX']
];

// Sample upload history
$uploadHistory = [
    [
        'id' => 1,
        'site' => 'AMC Nueva Ecija',
        'filename' => 'biometric_AMC_NE_2025_01_15.xlsx',
        'upload_date' => '2025-01-15 08:30:00',
        'records_count' => 125,
        'processed_count' => 125,
        'errors_count' => 0,
        'status' => 'completed',
        'processed_by' => 'Admin Supervisor NE',
        'file_size' => '2.3 MB'
    ],
    [
        'id' => 2,
        'site' => 'Wise Buy Lucena',
        'filename' => 'biometric_WB_LUC_2025_01_15.xlsx',
        'upload_date' => '2025-01-15 08:45:00',
        'records_count' => 89,
        'processed_count' => 87,
        'errors_count' => 2,
        'status' => 'processing',
        'processed_by' => 'Admin Supervisor Lucena',
        'file_size' => '1.8 MB'
    ],
    [
        'id' => 3,
        'site' => 'Bravo CAA',
        'filename' => 'biometric_BR_CAA_2025_01_14.xlsx',
        'upload_date' => '2025-01-14 17:15:00',
        'records_count' => 156,
        'processed_count' => 156,
        'errors_count' => 0,
        'status' => 'completed',
        'processed_by' => 'Admin Supervisor CAA',
        'file_size' => '3.1 MB'
    ]
];

// Include header
include_once '../../shared/config/config.php';
include_once '../includes/header.php';
?>

<!-- Upload Instructions -->
<div class="instructions-section">
    <div class="alert alert-info">
        <h4><i class="fa fa-info-circle"></i> Biometric Upload Instructions</h4>
        <ul>
            <li>Upload Excel files (.xlsx, .xls) containing biometric data</li>
            <li>File must contain Employee ID, Date, Time In, Time Out columns</li>
            <li>Employee IDs must match the site series (e.g., 200XXX for AMC Nueva Ecija)</li>
            <li>Date format should be YYYY-MM-DD or MM/DD/YYYY</li>
            <li>Time format should be HH:MM:SS or HH:MM</li>
            <li>Maximum file size: 10MB</li>
        </ul>
    </div>
</div>

<!-- Upload Form -->
<div class="upload-section">
    <div class="card">
        <div class="card-header">
            <h3><i class="fa fa-upload"></i> Upload Biometric Data</h3>
        </div>
        <div class="card-body">
            <form id="biometricUploadForm" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="uploadSite">Select Site: <span class="required">*</span></label>
                        <select id="uploadSite" name="site" class="form-control" required>
                            <option value="">Choose Site...</option>
                            <?php foreach($sites as $site): ?>
                            <option value="<?php echo $site['code']; ?>" data-series="<?php echo $site['series']; ?>">
                                <?php echo $site['name']; ?> (<?php echo $site['series']; ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="uploadDate">Date Range: <span class="required">*</span></label>
                        <div class="date-range">
                            <input type="date" id="uploadDateFrom" name="date_from" class="form-control" required>
                            <span class="date-separator">to</span>
                            <input type="date" id="uploadDateTo" name="date_to" class="form-control" required>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="biometricFile">Biometric File: <span class="required">*</span></label>
                    <div class="file-upload-area" id="fileUploadArea">
                        <input type="file" id="biometricFile" name="biometric_file" accept=".xlsx,.xls" required>
                        <div class="upload-placeholder">
                            <i class="fa fa-cloud-upload-alt"></i>
                            <p>Click to select file or drag and drop</p>
                            <small>Supported formats: .xlsx, .xls (Max size: 10MB)</small>
                        </div>
                        <div class="file-info" id="fileInfo" style="display: none;">
                            <div class="file-details">
                                <i class="fa fa-file-excel"></i>
                                <div class="file-text">
                                    <strong id="fileName"></strong>
                                    <span id="fileSize"></span>
                                </div>
                                <button type="button" class="btn btn-sm btn-danger" onclick="removeFile()">
                                    <i class="fa fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="uploadRemarks">Remarks:</label>
                    <textarea id="uploadRemarks" name="remarks" class="form-control" rows="3" placeholder="Optional notes about this upload..."></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-upload"></i> Upload & Process
                    </button>
                    <button type="button" class="btn btn-info" onclick="validateOnly()">
                        <i class="fa fa-check-circle"></i> Validate Only
                    </button>
                    <button type="reset" class="btn btn-secondary">
                        <i class="fa fa-refresh"></i> Reset
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Progress Section (initially hidden) -->
<div id="progressSection" class="progress-section" style="display: none;">
    <div class="card">
        <div class="card-header">
            <h3><i class="fa fa-cog fa-spin"></i> Processing Upload</h3>
        </div>
        <div class="card-body">
            <div class="progress-container">
                <div class="progress-bar">
                    <div class="progress-fill" id="progressFill" style="width: 0%;"></div>
                </div>
                <div class="progress-text">
                    <span id="progressText">Initializing...</span>
                    <span id="progressPercent">0%</span>
                </div>
            </div>
            <div class="processing-logs" id="processingLogs">
                <!-- Processing logs will be shown here -->
            </div>
        </div>
    </div>
</div>

<!-- Upload History -->
<div class="history-section">
    <div class="section-header">
        <h3><i class="fa fa-history"></i> Upload History</h3>
        <div class="section-actions">
            <button class="btn btn-sm btn-info" onclick="refreshHistory()">
                <i class="fa fa-refresh"></i> Refresh
            </button>
            <button class="btn btn-sm btn-success" onclick="downloadTemplate()">
                <i class="fa fa-download"></i> Download Template
            </button>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Site</th>
                    <th>Filename</th>
                    <th>Upload Date</th>
                    <th>Records</th>
                    <th>Processed</th>
                    <th>Errors</th>
                    <th>Status</th>
                    <th>Processed By</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($uploadHistory as $upload): ?>
                <tr>
                    <td>
                        <strong><?php echo $upload['site']; ?></strong>
                    </td>
                    <td>
                        <div class="file-info">
                            <i class="fa fa-file-excel text-success"></i>
                            <div>
                                <strong><?php echo $upload['filename']; ?></strong>
                                <small class="text-muted d-block"><?php echo $upload['file_size']; ?></small>
                            </div>
                        </div>
                    </td>
                    <td><?php echo date('M j, Y g:i A', strtotime($upload['upload_date'])); ?></td>
                    <td>
                        <span class="badge badge-info"><?php echo number_format($upload['records_count']); ?></span>
                    </td>
                    <td>
                        <span class="badge badge-success"><?php echo number_format($upload['processed_count']); ?></span>
                    </td>
                    <td>
                        <?php if($upload['errors_count'] > 0): ?>
                        <span class="badge badge-danger"><?php echo $upload['errors_count']; ?></span>
                        <?php else: ?>
                        <span class="badge badge-light">0</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="status-badge status-<?php echo $upload['status']; ?>">
                            <?php echo ucfirst($upload['status']); ?>
                            <?php if($upload['status'] == 'processing'): ?>
                            <i class="fa fa-spinner fa-spin ml-1"></i>
                            <?php endif; ?>
                        </span>
                    </td>
                    <td><?php echo $upload['processed_by']; ?></td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-xs btn-primary" onclick="viewUploadDetails(<?php echo $upload['id']; ?>)" title="View Details">
                                <i class="fa fa-eye"></i>
                            </button>
                            <?php if($upload['errors_count'] > 0): ?>
                            <button class="btn btn-xs btn-warning" onclick="viewErrors(<?php echo $upload['id']; ?>)" title="View Errors">
                                <i class="fa fa-exclamation-triangle"></i>
                            </button>
                            <?php endif; ?>
                            <button class="btn btn-xs btn-info" onclick="downloadFile(<?php echo $upload['id']; ?>)" title="Download">
                                <i class="fa fa-download"></i>
                            </button>
                            <?php if($upload['status'] == 'processing'): ?>
                            <button class="btn btn-xs btn-danger" onclick="cancelUpload(<?php echo $upload['id']; ?>)" title="Cancel">
                                <i class="fa fa-times"></i>
                            </button>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modals -->
<div id="uploadDetailsModal" class="modal">
    <div class="modal-content large">
        <div class="modal-header">
            <h4>Upload Details</h4>
            <span class="modal-close">&times;</span>
        </div>
        <div class="modal-body">
            <div id="uploadDetailsContent">
                <!-- Content loaded via JavaScript -->
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" data-modal-close>Close</button>
        </div>
    </div>
</div>

<div id="errorsModal" class="modal">
    <div class="modal-content large">
        <div class="modal-header">
            <h4>Upload Errors</h4>
            <span class="modal-close">&times;</span>
        </div>
        <div class="modal-body">
            <div id="errorsContent">
                <!-- Error content loaded via JavaScript -->
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-warning" onclick="downloadErrorReport()">Download Error Report</button>
            <button class="btn btn-secondary" data-modal-close>Close</button>
        </div>
    </div>
</div>

<script>
// File upload handling
document.getElementById('biometricFile').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        // Validate file
        if (!file.name.match(/\.(xlsx|xls)$/)) {
            alert('Please select a valid Excel file (.xlsx or .xls)');
            this.value = '';
            return;
        }
        
        if (file.size > 10 * 1024 * 1024) { // 10MB limit
            alert('File size exceeds 10MB limit');
            this.value = '';
            return;
        }
        
        // Show file info
        document.getElementById('fileName').textContent = file.name;
        document.getElementById('fileSize').textContent = formatFileSize(file.size);
        document.querySelector('.upload-placeholder').style.display = 'none';
        document.getElementById('fileInfo').style.display = 'block';
    }
});

// Drag and drop functionality
const fileUploadArea = document.getElementById('fileUploadArea');
fileUploadArea.addEventListener('dragover', function(e) {
    e.preventDefault();
    this.classList.add('drag-over');
});

fileUploadArea.addEventListener('dragleave', function(e) {
    e.preventDefault();
    this.classList.remove('drag-over');
});

fileUploadArea.addEventListener('drop', function(e) {
    e.preventDefault();
    this.classList.remove('drag-over');
    
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        document.getElementById('biometricFile').files = files;
        document.getElementById('biometricFile').dispatchEvent(new Event('change'));
    }
});

// Remove file
function removeFile() {
    document.getElementById('biometricFile').value = '';
    document.getElementById('fileInfo').style.display = 'none';
    document.querySelector('.upload-placeholder').style.display = 'block';
}

// Form submission
document.getElementById('biometricUploadForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (!validateForm()) {
        return;
    }
    
    startUpload();
});

function validateForm() {
    const site = document.getElementById('uploadSite').value;
    const dateFrom = document.getElementById('uploadDateFrom').value;
    const dateTo = document.getElementById('uploadDateTo').value;
    const file = document.getElementById('biometricFile').files[0];
    
    if (!site) {
        alert('Please select a site');
        return false;
    }
    
    if (!dateFrom || !dateTo) {
        alert('Please select date range');
        return false;
    }
    
    if (new Date(dateFrom) > new Date(dateTo)) {
        alert('Start date cannot be later than end date');
        return false;
    }
    
    if (!file) {
        alert('Please select a biometric file');
        return false;
    }
    
    return true;
}

function validateOnly() {
    if (!validateForm()) {
        return;
    }
    
    alert('File validation would be performed here');
    // Implement validation logic
}

function startUpload() {
    // Show progress section
    document.getElementById('progressSection').style.display = 'block';
    
    // Simulate upload progress
    let progress = 0;
    const interval = setInterval(() => {
        progress += Math.random() * 15;
        if (progress > 100) progress = 100;
        
        updateProgress(progress);
        
        if (progress >= 100) {
            clearInterval(interval);
            completeUpload();
        }
    }, 500);
}

function updateProgress(percent) {
    document.getElementById('progressFill').style.width = percent + '%';
    document.getElementById('progressPercent').textContent = Math.round(percent) + '%';
    
    // Update progress text based on percentage
    if (percent < 20) {
        document.getElementById('progressText').textContent = 'Uploading file...';
    } else if (percent < 50) {
        document.getElementById('progressText').textContent = 'Validating data...';
    } else if (percent < 80) {
        document.getElementById('progressText').textContent = 'Processing records...';
    } else if (percent < 100) {
        document.getElementById('progressText').textContent = 'Finalizing...';
    } else {
        document.getElementById('progressText').textContent = 'Complete!';
    }
}

function completeUpload() {
    alert('Biometric data uploaded and processed successfully!');
    document.getElementById('progressSection').style.display = 'none';
    document.getElementById('biometricUploadForm').reset();
    removeFile();
    refreshHistory();
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

function viewUploadDetails(uploadId) {
    document.getElementById('uploadDetailsModal').style.display = 'block';
    // Load upload details via AJAX
}

function viewErrors(uploadId) {
    document.getElementById('errorsModal').style.display = 'block';
    // Load error details via AJAX
}

function downloadFile(uploadId) {
    alert('Downloading file...');
    // Implement file download
}

function downloadTemplate() {
    alert('Downloading biometric template...');
    // Implement template download
}

function downloadErrorReport() {
    alert('Downloading error report...');
    // Implement error report download
}

function cancelUpload(uploadId) {
    if (confirm('Are you sure you want to cancel this upload?')) {
        alert('Upload cancelled');
        refreshHistory();
    }
}

function refreshHistory() {
    alert('Refreshing upload history...');
    location.reload();
}

// Modal close functionality
document.querySelectorAll('.modal-close, [data-modal-close]').forEach(element => {
    element.addEventListener('click', function() {
        document.querySelectorAll('.modal').forEach(modal => {
            modal.style.display = 'none';
        });
    });
});

// Auto-set date range to current date
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('uploadDateFrom').value = today;
    document.getElementById('uploadDateTo').value = today;
});
</script>

<?php include_once '../includes/footer.php'; ?>