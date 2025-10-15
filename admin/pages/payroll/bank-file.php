<?php
// Payroll Management - BDO Bank File Generation
// File: admin/pages/payroll/bank-file.php

// Set page-specific variables
$pageTitle = 'BDO Bank File Generation';
$currentPage = 'payroll';
$pageCss = ['forms', 'tables', 'payroll'];
$pageJs = ['main', 'payroll'];

// Include shared configuration
require_once __DIR__ . '/../../../shared/config/config.php';
require_once __DIR__ . '/../../../shared/helpers/functions.php';

// Mock payroll batches ready for bank file generation
$payrollBatches = [
    [
        'id' => 1,
        'batch_name' => 'Period 2 - Dec 26 to Jan 10',
        'cut_off_date' => '2025-01-10',
        'payout_date' => '2025-01-15',
        'total_employees' => 847,
        'total_amount' => 16050000.00,
        'sites_count' => 38,
        'status' => 'approved',
        'created_date' => '2025-01-12 14:30:00'
    ],
    [
        'id' => 2,
        'batch_name' => '13th Month - South Batch',
        'cut_off_date' => '2024-12-31',
        'payout_date' => '2024-12-15',
        'total_employees' => 285,
        'total_amount' => 8450000.00,
        'sites_count' => 15,
        'status' => 'processed',
        'created_date' => '2024-12-14 16:45:00'
    ],
    [
        'id' => 3,
        'batch_name' => '13th Month - North + CAO Batch',
        'cut_off_date' => '2024-12-31',
        'payout_date' => '2024-12-20',
        'total_employees' => 562,
        'total_amount' => 18750000.00,
        'sites_count' => 23,
        'status' => 'generated',
        'created_date' => '2024-12-19 10:20:00'
    ]
];

// Mock employee bank account data for preview
$bankAccountSample = [
    [
        'employee_id' => '800001',
        'employee_name' => 'Juan Cruz',
        'site' => 'CAO',
        'account_number' => '123456789012',
        'account_type' => 'BDO Pay Card',
        'net_pay' => 33412.50,
        'company_code' => '800XXX'
    ],
    [
        'employee_id' => '200005',
        'employee_name' => 'Maria Santos',
        'site' => 'AMC NE',
        'account_number' => '234567890123',
        'account_type' => 'BDO Pay Card',
        'net_pay' => 27487.50,
        'company_code' => '200XXX'
    ],
    [
        'employee_id' => '300012',
        'employee_name' => 'Roberto Garcia',
        'site' => 'Wise Buy Lucena',
        'account_number' => '345678901234',
        'account_type' => 'Cash Card (Migrating)',
        'net_pay' => 23420.00,
        'company_code' => '300XXX'
    ]
];

// BDO file generation history
$fileHistory = [
    [
        'id' => 1,
        'file_name' => 'BDO_PAYROLL_20250115_BATCH001.txt',
        'batch_id' => 1,
        'generation_date' => '2025-01-12 15:45:00',
        'total_records' => 847,
        'total_amount' => 16050000.00,
        'status' => 'transmitted',
        'generated_by' => 'Admin User'
    ],
    [
        'id' => 2,
        'file_name' => 'BDO_13THMONTH_20241215_SOUTH.txt',
        'batch_id' => 2,
        'generation_date' => '2024-12-14 17:20:00',
        'total_records' => 285,
        'total_amount' => 8450000.00,
        'status' => 'processed',
        'generated_by' => 'Admin User'
    ]
];

