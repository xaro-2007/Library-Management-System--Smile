<?php

// Nạp Model Book để Controller gọi làm việc với bảng `book`
require_once dirname(__DIR__) . '/models/Book.php';

// Controller BookController: xử lý trang danh sách và các endpoint JSON API
class BookController
{
    private Book $book;

    public function __construct()
    {
        $this->book = new Book();
    }

    // 1. Hiển thị trang giao diện Quản lý sách (?role=admin&page=books)
    public function index(): void
    {
        $keyword = trim($_GET['q'] ?? '');
        $selectedCategory = (int) ($_GET['category'] ?? 0);

        $books = $this->book->getAll($keyword, $selectedCategory);
        $categories = $this->book->getCategories();

        require dirname(__DIR__) . '/views/book_inventory/ViewBook.php';
    }

    // 2. API lấy danh sách sách dạng JSON (?role=admin&page=books&action=list)
    public function list(): void
    {
        $keyword = trim($_GET['q'] ?? '');
        $categoryId = (int) ($_GET['category'] ?? 0);

        $this->sendJson([
            'ok' => true,
            'data' => $this->book->getAll($keyword, $categoryId),
        ]);
    }

    // 3. API thêm sách mới (?role=admin&page=books&action=create)
    public function create(): void
    {
        $data = $this->getJsonBody();

        if ($data['bookName'] === '' || $data['authorName'] === '' || $data['categoryID'] <= 0) {
            $this->sendJson(['ok' => false, 'msg' => 'Vui lòng nhập tên sách, tác giả và chọn thể loại.'], 400);
        }

        $newId = $this->book->create($data);
        $this->sendJson([
            'ok' => true,
            'msg' => "Đã thêm sách: {$data['bookName']} (#$newId).",
            'data' => $this->book->findById($newId),
        ], 201);
    }

    // 4. API cập nhật sách (?role=admin&page=books&action=update)
    public function update(): void
    {
        $input = $this->readJsonInput();
        $bookId = (int) ($input['bookID'] ?? 0);
        $data = $this->extractBookData($input);

        if ($bookId <= 0 || $data['bookName'] === '' || $data['authorName'] === '' || $data['categoryID'] <= 0) {
            $this->sendJson(['ok' => false, 'msg' => 'Thông tin cập nhật không hợp lệ.'], 400);
        }

        $this->book->update($bookId, $data);
        $this->sendJson([
            'ok' => true,
            'msg' => "Đã cập nhật sách: {$data['bookName']}.",
            'data' => $this->book->findById($bookId),
        ]);
    }

    // 5. API xóa sách (?role=admin&page=books&action=delete)
    public function delete(): void
    {
        $input = $this->readJsonInput();
        $bookId = (int) ($input['bookID'] ?? 0);
        $book = $bookId > 0 ? $this->book->findById($bookId) : null;

        if (!$book) {
            $this->sendJson(['ok' => false, 'msg' => 'Không tìm thấy sách cần xóa.'], 404);
        }

        $this->book->delete($bookId);
        $this->sendJson([
            'ok' => true,
            'msg' => "Đã xóa sách: {$book['bookName']} (#$bookId).",
        ]);
    }

    // Đọc dữ liệu JSON từ body của request fetch() (php://input)
    private function readJsonInput(): array
    {
        $raw = file_get_contents('php://input');
        $decoded = $raw !== false ? json_decode($raw, true) : null;

        // Hỗ trợ thêm $_POST nếu có client gửi dạng form
        return is_array($decoded) ? $decoded : $_POST;
    }

    // Chuẩn hóa dữ liệu sách từ JSON đầu vào
    private function extractBookData(array $input): array
    {
        $pubDate = trim((string) ($input['publicationDate'] ?? ''));
        $pubHouse = trim((string) ($input['publishingHouse'] ?? ''));

        return [
            'bookName' => trim((string) ($input['bookName'] ?? '')),
            'categoryID' => (int) ($input['categoryID'] ?? 0),
            'authorName' => trim((string) ($input['authorName'] ?? '')),
            'publicationDate' => $pubDate !== '' ? $pubDate : null,
            'publishingHouse' => $pubHouse !== '' ? $pubHouse : null,
            'price' => max(0, (float) ($input['price'] ?? 0)),
            'quantity' => max(0, (int) ($input['quantity'] ?? 0)),
        ];
    }

    private function getJsonBody(): array
    {
        return $this->extractBookData($this->readJsonInput());
    }

    // Trả kết quả JSON chuẩn về cho fetch() phía trình duyệt
    private function sendJson(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
