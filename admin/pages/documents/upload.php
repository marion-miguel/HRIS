<?php
/**
 * Document Upload Handler
 * 
 * Processes document uploads for both general documents and HR documents
 * Handles file validation, storage, and database recording
 * 
 * @package HRIS
 * @subpackage Documents
 */

// Set page title and current menu item
$pageTitle = "Document Upload";
$currentPage = "documents";

// Include required files
require_once "includes/config.php";
require_once "includes/auth.php";
require_once "includes/functions.php";

// Only authorized users can upload documents
if (!hasPermission('upload_documents')) {
    header("Location: " . BASE_URL . "access-denied.php");
    exit();
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Redirect to document list if accessed directly
    header("Location: " . BASE_URL . "pages/documents/index.php");
    exit();
}

// Define allowed file types and max file size
$allowedExtensions = ['pdf', 'docx', 'xlsx', 'pptx', 'txt', 'jpg', 'png', 'gif'];
$maxFileSize = 20 * 1024 * 1024; // 20MB

// Get the document type (general or HR)
$documentType = isset($_POST['document_type']) ? $_POST['document_type'] : 'general';

// Get redirect URL based on document type
$redirectUrl = ($documentType === 'hr') 
    ? BASE_URL . "pages/documents/hr-vault.php" 
    : BASE_URL . "pages/documents/index.php";

// Add folder ID to redirect URL if provided
if (isset($_POST['folder_id'])) {
    $redirectUrl .= "?folder_id=" . $_POST['folder_id'];
}

// Check if file was uploaded
if (!isset($_FILES['document_file']) || $_FILES['document_file']['error'] !== UPLOAD_ERR_OK) {
    // Handle file upload error
    $errorMessage = "Error uploading file. ";
    
    // Get specific error message
    switch ($_FILES['document_file']['error']) {
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            $errorMessage .= "File size exceeds the maximum allowed size.";
            break;
        case UPLOAD_ERR_PARTIAL:
            $errorMessage .= "The file was only partially uploaded.";
            break;
        case UPLOAD_ERR_NO_FILE:
            $errorMessage .= "No file was uploaded.";
            break;
        case UPLOAD_ERR_NO_TMP_DIR:
            $errorMessage .= "Missing a temporary folder.";
            break;
        case UPLOAD_ERR_CANT_WRITE:
            $errorMessage .= "Failed to write file to disk.";
            break;
        case UPLOAD_ERR_EXTENSION:
            $errorMessage .= "File upload stopped by extension.";
            break;
        default:
            $errorMessage .= "Unknown upload error.";
    }
    
    // Set error message in session and redirect
    $_SESSION['error_message'] = $errorMessage;
    header("Location: " . $redirectUrl);
    exit();
}

// Get file information
$fileName = $_FILES['document_file']['name'];
$fileSize = $_FILES['document_file']['size'];
$fileTmpPath = $_FILES['document_file']['tmp_name'];
$fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

// Validate file size
if ($fileSize > $maxFileSize) {
    $_SESSION['error_message'] = "File size exceeds the maximum allowed size of 20MB.";
    header("Location: " . $redirectUrl);
    exit();
}

// Validate file extension
if (!in_array($fileExtension, $allowedExtensions)) {
    $_SESSION['error_message'] = "Invalid file type. Allowed types: " . implode(', ', $allowedExtensions);
    header("Location: " . $redirectUrl);
    exit();
}

// Generate unique filename to prevent overwriting
$newFileName = uniqid('doc_') . '_' . date('Ymd') . '.' . $fileExtension;

// Set upload directory based on document type
$uploadDir = ($documentType === 'hr') 
    ? "uploads/hr_documents/" 
    : "uploads/documents/";

// Create category subdirectory if it doesn't exist
if (isset($_POST['document_category']) && !empty($_POST['document_category'])) {
    $categoryDir = $uploadDir . $_POST['document_category'] . '/';
    if (!is_dir($categoryDir)) {
        mkdir($categoryDir, 0755, true);
    }
    $uploadDir = $categoryDir;
}

// If this is an employee document, add employee directory
if (isset($_POST['document_employee']) && !empty($_POST['document_employee'])) {
    $employeeDir = $uploadDir . $_POST['document_employee'] . '/';
    if (!is_dir($employeeDir)) {
        mkdir($employeeDir, 0755, true);
    }
    $uploadDir = $employeeDir;
}

// Create final upload path
$uploadFilePath = $uploadDir . $newFileName;

// Move uploaded file to destination
if (!move_uploaded_file($fileTmpPath, $uploadFilePath)) {
    $_SESSION['error_message'] = "Error saving the uploaded file. Please try again.";
    header("Location: " . $redirectUrl);
    exit();
}

// Prepare document data for database
$documentData = [
    'name' => isset($_POST['document_name']) ? $_POST['document_name'] : pathinfo($fileName, PATHINFO_FILENAME),
    'file_path' => $uploadFilePath,
    'file_name' => $newFileName,
    'original_name' => $fileName,
    'file_size' => $fileSize,
    'file_type' => $fileExtension,
    'category' => isset($_POST['document_category']) ? $_POST['document_category'] : '',
    'description' => isset($_POST['document_description']) ? $_POST['document_description'] : '',
    'uploaded_by' => $_SESSION['user_id'],
    'upload_date' => date('Y-m-d H:i:s'),
    'parent_folder' => isset($_POST['folder_id']) ? $_POST['folder_id'] : null
];

// Add HR-specific data
if ($documentType === 'hr') {
    $documentData['confidentiality'] = isset($_POST['document_confidentiality']) ? $_POST['document_confidentiality'] : 'restricted';
    $documentData['employee_id'] = isset($_POST['document_employee']) ? $_POST['document_employee'] : null;
}

// In a real app, save document data to database
// For demonstration, we'll just set a success message

// Log the document upload in the audit trail
$auditData = [
    'user_id' => $_SESSION['user_id'],
    'user_name' => $_SESSION['user_name'],
    'action' => 'upload',
    'document_id' => 0, // This would be the actual document ID after database insertion
    'document_name' => $documentData['name'],
    'timestamp' => date('Y-m-d H:i:s'),
    'ip_address' => $_SERVER['REMOTE_ADDR'],
    'details' => 'Document uploaded: ' . $documentData['name'] . ' (' . formatFileSize($fileSize) . ')'
];

// In a real app, save audit data to database
// For demonstration, we'll just proceed to success message

// Set success message and redirect
$_SESSION['success_message'] = "Document uploaded successfully.";
header("Location: " . $redirectUrl);
exit();

/**
 * Format file size in human-readable format
 * 
 * @param int $bytes File size in bytes
 * @return string Formatted file size
 */
function formatFileSize($bytes) {
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' bytes';
    }
}
?>

<!-- This page should never be displayed directly -->
<div class="container mt-5">
    <div class="alert alert-info">
        <h4>Processing Document Upload...</h4>
        <p>Please wait while your document is being processed.</p>
        <p>If you are not redirected, please <a href="<?php echo $redirectUrl; ?>">click here</a> to return to the document list.</p>
    </div>
</div>

<script>
// Automatically redirect after 5 seconds
setTimeout(function() {
    window.location.href = "<?php echo $redirectUrl; ?>";
}, 5000);
</script>