// Form handling
$selectedBatch = $_POST['batch_id'] ?? '';
$action = $_POST['action'] ?? '';
$success = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'generate_file') {
    if (empty($selectedBatch)) {
        $errors[] = 'Please select a payroll batch to generate bank file';
    } else {
        // In real implementation, generate actual bank file
        $success = true;
    }
}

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
                <a href="index.php">Payroll</a>
                <span>/</span>
                <span>BDO Bank File</span>
            </nav>
            <h1 class="page-title">BDO Bank File Generation</h1>
            <p class="page-subtitle">Generate bank files for direct payroll deposit to employee BDO accounts</p>
        </div>
        <div class="page-actions">
            <button type="button" class="btn btn-success" onclick="showFileGenerationModal()">
                <i class="fas fa-file-export"></i>
                Generate New File
            </button>
            <button type="button" class="btn btn-outline" onclick="downloadTemplate()">
                <i class="fas fa-download"></i>
                Download Template
            </button>
        </div>
    </div>

    <!-- Success Message -->
    <?php if ($success): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        BDO bank file has been generated successfully and is ready for transmission.
        <button type="button" class="alert-close" onclick="this.parentElement.style.display='none'">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <?php endif; ?>

    <!-- Error Messages -->
    <?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <?php echo implode('<br>', $errors); ?>
        <button type="button" class="alert-close" onclick="this.parentElement.style.display='none'">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <?php endif; ?>

    <!-- BDO Integration Status -->
    <div class="integration-status">
        <div class="status-card active">
            <div class="status-icon">
                <i class="fas fa-university"></i>
            </div>
            <div class="status-content">
                <h3>BDO Integration Status</h3>
                <div class="status-details">
                    <div class="status-item">
                        <span class="status-label">Connection:</span>
                        <span class="status-value active">Active</span>
                    </div>
                    <div class="status-item">
                        <span class="status-label">Last Transmission:</span>
                        <span class="status-value">January 12, 2025 3:45 PM</span>
                    </div>
                    <div class="status-item">
                        <span class="status-label">File Format:</span>
                        <span class="status-value">BDO Standard Format v2.1</span>
                    </div>
                    <div class="status-item">
                        <span class="status-label">Pay Card Migration:</span>
                        <span class="status-value warning">In Progress (75% Complete)</span>
                    </div>
                </div>
            </div>
            <div class="status-actions">
                <button type="button" class="btn btn-sm btn-outline" onclick="testConnection()">
                    <i class="fas fa-satellite-dish"></i>
                    Test Connection
                </button>
            </div>
        </div>
    </div>

    <!-- Available Payroll Batches -->
    <div class="content-section">
        <div class="batches-section">
            <h3>Available Payroll Batches</h3>
            <p>Select approved payroll batches ready for bank file generation</p>
            
            <div class="batches-grid">
                <?php foreach ($payrollBatches as $batch): ?>
                <div class="batch-card <?php echo $batch['status']; ?>" data-batch-id="<?php echo $batch['id']; ?>">
                    <div class="batch-header">
                        <h4><?php echo htmlspecialchars($batch['batch_name']); ?></h4>
                        <span class="batch-status status-<?php echo $batch['status']; ?>">
                            <?php echo ucfirst($batch['status']); ?>
                        </span>
                    </div>
                    
                    <div class="batch-details">
                        <div class="detail-grid">
                            <div class="detail-item">
                                <i class="fas fa-calendar-alt"></i>
                                <span>Cut-off: <?php echo formatDate($batch['cut_off_date']); ?></span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-money-check"></i>
                                <span>Payout: <?php echo formatDate($batch['payout_date']); ?></span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-users"></i>
                                <span><?php echo number_format($batch['total_employees']); ?> employees</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-building"></i>
                                <span><?php echo $batch['sites_count']; ?> sites</span>
                            </div>
                        </div>
                        
                        <div class="batch-amount">
                            <div class="amount-label">Total Amount</div>
                            <div class="amount-value">₱<?php echo number_format($batch['total_amount']); ?></div>
                        </div>
                    </div>
                    
                    <div class="batch-actions">
                        <?php if ($batch['status'] === 'approved'): ?>
                        <button type="button" class="btn btn-primary" onclick="generateBankFile(<?php echo $batch['id']; ?>)">
                            <i class="fas fa-file-export"></i>
                            Generate File
                        </button>
                        <?php elseif ($batch['status'] === 'generated'): ?>
                        <button type="button" class="btn btn-success" onclick="downloadBankFile(<?php echo $batch['id']; ?>)">
                            <i class="fas fa-download"></i>
                            Download File
                        </button>
                        <button type="button" class="btn btn-outline" onclick="retransmitFile(<?php echo $batch['id']; ?>)">
                            <i class="fas fa-redo"></i>
                            Retransmit
                        </button>
                        <?php endif; ?>
                        
                        <button type="button" class="btn btn-outline" onclick="previewBatchData(<?php echo $batch['id']; ?>)">
                            <i class="fas fa-eye"></i>
                            Preview
                        </button>
                    </div>
                    
                    <div class="batch-meta">
                        <small>Created: <?php echo formatDateTime($batch['created_date']); ?></small>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Bank Account Data Preview -->
    <div class="content-section">
        <div class="table-container">
            <div class="table-header">
                <h3>Employee Bank Account Data Preview</h3>
                <p>Sample of employee bank account information for file generation</p>
                <div class="table-actions">
                    <div class="migration-status">
                        <span class="migration-info">
                            <i class="fas fa-info-circle"></i>
                            BDO Pay Card migration in progress - some accounts still using Cash Cards
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Site</th>
                            <th>Account Number</th>
                            <th>Account Type</th>
                            <th>Company Code</th>
                            <th>Net Pay</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bankAccountSample as $account): ?>
                        <tr>
                            <td>
                                <div class="employee-info">
                                    <div class="employee-avatar">
                                        <?php echo strtoupper(substr($account['employee_name'], 0, 2)); ?>
                                    </div>
                                    <div class="employee-details">
                                        <div class="employee-name"><?php echo htmlspecialchars($account['employee_name']); ?></div>
                                        <div class="employee-id"><?php echo htmlspecialchars($account['employee_id']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($account['site']); ?></td>
                            <td>
                                <div class="account-number">
                                    <?php echo htmlspecialchars($account['account_number']); ?>
                                </div>
                            </td>
                            <td>
                                <span class="account-type <?php echo strpos($account['account_type'], 'Migrating') !== false ? 'migrating' : 'active'; ?>">
                                    <?php echo htmlspecialchars($account['account_type']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="company-code"><?php echo htmlspecialchars($account['company_code']); ?></span>
                            </td>
                            <td>
                                <div class="net-pay-amount">₱<?php echo number_format($account['net_pay']); ?></div>
                            </td>
                            <td>
                                <span class="status-badge status-ready">Ready</span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- File Generation History -->
    <div class="content-section">
        <div class="table-container">
            <div class="table-header">
                <h3>Bank File Generation History</h3>
                <p>Previously generated BDO bank files</p>
                <div class="table-actions">
                    <button type="button" class="btn btn-sm btn-outline" onclick="exportHistory()">
                        <i class="fas fa-download"></i>
                        Export History
                    </button>
                </div>
            </div>
            
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>File Name</th>
                            <th>Generation Date</th>
                            <th>Records</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th>Generated By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($fileHistory as $file): ?>
                        <tr>
                            <td>
                                <div class="file-name"><?php echo htmlspecialchars($file['file_name']); ?></div>
                            </td>
                            <td><?php echo formatDateTime($file['generation_date']); ?></td>
                            <td><?php echo number_format($file['total_records']); ?></td>
                            <td>₱<?php echo number_format($file['total_amount']); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $file['status']; ?>">
                                    <?php echo ucfirst($file['status']); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($file['generated_by']); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <button type="button" 
                                            class="btn btn-sm btn-outline" 
                                            onclick="downloadHistoryFile(<?php echo $file['id']; ?>)"
                                            title="Download File">
                                        <i class="fas fa-download"></i>
                                    </button>
                                    <button type="button" 
                                            class="btn btn-sm btn-primary" 
                                            onclick="viewFileDetails(<?php echo $file['id']; ?>)"
                                            title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- BDO File Format Information -->
    <div class="content-section">
        <div class="file-format-info">
            <h3>BDO File Format Specifications</h3>
            <div class="format-grid">
                <div class="format-card">
                    <h4><i class="fas fa-file-alt"></i> File Structure</h4>
                    <ul>
                        <li><strong>Header Record:</strong> Company information and batch details</li>
                        <li><strong>Detail Records:</strong> Individual employee payment records</li>
                        <li><strong>Trailer Record:</strong> Summary totals and record counts</li>
                        <li><strong>File Format:</strong> Fixed-width text file (.txt)</li>
                    </ul>
                </div>
                
                <div class="format-card">
                    <h4><i class="fas fa-list"></i> Required Fields</h4>
                    <ul>
                        <li><strong>Employee Account Number:</strong> 12-digit BDO account</li>
                        <li><strong>Company Code:</strong> Site-specific identifier (e.g., 800XXX)</li>
                        <li><strong>Payment Amount:</strong> Net pay amount in Philippine Pesos</li>
                        <li><strong>Payroll Cut-off Date:</strong> Period covered by payroll</li>
                    </ul>
                </div>
                
                <div class="format-card">
                    <h4><i class="fas fa-shield-alt"></i> Security Features</h4>
                    <ul>
                        <li><strong>Encryption:</strong> 256-bit AES encryption for transmission</li>
                        <li><strong>Digital Signature:</strong> File integrity verification</li>
                        <li><strong>Access Control:</strong> Authorized personnel only</li>
                        <li><strong>Audit Trail:</strong> Complete generation and transmission log</li>
                    </ul>
                </div>
                
                <div class="format-card">
                    <h4><i class="fas fa-clock"></i> Processing Timeline</h4>
                    <ul>
                        <li><strong>File Generation:</strong> Same day as payroll approval</li>
                        <li><strong>BDO Processing:</strong> 1-2 business days</li>
                        <li><strong>Fund Transfer:</strong> Next business day after processing</li>
                        <li><strong>Employee Access:</strong> Available on scheduled payout date</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bank File Generation Modal -->
<div id="bankFileModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Generate BDO Bank File</h3>
            <button type="button" class="modal-close" onclick="closeModal('bankFileModal')">&times;</button>
        </div>
        <form method="POST" id="bankFileForm">
            <input type="hidden" name="action" value="generate_file">
            <div class="modal-body">
                <div class="form-section">
                    <h4>Select Payroll Batch</h4>
                    <div class="batch-selection">
                        <?php foreach ($payrollBatches as $batch): ?>
                        <?php if ($batch['status'] === 'approved'): ?>
                        <label class="batch-option">
                            <input type="radio" name="batch_id" value="<?php echo $batch['id']; ?>" required>
                            <div class="batch-card-small">
                                <div class="batch-name"><?php echo htmlspecialchars($batch['batch_name']); ?></div>
                                <div class="batch-details-small">
                                    <span><?php echo number_format($batch['total_employees']); ?> employees</span>
                                    <span>₱<?php echo number_format($batch['total_amount']); ?></span>
                                </div>
                                <div class="batch-date">Payout: <?php echo formatDate($batch['payout_date']); ?></div>
                            </div>
                        </label>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="form-section">
                    <h4>Generation Options</h4>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="include_header" value="1" checked>
                                Include header record
                            </label>
                        </div>
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="include_trailer" value="1" checked>
                                Include trailer record
                            </label>
                        </div>
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="encrypt_file" value="1" checked>
                                Encrypt file for transmission
                            </label>
                        </div>
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="auto_transmit" value="1">
                                Automatically transmit to BDO
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="generation-summary" id="generationSummary" style="display: none;">
                    <!-- Summary will be populated by JavaScript -->
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-file-export"></i>
                    Generate Bank File
                </button>
                <button type="button" class="btn btn-outline" onclick="closeModal('bankFileModal')">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Batch Preview Modal -->
<div id="batchPreviewModal" class="modal modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Payroll Batch Preview</h3>
            <button type="button" class="modal-close" onclick="closeModal('batchPreviewModal')">&times;</button>
        </div>
        <div class="modal-body" id="batchPreviewContent">
            <!-- Content will be loaded by JavaScript -->
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeModal('batchPreviewModal')">
                Close
            </button>
        </div>
    </div>
</div>

<script>
// BDO bank file generation JavaScript
const payrollBatchesData = <?php echo json_encode($payrollBatches); ?>;

document.addEventListener('DOMContentLoaded', function() {
    initializeBankFileGeneration();
});

function initializeBankFileGeneration() {
    // Initialize batch selection in modal
    const batchRadios = document.querySelectorAll('input[name="batch_id"]');
    batchRadios.forEach(radio => {
        radio.addEventListener('change', updateGenerationSummary);
    });
}

function showFileGenerationModal() {
    document.getElementById('bankFileModal').style.display = 'flex';
}

function generateBankFile(batchId) {
    const batch = payrollBatchesData.find(b => b.id === batchId);
    if (!batch) return;
    
    if (confirm(`Generate BDO bank file for ${batch.batch_name}?\n\nThis will create a file for ${batch.total_employees} employees with total amount of ₱${batch.total_amount.toLocaleString()}.`)) {
        // In real implementation, generate actual bank file
        alert('Bank file generation started...');
        
        // Update UI to show generated status
        const batchCard = document.querySelector(`[data-batch-id="${batchId}"]`);
        const statusBadge = batchCard.querySelector('.batch-status');
        statusBadge.textContent = 'Generated';
        statusBadge.className = 'batch-status status-generated';
        
        // Update action buttons
        const actionsDiv = batchCard.querySelector('.batch-actions');
        actionsDiv.innerHTML = `
            <button type="button" class="btn btn-success" onclick="downloadBankFile(${batchId})">
                <i class="fas fa-download"></i>
                Download File
            </button>
            <button type="button" class="btn btn-outline" onclick="retransmitFile(${batchId})">
                <i class="fas fa-redo"></i>
                Retransmit
            </button>
            <button type="button" class="btn btn-outline" onclick="previewBatchData(${batchId})">
                <i class="fas fa-eye"></i>
                Preview
            </button>
        `;
    }
}

function downloadBankFile(batchId) {
    // In real implementation, download the generated bank file
    alert(`Downloading bank file for batch ${batchId}...`);
}

function retransmitFile(batchId) {
    if (confirm('Retransmit bank file to BDO? This will send the file again through the secure channel.')) {
        alert(`Retransmitting bank file for batch ${batchId}...`);
    }
}

function previewBatchData(batchId) {
    const batch = payrollBatchesData.find(b => b.id === batchId);
    if (!batch) return;
    
    // Load batch preview
    document.getElementById('batchPreviewContent').innerHTML = `
        <div class="loading-placeholder">
            <i class="fas fa-spinner fa-spin"></i>
            <p>Loading batch data preview...</p>
        </div>
    `;
    
    document.getElementById('batchPreviewModal').style.display = 'flex';
    
    // Mock data load
    setTimeout(() => {
        document.getElementById('batchPreviewContent').innerHTML = `
            <div class="batch-preview-content">
                <div class="preview-header">
                    <h4>${batch.batch_name}</h4>
                    <div class="preview-summary">
                        <div class="summary-item">
                            <span>Total Employees:</span>
                            <span>${batch.total_employees.toLocaleString()}</span>
                        </div>
                        <div class="summary-item">
                            <span>Total Amount:</span>
                            <span>₱${batch.total_amount.toLocaleString()}</span>
                        </div>
                        <div class="summary-item">
                            <span>Sites Covered:</span>
                            <span>${batch.sites_count}</span>
                        </div>
                    </div>
                </div>
                
                <div class="preview-breakdown">
                    <h5>Sample Records</h5>
                    <div class="preview-table-container">
                        <table class="preview-table">
                            <thead>
                                <tr>
                                    <th>Account Number</th>
                                    <th>Company Code</th>
                                    <th>Amount</th>
                                    <th>Employee Name</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>123456789012</td>
                                    <td>800XXX</td>
                                    <td>₱33,412.50</td>
                                    <td>Juan Cruz</td>
                                </tr>
                                <tr>
                                    <td>234567890123</td>
                                    <td>200XXX</td>
                                    <td>₱27,487.50</td>
                                    <td>Maria Santos</td>
                                </tr>
                                <tr>
                                    <td>345678901234</td>
                                    <td>300XXX</td>
                                    <td>₱23,420.00</td>
                                    <td>Roberto Garcia</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="file-specifications">
                    <h5>Generated File Specifications</h5>
                    <div class="spec-grid">
                        <div class="spec-item">
                            <span>Header Records:</span>
                            <span>1</span>
                        </div>
                        <div class="spec-item">
                            <span>Detail Records:</span>
                            <span>${batch.total_employees.toLocaleString()}</span>
                        </div>
                        <div class="spec-item">
                            <span>Trailer Records:</span>
                            <span>1</span>
                        </div>
                        <div class="spec-item">
                            <span>Total File Size:</span>
                            <span>~${Math.round(batch.total_employees * 0.2)}KB</span>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }, 1500);
}

function updateGenerationSummary() {
    const selectedBatch = document.querySelector('input[name="batch_id"]:checked');
    if (!selectedBatch) return;
    
    const batchId = parseInt(selectedBatch.value);
    const batch = payrollBatchesData.find(b => b.id === batchId);
    if (!batch) return;
    
    const summaryDiv = document.getElementById('generationSummary');
    summaryDiv.innerHTML = `
        <h4>Generation Summary</h4>
        <div class="summary-details">
            <div class="summary-row">
                <span>Selected Batch:</span>
                <span>${batch.batch_name}</span>
            </div>
            <div class="summary-row">
                <span>Total Records:</span>
                <span>${batch.total_employees.toLocaleString()}</span>
            </div>
            <div class="summary-row">
                <span>Total Amount:</span>
                <span>₱${batch.total_amount.toLocaleString()}</span>
            </div>
            <div class="summary-row">
                <span>Estimated File Size:</span>
                <span>~${Math.round(batch.total_employees * 0.2)}KB</span>
            </div>
            <div class="summary-row">
                <span>Payout Date:</span>
                <span>${formatDate(batch.payout_date)}</span>
            </div>
        </div>
    `;
    summaryDiv.style.display = 'block';
}

function testConnection() {
    // Test BDO connection
    alert('Testing BDO connection...\n\nConnection Status: SUCCESS\nLatency: 45ms\nLast Test: Just now');
}

function downloadTemplate() {
    // Download BDO file template
    alert('Downloading BDO file format template...');
}

function downloadHistoryFile(fileId) {
    // Download historical bank file
    alert(`Downloading bank file with ID: ${fileId}`);
}

function viewFileDetails(fileId) {
    // View detailed file information
    alert(`View details for file ID: ${fileId}`);
}

function exportHistory() {
    // Export file generation history
    alert('Exporting bank file generation history...');
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

function formatDateTime(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Form submission
document.getElementById('bankFileForm').addEventListener('submit', function(e) {
    const selectedBatch = document.querySelector('input[name="batch_id"]:checked');
    if (!selectedBatch) {
        e.preventDefault();
        alert('Please select a payroll batch to generate bank file');
        return;
    }
    
    const batchId = parseInt(selectedBatch.value);
    const batch = payrollBatchesData.find(b => b.id === batchId);
    
    if (!confirm(`Generate BDO bank file for ${batch.batch_name}?\n\nTotal Amount: ₱${batch.total_amount.toLocaleString()}\nEmployees: ${batch.total_employees.toLocaleString()}`)) {
        e.preventDefault();
    }
});
</script>

<?php include '../../includes/footer.php'; ?>