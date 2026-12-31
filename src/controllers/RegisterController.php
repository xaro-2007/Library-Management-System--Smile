<?php
// src/controllers/RegisterController.php
session_start();
require_once __DIR__ . '/../models/Connect.php';
require_once __DIR__ . '/../models/Member.php';

$page = '../views/auths/RegisterPage.php';

if (!isset($_POST['submit'])) {
    header("Location: $page");
    exit();
}

$fullname = trim($_POST['fullname'] ?? '');
$username = trim($_POST['username'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($fullname === '' || $username === '' || $email === '' || $password === '') {
    header("Location: $page?rf=empty");
    exit();
}

try {
    $member = new Member(connectDB());;

    if ($member->usernameOrEmailExists($username, $email)) {
        header("Location: $page?rf=exists");
        exit();
    }

if ($member->register($username, $fullname, $email, $password)) {
        header("Location: $page?rs=success");
    } else {
        header("Location: $page?rf=fail");
    }
} catch (mysqli_sql_exception $e) {
    die($e->getMessage()); // tạm để xem lỗi, chạy được thì đổi lại
}
exit();