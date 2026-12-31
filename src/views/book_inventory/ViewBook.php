<?php
// Các biến mặc định nếu mở file trực tiếp (thường được truyền từ BookController::index)
$books = $books ?? [];
$categories = $categories ?? [];
$keyword = $keyword ?? '';
$selectedCategory = $selectedCategory ?? 0;

// Tự động xác định đường dẫn tới thư mục public/ để CSS/JS luôn tải đúng
$script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$pos = strpos($script, '/public/');
$publicBase = $pos !== false ? substr($script, 0, $pos) . '/public' : '.';

// Hàm rút gọn htmlspecialchars để in chuỗi ra HTML an toàn, tránh lỗi XSS
$e = fn(string $str): string => htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Quản lý sách | Thư viện Smile</title>
  <!-- Đường dẫn CSS/JS luôn trỏ đúng vào thư mục public/assets/ -->
  <link rel="stylesheet" href="<?= $e($publicBase) ?>/assets/css/Book.css" />
  <script src="<?= $e($publicBase) ?>/assets/js/Book.js" defer></script>
</head>
<body>
  <div class="app-layout">
    <!-- Thanh menu bên trái -->
    <aside class="sidebar">
      <div>
        <div class="sidebar-brand">
          <div class="brand-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
              <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
            </svg>
          </div>
          <div>
            <div class="brand-text-title">Thư viện Smile</div>
            <div class="brand-text-sub">CỔNG QUẢN TRỊ</div>
          </div>
        </div>

        <nav class="sidebar-nav">
          <a class="nav-item" href="#">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <line x1="18" y1="20" x2="18" y2="10" />
              <line x1="12" y1="20" x2="12" y2="4" />
              <line x1="6" y1="20" x2="6" y2="14" />
            </svg>
            <span>Tổng quan</span>
          </a>
          <a class="nav-item active" href="Index.php?role=admin&page=books">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
              <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
            </svg>
            <span>Quản lý sách</span>
          </a>
          <a class="nav-item" href="#">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z" />
            </svg>
            <span>Quản lý thể loại</span>
          </a>
          <a class="nav-item" href="Index.php?role=admin&page=members&action=index">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
              <circle cx="9" cy="7" r="4" />
              <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
              <path d="M16 3.13a4 4 0 0 1 0 7.75" />
            </svg>
            <span>Quản lý độc giả</span>
          </a>
          <a class="nav-item" href="#">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="5" y="2" width="14" height="20" rx="2" ry="2" />
              <line x1="9" y1="7" x2="15" y2="7" />
              <line x1="9" y1="11" x2="15" y2="11" />
              <line x1="9" y1="15" x2="13" y2="15" />
            </svg>
            <span>Quản lý phiếu mượn</span>
          </a>
        </nav>
      </div>

      <div class="sidebar-footer">
        <div class="sidebar-footer-left">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
          </svg>
          <span>Quản trị viên</span>
        </div>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
          <polyline points="16 17 21 12 16 7" />
          <line x1="21" y1="12" x2="9" y2="12" />
        </svg>
      </div>
    </aside>

    <!-- Phần nội dung chính bên phải -->
    <div class="main-wrapper">
      <header class="topbar">
        <div class="breadcrumb">
          <span>Không gian quản trị</span>
          <span class="breadcrumb-sep">/</span>
          <span class="breadcrumb-current">Quản lý sách</span>
        </div>
        <div class="topbar-date">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
            <line x1="16" y1="2" x2="16" y2="6" />
            <line x1="8" y1="2" x2="8" y2="6" />
            <line x1="3" y1="10" x2="21" y2="10" />
          </svg>
          <span><?= date('d/m/Y') ?></span>
        </div>
      </header>

      <main class="content">
        <div class="page-header">
          <h1 class="page-title">Quản lý sách</h1>
          <div class="page-actions">
            <button type="button" id="btn-add-book" class="btn btn-primary">+ Thêm sách</button>
          </div>
        </div>

        <!-- Khung thông báo thành công / lỗi do JS cập nhật sau khi gọi API -->
        <div id="sync-banner" class="sync-banner" hidden>
          <div id="sync-banner-title" class="sync-banner-title"></div>
          <div id="sync-banner-desc" class="sync-banner-desc"></div>
        </div>

        <div id="error-banner" class="error-banner" hidden>
          <div class="error-banner-title">Lỗi</div>
          <div id="error-banner-desc" class="error-banner-desc"></div>
        </div>

        <!-- Thanh tìm kiếm & lọc thể loại (JS chặn submit và gọi API GET) -->
        <form id="search-form" class="toolbar">
          <div class="search-box">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="11" cy="11" r="8" />
              <line x1="21" y1="21" x2="16.65" y2="16.65" />
            </svg>
            <input type="text" id="search-input" name="q" value="<?= $e($keyword) ?>" placeholder="Tìm theo tên sách, tác giả hoặc mã sách..." />
          </div>
          <select name="category" id="category-filter" class="filter-select">
            <option value="0">Tất cả thể loại</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= (int) $cat['categoryID'] ?>" <?= (int) $selectedCategory === (int) $cat['categoryID'] ? 'selected' : '' ?>>
                <?= $e((string) $cat['categoryName']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <button type="submit" class="btn-filter">Tìm kiếm</button>
        </form>

        <!-- Bảng danh mục sách -->
        <section class="table-card">
          <div class="table-card-header">
            <div class="table-card-title">Danh mục sách</div>
            <div class="table-card-subtitle">Dữ liệu quản lý tại quầy</div>
          </div>

          <table class="book-table">
            <thead>
              <tr>
                <th>Mã sách</th>
                <th>Tên sách</th>
                <th>Tác giả</th>
                <th>Thể loại</th>
                <th>Số lượng</th>
                <th>Giá</th>
                <th>Trạng thái</th>
                <th></th>
              </tr>
            </thead>
            <tbody id="books-tbody">
              <?php if (empty($books)): ?>
                <tr>
                  <td colspan="8" class="empty-state">Chưa có dữ liệu sách.</td>
                </tr>
              <?php else: ?>
                <?php foreach ($books as $book): ?>
                  <?php
                    $bookID = (int) $book['bookID'];
                    $qty = (int) $book['quantity'];
                    $isAvailable = $qty > 0 && ($book['status'] ?? 'active') === 'active';
                  ?>
                  <tr
                    data-book-id="<?= $bookID ?>"
                    data-book-name="<?= $e((string) $book['bookName']) ?>"
                    data-book-author="<?= $e((string) $book['authorName']) ?>"
                    data-book-category-id="<?= (int) $book['categoryID'] ?>"
                    data-book-pub-date="<?= $e((string) ($book['publicationDate'] ?? '')) ?>"
                    data-book-pub-house="<?= $e((string) ($book['publishingHouse'] ?? '')) ?>"
                    data-book-price="<?= $e((string) $book['price']) ?>"
                    data-book-quantity="<?= $qty ?>"
                  >
                    <td class="book-code">#<?= $bookID ?></td>
                    <td class="book-title"><?= $e((string) $book['bookName']) ?></td>
                    <td><?= $e((string) $book['authorName']) ?></td>
                    <td><?= $e((string) ($book['categoryName'] ?? '—')) ?></td>
                    <td class="stock-cell"><?= $qty ?></td>
                    <td class="stock-cell"><?= number_format((float) $book['price'], 0, ',', '.') ?> đ</td>
                    <td>
                      <?php if ($isAvailable): ?>
                        <span class="status-badge status-available"><span class="status-dot"></span>Có sẵn</span>
                      <?php else: ?>
                        <span class="status-badge status-out"><span class="status-dot"></span>Hết bản</span>
                      <?php endif; ?>
                    </td>
                    <td><button type="button" class="row-more" aria-label="Thao tác" aria-expanded="false">···</button></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>

          <div class="table-card-footer">
            <span id="books-count">Hiển thị <?= count($books) ?> mục</span>
            <button type="button" class="btn-page">Trang 1</button>
          </div>
        </section>
      </main>
    </div>
  </div>

  <!-- Menu nổi hiện ra khi bấm dấu 3 chấm ở cuối mỗi dòng -->
  <div id="row-action-menu" class="row-action-menu" role="menu">
    <button type="button" class="row-action-item" data-action="edit">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
      </svg>
      <span>Sửa sách · #<span data-book-code></span></span>
    </button>
    <button type="button" class="row-action-item is-danger" data-action="delete">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="3 6 5 6 21 6" />
        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
      </svg>
      <span>Xóa sách · #<span data-book-code></span></span>
    </button>
  </div>

  <!-- Modal dùng chung cho Thêm sách và Sửa sách (JS gửi JSON qua fetch) -->
  <div id="book-form-modal" class="modal-backdrop" hidden>
    <div class="modal-dialog" role="dialog" aria-modal="true">
      <div class="modal-header">
        <h2 id="book-form-title" class="modal-title">Thêm sách mới</h2>
        <button type="button" class="modal-close" data-close-modal>×</button>
      </div>
      <form id="book-form">
        <input type="hidden" name="bookID" id="book-form-id" value="" />
        <div class="modal-body">
          <div class="form-group">
            <label for="book-form-input-name">Tên sách</label>
            <input type="text" id="book-form-input-name" name="bookName" class="form-control" required />
          </div>
          <div class="form-group">
            <label for="book-form-input-author">Tác giả</label>
            <input type="text" id="book-form-input-author" name="authorName" class="form-control" required />
          </div>
          <div class="form-group">
            <label for="book-form-input-category">Thể loại</label>
            <select id="book-form-input-category" name="categoryID" class="form-control" required>
              <option value="">-- Chọn thể loại --</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= (int) $cat['categoryID'] ?>"><?= $e((string) $cat['categoryName']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label for="book-form-input-pub-house">Nhà xuất bản</label>
            <input type="text" id="book-form-input-pub-house" name="publishingHouse" class="form-control" />
          </div>
          <div class="form-group">
            <label for="book-form-input-pub-date">Ngày xuất bản</label>
            <input type="date" id="book-form-input-pub-date" name="publicationDate" class="form-control" />
          </div>
          <div class="form-group">
            <label for="book-form-input-price">Giá (VNĐ)</label>
            <input type="number" id="book-form-input-price" name="price" class="form-control" min="0" step="1000" value="0" required />
          </div>
          <div class="form-group">
            <label for="book-form-input-quantity">Số lượng</label>
            <input type="number" id="book-form-input-quantity" name="quantity" class="form-control" min="0" value="1" required />
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline" data-close-modal>Hủy</button>
          <button type="submit" class="btn btn-primary">Lưu</button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
