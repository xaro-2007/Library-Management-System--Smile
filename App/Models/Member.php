<?php
class Member
{
    public function __construct(private mysqli $conn) {}

    public function exists(string $column, string $value): bool
    {
        $column = $column === 'phone' ? 'phoneNumber' : 'email';
        $stmt = $this->conn->prepare("SELECT 1 FROM User WHERE $column = ? LIMIT 1");
        $stmt->execute([$value]);
        return $stmt->get_result()->num_rows > 0;
    }

    public function create(string $name, string $phone, string $email, string $password): void
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare(
            "INSERT INTO User (userName, fullName, roleID, email, password, phoneNumber)
             SELECT ?, ?, roleID, ?, ?, ? FROM Role WHERE roleName = 'Member'"
        );
        $stmt->execute([$phone, $name, $email, $hash, $phone]);

        if ($stmt->affected_rows !== 1) {
            throw new RuntimeException('Bảng Role chưa có vai trò Member.');
        }
    }
}