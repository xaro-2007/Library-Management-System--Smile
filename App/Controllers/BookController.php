<?php

class BookController
{
    private Book $bookModel;

    public function __construct()
    {
        $this->bookModel = new Book();
    }

    public function index(): void
    {
        $keyword = trim($_GET['q'] ?? '');
        $selectedCategory = (int) ($_GET['category'] ?? 0);
        $books = $this->bookModel->getAll($keyword, $selectedCategory);
        $categories = $this->bookModel->getCategories();

        require dirname(__DIR__) . '/Views/admin/books/index.php';
    }

    public function apiList(): void
    {
        $q = trim($_GET['q'] ?? '');
        $cat = (int) ($_GET['category'] ?? 0);
        $this->json(['ok' => true, 'data' => $this->bookModel->getAll($q, $cat)]);
    }

    public function apiStore(): void
    {
        $data = $this->postData();
        if ($data['bookName'] === '' || $data['authorName'] === '' || $data['categoryID'] <= 0) {
            $this->json(['ok' => false, 'msg' => 'Vui lòng nhập tên sách, tác giả và thể loại.']);
        }

        $this->bookModel->create($data);
        $this->json(['ok' => true, 'msg' => 'Đã thêm sách: ' . $data['bookName']]);
    }

    public function apiUpdate(): void
    {
        $id = (int) ($_POST['bookID'] ?? 0);
        $data = $this->postData();
        if ($id <= 0 || $data['bookName'] === '' || $data['authorName'] === '' || $data['categoryID'] <= 0) {
            $this->json(['ok' => false, 'msg' => 'Thông tin cập nhật không hợp lệ.']);
        }

        $this->bookModel->update($id, $data);
        $this->json(['ok' => true, 'msg' => 'Đã cập nhật sách: ' . $data['bookName']]);
    }

    public function apiDelete(): void
    {
        $id = (int) ($_POST['bookID'] ?? 0);
        if ($id <= 0) {
            $this->json(['ok' => false, 'msg' => 'Không tìm thấy sách cần xóa.']);
        }

        $this->bookModel->delete($id);
        $this->json(['ok' => true, 'msg' => "Đã xóa sách #$id."]);
    }

    private function postData(): array
    {
        return [
            'bookName' => trim($_POST['bookName'] ?? ''),
            'categoryID' => (int) ($_POST['categoryID'] ?? 0),
            'authorName' => trim($_POST['authorName'] ?? ''),
            'publicationDate' => ($_POST['publicationDate'] ?? '') !== '' ? $_POST['publicationDate'] : null,
            'publishingHouse' => trim($_POST['publishingHouse'] ?? '') ?: null,
            'price' => max(0, (float) ($_POST['price'] ?? 0)),
            'quantity' => max(0, (int) ($_POST['quantity'] ?? 0)),
        ];
    }

    private function json(array $data): void
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
