<?php
// src/controllers/LoginController.php
session_start();
require_once __DIR__ . '/../models/Connect.php';
require_once __DIR__ . '/../models/Member.php';

$page = '../views/auths/LoginPage.php';

if (!isset($_POST['submit'])) {
    header("Location: $page");
    exit();
}

$login    = trim($_POST['username_or_email'] ?? '');
$password = $_POST['password'] ?? '';

if ($login === '' || $password === '') {
    header("Location: $page?error=empty");
    exit();
}

$member = new Member(connectDB());
$user = $member->findByLogin($login);

// So mật khẩu nhập vào với chuỗi đã mã hóa lúc đăng ký
if (!$user || $user['status'] !== 'active' || !password_verify($password, $user['password'])) {
    header("Location: $page?error=wrong");
    exit();
}

session_regenerate_id(true);
$_SESSION['userID']   = $user['userID'];
$_SESSION['userName'] = $user['userName'];
$_SESSION['fullName'] = $user['fullName'];
$_SESSION['roleID']   = $user['roleID'];
$_SESSION['role']     = strtolower($user['roleName']); // 'admin' hoặc 'member'

// Cả admin và member về trang chủ; index.php dựa vào $_SESSION['role'] để hiện menu
header('Location: ../../index.php');
exit();
