<?php
session_start();
require_once __DIR__ . '/../Models/Connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['submit'])) {
    header('Location: ../Views/Register.php');
    exit();
}

$fullname = trim((string) ($_POST['fullname'] ?? ''));
$username = trim((string) ($_POST['username'] ?? ''));
$password = (string) ($_POST['password'] ?? '');
$email = trim((string) ($_POST['email'] ?? ''));
$address = trim((string) ($_POST['address'] ?? ''));

if ($fullname === '' || $username === '' || $password === '' || $email === '' || $address === '') {
    header('Location: ../Views/Register.php?rf=empty');
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ../Views/Register.php?rf=fail');
    exit();
}

$stmt = $conn->prepare(
    "INSERT INTO User (userName, fullName, roleID, email, password, address)
     SELECT ?, ?, roleID, ?, ?, ? FROM Role WHERE roleName = 'Member'"
);
$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$stmt->bind_param('sssss', $username, $fullname, $email, $passwordHash, $address);

try {
    $stmt->execute();

    if ($stmt->affected_rows !== 1) {
        header('Location: ../Views/Register.php?rf=fail');
        exit();
    }

    header('Location: ../Views/Register.php?rs=success');
    exit();
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() === 1062) {
        header('Location: ../Views/Register.php?rf=exists');
        exit();
    }

    throw $e;
} finally {
    $stmt->close();
    $conn->close();
}