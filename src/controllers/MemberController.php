<?php
require_once __DIR__ . '/../models/Connect.php';
require_once __DIR__ . '/../models/Member.php';

class MemberController
{
    public function create(): void
    {
        if (($_SESSION['roleID'] ?? '') !== 'Admin') {
            http_response_code(403);
            exit('Bạn không có quyền thực hiện chức năng này.');
        }
        $_SESSION['csrf'] ??= bin2hex(random_bytes(32));

        $old = ['fullName' => '', 'phoneNumber' => '', 'email' => ''];
        $errors = [];
        // Kết quả chỉ hiển thị đúng một lần
        $success = $_SESSION['new_member'] ?? null;
        unset($_SESSION['new_member']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) {
                http_response_code(400);
                exit('Phiên làm việc không hợp lệ, hãy tải lại trang.');
            }
            foreach ($old as $key => $_) {
                $old[$key] = trim((string) ($_POST[$key] ?? ''));
            }
            $phone = preg_replace('/[\s.\-]/', '', $old['phoneNumber']);

            if ($old['fullName'] === '' || mb_strlen($old['fullName']) > 100) {
                $errors['fullName'] = 'Nhập họ tên, tối đa 100 ký tự.';
            }
            if (!preg_match('/^0\d{9}$/', $phone)) {
                $errors['phoneNumber'] = 'Số điện thoại gồm 10 chữ số, bắt đầu bằng 0.';
            }
            if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Email không đúng định dạng.';
            }

            if (!$errors) {
                try {
                    $member = new Member(connectDB());
                    if ($member->exists('phoneNumber', $phone)) {
                        $errors['phoneNumber'] = 'Số điện thoại này đã được đăng ký.';
                    }
                    if ($member->exists('email', $old['email'])) {
                        $errors['email'] = 'Email này đã được đăng ký.';
                    }
                    if (!$errors) {
                        $password = bin2hex(random_bytes(4));
                        $code = $member->create($old['fullName'], $phone, $old['email'], $password);
                        $_SESSION['new_member'] = ['code' => $code, 'password' => $password];
                        header('Location: ?action=member_create');
                        exit;
                    }
                } catch (Throwable $e) {
                    error_log($e->getMessage());
                    $errors['form'] = $e->getMessage();
                }
            }
        }

        require __DIR__ . '/../views/member_management/CreateMember.php';
    }
}