<?php
// admin/action.php
session_start();
require_once '../config/database.php';

$action = $_GET['act'] ?? '';

if ($action === 'login') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['full_name'];
        header("Location: dashboard.php");
    } else {
        header("Location: login.php?error=1");
    }
} elseif ($action === 'logout') {
    session_destroy();
    header("Location: login.php");
} else {
    header("Location: login.php");
}
?>