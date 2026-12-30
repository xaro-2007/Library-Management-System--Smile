<?php

session_start();

// Chỉ để chạy thử, xóa khi đã có đăng nhập
$_SESSION['role'] ??= 'Admin';
$_SESSION['roleID'] ??= 'Admin';

$root = dirname(__DIR__);

require_once $root . '/config/Database.php';
require_once $root . '/config/Router.php';

Router::dispatch();
