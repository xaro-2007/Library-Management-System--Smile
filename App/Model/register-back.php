<?php
session_start();
error_reporting(E_ALL ^ E_DEPRECATED);
require_once '../../../App/Model/Connect.php';

if (isset($_POST['submit'])) {
    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);

    if ($fullname == '' || $username == '' || $password == '' || $email == '' || $address == '') {
        header('Location: register.php?rf=empty');
        exit();
    }

    $fullname = mysqli_real_escape_string($conn, $fullname);
    $username = mysqli_real_escape_string($conn, $username);
    $email = mysqli_real_escape_string($conn, $email);
    $address = mysqli_real_escape_string($conn, $address);
    $password = md5($password);

    $check = "SELECT id FROM users WHERE username = '$username' OR email = '$email'";
    $result = mysqli_query($conn, $check);

    if ($result && mysqli_num_rows($result) > 0) {
        header('Location: register.php?rf=exists');
        exit();
    }

    $sql = "INSERT INTO users (fullname, username, password, email, address, role)
            VALUES ('$fullname', '$username', '$password', '$email', '$address', 1)";
    $res = mysqli_query($conn, $sql);

    if ($res) {
        header('Location: login.php?rs=success');
        exit();
    } else {
        header('Location: register.php?rf=fail');
        exit();
    }
} else {
    header('Location: register.php');
    exit();
}