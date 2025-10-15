<?php
require_once __DIR__ . '/shared/init.php';

// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect to admin dashboard if already logged in
if (isset($_SESSION['user_id'])) {
    $redirectUrl = (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin') ? '/admin/pages/dashboard.php' : '/employee/pages/dashboard.php';
    header('Location: ' . BASE_URL . $redirectUrl);
    exit;
}

// Simple development login: choose role and set session
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['admin_login'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_name'] = 'Admin';
        header('Location: admin/pages/dashboard.php');
        exit;
    }
    if (isset($_POST['employee_login'])) {
        $_SESSION['employee_logged_in'] = true;
        $_SESSION['employee_name'] = 'Employee';
        header('Location: employee/dashboard.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HRIS Login</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f5f6fa; margin:0; display:flex; align-items:center; justify-content:center; height:100vh; }
        .card { background:#fff; padding:24px; border-radius:8px; box-shadow:0 6px 24px rgba(0,0,0,.08); width:320px; }
        h1 { margin:0 0 16px; font-size:20px; }
        .field { margin-bottom:12px; }
        button { width:100%; padding:10px 14px; border:0; border-radius:6px; cursor:pointer; background:#2563eb; color:#fff; font-weight:600; }
        select, input { width:100%; padding:10px 12px; border:1px solid #d1d5db; border-radius:6px; }
        .hint { color:#6b7280; font-size:12px; margin-top:8px; }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="<?php echo htmlspecialchars(defined('BASE_URL') ? BASE_URL : '/', ENT_QUOTES); ?>admin/assets/images/favicon.ico">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>admin/assets/css/forms.css">
    </head>
<body>
    <div class="card">
        <h1>Sign in to HRIS</h1>
        <form method="post">
            <button type="submit" name="admin_login" class="btn btn-primary" style="width:100%;margin-bottom:12px;">Login as Admin</button>
            <button type="submit" name="employee_login" class="btn btn-secondary" style="width:100%;">Login as Employee</button>
        </form>
    </div>
</body>
</html>


