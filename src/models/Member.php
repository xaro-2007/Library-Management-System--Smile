<?php
class Member
{
    public function __construct(private mysqli $db) {}

    public function exists(string $column, string $value): bool
    {
        // Chỉ cho phép 2 cột này để tránh chèn SQL qua tên cột
        if (!in_array($column, ['email', 'phone'], true)) {
            throw new InvalidArgumentException('Cột không hợp lệ');
        }
        $stmt = $this->db->prepare("SELECT 1 FROM `User` WHERE $column = ? LIMIT 1");
        $stmt->bind_param('s', $value);
        $stmt->execute();
        return (bool) $stmt->get_result()->fetch_row();
    }

    /** Tạo độc giả, trả về mã dạng DG-0625 */
    public function create(string $name, string $phone, string $email, string $password): string
    {
        $role = $this->db->query("SELECT role_id FROM `Role` WHERE role_name = 'Member'")->fetch_assoc();
        if (!$role) {
            throw new RuntimeException('Chưa có role Member trong bảng Role');
        }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $temp = 'tmp_' . bin2hex(random_bytes(8));

        $this->db->begin_transaction();
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO `User` (role_id, username, password, full_name, phone, email)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt->bind_param('isssss', $role['role_id'], $temp, $hash, $name, $phone, $email);
            $stmt->execute();

            $id = $this->db->insert_id;
            $code = sprintf('DG-%04d', $id);
            $stmt = $this->db->prepare('UPDATE `User` SET username = ? WHERE user_id = ?');
            $stmt->bind_param('si', $code, $id);
            $stmt->execute();

            $this->db->commit();
            return $code;
        } catch (Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }
}