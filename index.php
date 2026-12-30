<?php
session_start();

// Chỉ để chạy thử, xóa khi đã có đăng nhập
$_SESSION['role'] = 'Admin';

switch ($_GET['action'] ?? 'member_list') {
    case 'member_create':
        require_once __DIR__ . '/src/controllers/MemberController.php';
        (new MemberController())->create();
        break;
    case 'member_list':
        require __DIR__ . '/src/views/member_management/ViewMemberList.php';
        break;
    default:
        http_response_code(404);
        echo 'Không tìm thấy trang.';
}