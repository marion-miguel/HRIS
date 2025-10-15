<?php
session_start();
if (empty($_SESSION['employee_logged_in'])) {
    header('Location: ../login.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Employee Dashboard</title>
    <link rel="stylesheet" href="../admin/assets/css/style.css">
</head>
<body>
    <div style="max-width:600px;margin:80px auto;padding:32px;border:1px solid #eee;border-radius:8px;">
        <h2>Welcome, <?php echo $_SESSION['employee_name']; ?></h2>
        <p>This is your employee dashboard.</p>
        <!-- Add employee widgets here -->
    </div>
</body>
</html>
