<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "library_management";

// Kết nối MySQL
$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Hỗ trợ tiếng Việt
$conn->set_charset("utf8mb4");

// Thông báo kết nối thành công (tắt echo để không lỗi header khi include)
// echo "Kết nối database thành công!";

?>
