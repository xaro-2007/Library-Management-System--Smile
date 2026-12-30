<?php
require_once __DIR__ . '/../Models/Member.php';

class MemberController
{
    private Member $members;

    public function __construct()
    {
        // Khi đã có chức năng đăng nhập, bỏ comment để chỉ Admin truy cập được
        // if (($_SESSION['role'] ?? '') !== 'admin') { http_response_code(403); exit('Không có quyền truy cập'); }

        require __DIR__ . '/../Models/Connect.php';
        $this->members = new Member($conn);
        $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    // Hiển thị form đăng ký
    public function create(array $old = [], array $errors = []): void
    {
        $success = $_SESSION['success'] ?? null;
        unset($_SESSION['success']);
        require __DIR__ . '/../Views/Admin/Members/Create.php';
    }

    // Xử lý khi bấm "Đăng ký thành viên"
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST'
            || !hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) {
            http_response_code(400);
            exit('Yêu cầu không hợp lệ, hãy tải lại trang.');
        }

        $old = [
            'full_name' => trim((string) ($_POST['full_name'] ?? '')),
            'phone'     => trim((string) ($_POST['phone'] ?? '')),
            'email'     => trim((string) ($_POST['email'] ?? '')),
        ];
        $errors = $this->validate($old);

        if (!$errors) {
            $password = bin2hex(random_bytes(4)); // mật khẩu tạm
            try {
                $this->members->create($old['full_name'], $old['phone'], $old['email'], $password);
                $_SESSION['success'] = "Đã đăng ký {$old['full_name']}. Mật khẩu tạm: $password";
                header('Location: index.php?action=create');
                exit;
            } catch (mysqli_sql_exception $e) {
                if ($e->getCode() !== 1062) throw $e; // 1062: trùng dữ liệu UNIQUE
                $errors['email'] = 'Số điện thoại hoặc email vừa được đăng ký.';
            }
        }

        $this->create($old, $errors);
    }

    // Kiểm tra dữ liệu nhập
    private function validate(array $data): array
    {
        $errors = [];

        if ($data['full_name'] === '' || mb_strlen($data['full_name']) > 100) {
            $errors['full_name'] = 'Nhập họ và tên (tối đa 100 ký tự).';
        }

        if (!preg_match('/^0\d{9}$/', $data['phone'])) {
            $errors['phone'] = 'Số điện thoại gồm 10 chữ số, bắt đầu bằng 0.';
        } elseif ($this->members->exists('phone', $data['phone'])) {
            $errors['phone'] = 'Số điện thoại đã được đăng ký.';
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || strlen($data['email']) > 150) {
            $errors['email'] = 'Email không hợp lệ.';
        } elseif ($this->members->exists('email', $data['email'])) {
            $errors['email'] = 'Email đã được đăng ký.';
        }

        return $errors;
    }
}