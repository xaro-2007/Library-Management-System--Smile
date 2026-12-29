<?php

require_once __DIR__ . '/../Model/Member.php';

class MemberController
{
    private $memberModel;

    public function __construct()
    {
        $this->memberModel = new Member();
    }

    public function create()
    {
        require __DIR__ . '/../View/CreateMember.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectToForm();
        }

        $fullName = trim($_POST['full_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $passwordConfirmation = $_POST['password_confirmation'] ?? '';

        if ($fullName === '' || $phone === '' || $email === '' || $password === '') {
            $_SESSION['error'] = "Vui lòng nhập đầy đủ thông tin.";
            $this->redirectToForm();
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = "Email không hợp lệ.";
            $this->redirectToForm();
        }

        if (!preg_match('/^[0-9]{10,15}$/', $phone)) {
            $_SESSION['error'] = "Số điện thoại không hợp lệ.";
            $this->redirectToForm();
        }

        if (strlen($fullName) > 150 || strlen($email) > 150) {
            $_SESSION['error'] = "Họ tên hoặc email vượt quá độ dài cho phép.";
            $this->redirectToForm();
        }

        if (strlen($password) < 8) {
            $_SESSION['error'] = "Mật khẩu phải có ít nhất 8 ký tự.";
            $this->redirectToForm();
        }

        if ($password !== $passwordConfirmation) {
            $_SESSION['error'] = "Mật khẩu xác nhận không khớp.";
            $this->redirectToForm();
        }

        try {
            if ($this->memberModel->checkExists($email, $phone)) {
                $_SESSION['error'] = "Email hoặc số điện thoại đã tồn tại.";
                $this->redirectToForm();
            }

            $created = $this->memberModel->create([
                'full_name' => $fullName,
                'phone' => $phone,
                'email' => $email,
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ]);

            if (!$created) {
                throw new RuntimeException('Member record was not inserted.');
            }

            $_SESSION['success'] = "Đăng ký tài khoản Member thành công!";
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $_SESSION['error'] = "Không thể lưu tài khoản. Vui lòng kiểm tra database và thử lại.";
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            $_SESSION['error'] = "Không thể tạo tài khoản Member.";
        }

        $this->redirectToForm();
    }

    private function redirectToForm()
    {
        header('Location: ' . ($_SERVER['SCRIPT_NAME'] ?? '/createmember.php'));
        exit;
    }
}