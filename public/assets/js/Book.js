// File JS xử lý giao diện và gọi API chuẩn (fetch + JSON) cho trang Quản lý sách
document.addEventListener('DOMContentLoaded', () => {
  const menu = document.getElementById('row-action-menu');
  const tbody = document.getElementById('books-tbody');
  const countEl = document.getElementById('books-count');
  const searchForm = document.getElementById('search-form');
  const searchInput = document.getElementById('search-input');
  const categoryFilter = document.getElementById('category-filter');

  const syncBanner = document.getElementById('sync-banner');
  const syncTitle = document.getElementById('sync-banner-title');
  const syncDesc = document.getElementById('sync-banner-desc');
  const errorBanner = document.getElementById('error-banner');
  const errorDesc = document.getElementById('error-banner-desc');

  const modal = document.getElementById('book-form-modal');
  const form = document.getElementById('book-form');
  const formTitle = document.getElementById('book-form-title');

  let activeBtn = null;     // Nút 3 chấm đang được mở
  let selectedRow = null;   // Dữ liệu sách của dòng đang chọn
  let mode = 'create';      // 'create' (thêm mới) hoặc 'edit' (sửa)

  // Hàm chống lỗi XSS khi ghép chuỗi HTML trong JS
  const esc = (str) =>
    String(str ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');

  // 1. Hiển thị thông báo thành công hoặc lỗi lên banner
  const showNotice = (msg, isError = false) => {
    syncBanner.hidden = isError;
    errorBanner.hidden = !isError;
    if (isError) {
      errorDesc.textContent = msg;
    } else {
      syncTitle.textContent = 'Thành công';
      syncDesc.textContent = msg;
    }
  };

  // 2. Hàm đóng menu nổi 3 chấm
  const closeMenu = () => {
    menu.classList.remove('is-open');
    if (activeBtn) activeBtn.setAttribute('aria-expanded', 'false');
    activeBtn = null;
  };

  // 3. Gọi API GET lấy danh sách sách mới và vẽ lại bảng (không tải lại trang)
  const loadBooks = async () => {
    const q = encodeURIComponent(searchInput.value.trim());
    const cat = encodeURIComponent(categoryFilter.value);

    const res = await fetch(`Index.php?role=admin&page=books&action=list&q=${q}&category=${cat}`);
    const json = await res.json();
    if (!res.ok || !json.ok) return showNotice(json.msg || 'Không tải được dữ liệu.', true);

    const rows = json.data;
    countEl.textContent = `Hiển thị ${rows.length} mục`;

    if (rows.length === 0) {
      tbody.innerHTML = '<tr><td colspan="8" class="empty-state">Chưa có dữ liệu sách.</td></tr>';
      return;
    }

    tbody.innerHTML = rows.map((b) => {
      const ok = Number(b.quantity) > 0 && (b.status || 'active') === 'active';
      const badge = ok
        ? '<span class="status-badge status-available"><span class="status-dot"></span>Có sẵn</span>'
        : '<span class="status-badge status-out"><span class="status-dot"></span>Hết bản</span>';

      return `
        <tr data-book-id="${Number(b.bookID)}" data-book-name="${esc(b.bookName)}" data-book-author="${esc(b.authorName)}"
            data-book-category-id="${Number(b.categoryID)}" data-book-pub-date="${esc(b.publicationDate)}"
            data-book-pub-house="${esc(b.publishingHouse)}" data-book-price="${esc(b.price)}" data-book-quantity="${Number(b.quantity)}">
          <td class="book-code">#${Number(b.bookID)}</td>
          <td class="book-title">${esc(b.bookName)}</td>
          <td>${esc(b.authorName)}</td>
          <td>${esc(b.categoryName || '—')}</td>
          <td class="stock-cell">${Number(b.quantity)}</td>
          <td class="stock-cell">${Number(b.price).toLocaleString('vi-VN')} đ</td>
          <td>${badge}</td>
          <td><button type="button" class="row-more" aria-expanded="false">···</button></td>
        </tr>`;
    }).join('');
  };

  // 4. Mở modal Thêm hoặc Sửa sách
  const openModal = (newMode, data = null) => {
    mode = newMode;
    form.reset();

    if (mode === 'edit' && data) {
      formTitle.textContent = `Sửa sách · #${data.id}`;
      form.bookID.value = data.id;
      form.bookName.value = data.name;
      form.authorName.value = data.author;
      form.categoryID.value = data.categoryId;
      form.publishingHouse.value = data.pubHouse;
      form.publicationDate.value = data.pubDate;
      form.price.value = data.price;
      form.quantity.value = data.quantity;
    } else {
      formTitle.textContent = 'Thêm sách mới';
      form.bookID.value = '';
    }

    modal.hidden = false;
  };

  // Bắt sự kiện tìm kiếm, lọc thể loại và bấm nút "+ Thêm sách"
  document.getElementById('btn-add-book')?.addEventListener('click', () => openModal('create'));
  searchForm?.addEventListener('submit', (e) => { e.preventDefault(); loadBooks(); });
  categoryFilter?.addEventListener('change', loadBooks);

  // 5. Gửi API POST dạng JSON khi bấm "Lưu" trong modal Thêm/Sửa
  form?.addEventListener('submit', async (e) => {
    e.preventDefault(); // Chặn reload trang mặc định của form

    const action = mode === 'edit' ? 'update' : 'create';
    const payload = {
      bookID: Number(form.bookID.value || 0),
      bookName: form.bookName.value.trim(),
      authorName: form.authorName.value.trim(),
      categoryID: Number(form.categoryID.value || 0),
      publishingHouse: form.publishingHouse.value.trim(),
      publicationDate: form.publicationDate.value,
      price: Number(form.price.value || 0),
      quantity: Number(form.quantity.value || 0),
    };

    const res = await fetch(`Index.php?role=admin&page=books&action=${action}`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload),
    });
    const json = await res.json();

    if (!res.ok || !json.ok) return showNotice(json.msg || 'Thao tác thất bại.', true);

    modal.hidden = true;
    showNotice(json.msg);
    loadBooks(); // Tải lại danh sách mới từ API
  });

  // 6. Bấm dấu 3 chấm ở từng dòng (dùng event delegation trên tbody để dòng mới vẽ vẫn bấm được)
  tbody?.addEventListener('click', (e) => {
    const btn = e.target.closest('.row-more');
    if (!btn) return;
    e.stopPropagation();
    if (activeBtn === btn && menu.classList.contains('is-open')) return closeMenu();

    closeMenu();
    const tr = btn.closest('tr');
    selectedRow = {
      id: tr.dataset.bookId,
      name: tr.dataset.bookName,
      author: tr.dataset.bookAuthor,
      categoryId: tr.dataset.bookCategoryId,
      pubDate: tr.dataset.bookPubDate,
      pubHouse: tr.dataset.bookPubHouse,
      price: tr.dataset.bookPrice,
      quantity: tr.dataset.bookQuantity,
    };

    menu.querySelector('[data-action="edit"] [data-book-code]').textContent = selectedRow.id;
    menu.querySelector('[data-action="delete"] [data-book-code]').textContent = selectedRow.id;
    activeBtn = btn;
    btn.setAttribute('aria-expanded', 'true');
    menu.classList.add('is-open');

    const r = btn.getBoundingClientRect();
    const m = menu.getBoundingClientRect();
    menu.style.top = `${r.bottom + m.height > window.innerHeight - 12 ? r.top - m.height - 6 : r.bottom + 6}px`;
    menu.style.left = `${Math.max(12, r.right - m.width)}px`;
  });

  // 7. Xử lý khi bấm "Sửa sách" hoặc "Xóa sách" (gửi API JSON) trong menu nổi
  menu?.addEventListener('click', async (e) => {
    const item = e.target.closest('.row-action-item');
    if (!item || !selectedRow) return;

    const action = item.dataset.action;
    closeMenu();

    if (action === 'edit') return openModal('edit', selectedRow);

    if (action === 'delete' && confirm(`Xác nhận xóa sách "${selectedRow.name}" (#${selectedRow.id})?`)) {
      const res = await fetch('Index.php?role=admin&page=books&action=delete', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ bookID: Number(selectedRow.id) }),
      });
      const json = await res.json();

      if (!res.ok || !json.ok) return showNotice(json.msg || 'Không thể xóa sách.', true);
      showNotice(json.msg);
      loadBooks();
    }
  });

  // 8. Đóng modal / menu khi bấm Hủy, bấm ra ngoài hoặc nhấn Esc
  document.querySelectorAll('[data-close-modal]').forEach((b) => b.addEventListener('click', () => (modal.hidden = true)));
  modal?.addEventListener('click', (e) => { if (e.target === modal) modal.hidden = true; });
  document.addEventListener('click', (e) => { if (menu && !menu.contains(e.target)) closeMenu(); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') { closeMenu(); modal.hidden = true; } });
  window.addEventListener('resize', closeMenu);
  window.addEventListener('scroll', closeMenu, true);
});
