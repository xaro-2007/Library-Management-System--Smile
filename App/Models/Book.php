<?php

class Book
{
    private mysqli $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll(string $keyword = '', int $categoryID = 0): array
    {
        $sql = 'SELECT b.bookID, b.bookName, b.categoryID, c.categoryName,
                       b.authorName, b.publicationDate, b.publishingHouse,
                       b.price, b.quantity, b.status
                FROM book b
                LEFT JOIN category c ON b.categoryID = c.categoryID
                WHERE 1 = 1';
        $types = '';
        $params = [];

        if ($keyword !== '') {
            $sql .= ' AND (b.bookName LIKE ? OR b.authorName LIKE ? OR CAST(b.bookID AS CHAR) LIKE ?)';
            $like = '%' . $keyword . '%';
            $types .= 'sss';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        if ($categoryID > 0) {
            $sql .= ' AND b.categoryID = ?';
            $types .= 'i';
            $params[] = $categoryID;
        }

        $sql .= ' ORDER BY b.bookID DESC';

        $stmt = $this->db->prepare($sql);
        if ($types !== '') {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getCategories(): array
    {
        $result = $this->db->query('SELECT categoryID, categoryName FROM category ORDER BY categoryName ASC');
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function findById(int $bookID): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM book WHERE bookID = ?');
        $stmt->bind_param('i', $bookID);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $status = $data['quantity'] > 0 ? 'active' : 'out_of_stock';

        $stmt = $this->db->prepare(
            'INSERT INTO book (bookName, categoryID, authorName, publicationDate, publishingHouse, price, quantity, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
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

        return (int) $this->db->insert_id;
    }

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

    public function delete(int $bookID): bool
    {
        $stmt = $this->db->prepare('DELETE FROM book WHERE bookID = ?');
        $stmt->bind_param('i', $bookID);
        return $stmt->execute();
    }
}
