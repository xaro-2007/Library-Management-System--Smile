<?php

// Model Book: làm nhiệm vụ truy vấn và cập nhật dữ liệu bảng `book` trong MySQL
class Book
{
    private mysqli $db;

    // Tự động lấy kết nối mysqli khi khởi tạo new Book()
    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // 1. Lấy danh sách sách (hỗ trợ tìm theo từ khóa và lọc theo categoryID)
    public function getAll(string $keyword = '', int $categoryID = 0): array
    {
        // LEFT JOIN với bảng `category` để lấy thêm tên thể loại (categoryName)
        $sql = 'SELECT b.bookID, b.bookName, b.categoryID, c.categoryName,
                       b.authorName, b.publicationDate, b.publishingHouse,
                       b.price, b.quantity, b.status
                FROM book b
                LEFT JOIN category c ON b.categoryID = c.categoryID
                WHERE 1 = 1';
        $types = '';
        $params = [];

        // Nếu có từ khóa tìm kiếm thì tìm theo tên sách, tác giả hoặc mã sách
        if ($keyword !== '') {
            $sql .= ' AND (b.bookName LIKE ? OR b.authorName LIKE ? OR CAST(b.bookID AS CHAR) LIKE ?)';
            $like = '%' . $keyword . '%';
            $types .= 'sss';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        // Nếu có chọn thể loại (> 0) thì lọc thêm theo categoryID
        if ($categoryID > 0) {
            $sql .= ' AND b.categoryID = ?';
            $types .= 'i';
            $params[] = $categoryID;
        }

        $sql .= ' ORDER BY b.bookID DESC';

        $stmt = $this->db->prepare($sql);
        // Chỉ bind_param khi có ít nhất 1 điều kiện tìm kiếm/lọc
        if ($types !== '') {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // 2. Lấy danh sách thể loại để đổ vào dropdown lọc và form Thêm/Sửa
    public function getCategories(): array
    {
        $result = $this->db->query('SELECT categoryID, categoryName FROM category ORDER BY categoryName ASC');
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // 3. Tìm 1 đầu sách theo bookID
    public function findById(int $bookID): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM book WHERE bookID = ?');
        $stmt->bind_param('i', $bookID);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        return $row ?: null;
    }

    // 4. Thêm đầu sách mới vào bảng `book`
    public function create(array $data): int
    {
        // Tự động gán trạng thái theo số lượng tồn kho
        $status = $data['quantity'] > 0 ? 'active' : 'out_of_stock';

        $stmt = $this->db->prepare(
            'INSERT INTO book (bookName, categoryID, authorName, publicationDate, publishingHouse, price, quantity, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        // 'sisssdis': string, int, string, string, string, double, int, string
        $stmt->bind_param(
            'sisssdis',
            $data['bookName'],
            $data['categoryID'],
            $data['authorName'],
            $data['publicationDate'],
            $data['publishingHouse'],
            $data['price'],
            $data['quantity'],
            $status
        );
        $stmt->execute();

        // Trả về ID vừa tự tăng trong MySQL
        return (int) $this->db->insert_id;
    }

    // 5. Cập nhật thông tin đầu sách theo bookID
    public function update(int $bookID, array $data): bool
    {
        $status = $data['quantity'] > 0 ? 'active' : 'out_of_stock';

        $stmt = $this->db->prepare(
            'UPDATE book
             SET bookName = ?, categoryID = ?, authorName = ?, publicationDate = ?, publishingHouse = ?, price = ?, quantity = ?, status = ?
             WHERE bookID = ?'
        );
        $stmt->bind_param(
            'sisssdisi',
            $data['bookName'],
            $data['categoryID'],
            $data['authorName'],
            $data['publicationDate'],
            $data['publishingHouse'],
            $data['price'],
            $data['quantity'],
            $status,
            $bookID
        );

        return $stmt->execute();
    }

    // 6. Xóa đầu sách theo bookID
    public function delete(int $bookID): bool
    {
        $stmt = $this->db->prepare('DELETE FROM book WHERE bookID = ?');
        $stmt->bind_param('i', $bookID);

        return $stmt->execute();
    }
}
