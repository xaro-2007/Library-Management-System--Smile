<?php

// Router: đọc URL (?role=...&page=...&action=...) và gọi đúng Controller + hàm xử lý
class Router
{
    public static function dispatch(): void
    {
        // Lấy role, page, action từ URL; nếu không truyền thì dùng giá trị mặc định
        $role = $_GET['role'] ?? 'admin';
        $page = $_GET['page'] ?? 'books';
        $action = $_GET['action'] ?? 'index';

        // Bảng định tuyến theo role/page — sau này thêm role hoặc trang mới chỉ cần thêm vào đây
        $routes = [
            'admin/books' => [
                'controller' => 'BookController',
                'file' => '/src/controllers/BookController.php',
            ],
            'admin/members' => [
                'controller' => 'MemberController',
                'file' => '/src/controllers/MemberController.php',
            ],
        ];

        // Ghép thành key ví dụ "admin/categories" để tra trong bảng $routes
        $routeKey = $role . '/' . $page;
        if (!isset($routes[$routeKey])) {
            http_response_code(404);
            echo 'Không tìm thấy trang.';
            return;
        }

        // Nạp file Controller tương ứng và khởi tạo đối tượng Controller
        $root = dirname(__DIR__);
        $controllerFile = $root . $routes[$routeKey]['file'];
        if (!is_file($controllerFile)) {
            http_response_code(404);
            echo 'Không tìm thấy controller xử lý.';
            return;
        }
        require_once $controllerFile;

        $controllerName = $routes[$routeKey]['controller'];
        $controller = new $controllerName();

        // Kiểm tra hàm $action có tồn tại trong Controller không trước khi gọi
        if (!method_exists($controller, $action)) {
            http_response_code(404);
            echo 'Không tìm thấy chức năng.';
            return;
        }

        // Gọi đúng hàm trong Controller (ví dụ: $controller->index())
        $controller->$action();
    }
}
