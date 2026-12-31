<?php
session_start();

// Chỉ để chạy thử, xóa khi đã có đăng nhập
$_SESSION['role'] = 'Admin';
$_SESSION['roleID'] = 'Admin';

if (!isset($_GET['action'])) {
    header('Location: public/Index.php');
    exit;
}

switch ($_GET['action']) {
    case 'member_create':
        require_once __DIR__ . '/src/controllers/MemberController.php';
        (new MemberController())->create();
        break;
    case 'member_list':
        require_once __DIR__ . '/src/controllers/MemberController.php';
        (new MemberController())->index();
        break;
    default:
        http_response_code(404);
        echo 'Không tìm thấy trang.';
}
