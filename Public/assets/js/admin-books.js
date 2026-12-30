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

  let activeBtn = null;
  let selectedRow = null;
  let mode = 'create';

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

  const closeMenu = () => {
    menu.classList.remove('is-open');
    if (activeBtn) activeBtn.setAttribute('aria-expanded', 'false');
    activeBtn = null;
  };

  const loadBooks = async () => {
    const q = encodeURIComponent(searchInput.value.trim());
    const cat = encodeURIComponent(categoryFilter.value);
    const res = await fetch(`index.php?page=books&action=api_list&q=${q}&category=${cat}`);
    const json = await res.json();
    if (!json.ok) return showNotice(json.msg, true);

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
        <tr data-book-id="${b.bookID}" data-book-name="${b.bookName}" data-book-author="${b.authorName}"
            data-book-category-id="${b.categoryID}" data-book-pub-date="${b.publicationDate || ''}"
            data-book-pub-house="${b.publishingHouse || ''}" data-book-price="${b.price}" data-book-quantity="${b.quantity}">
          <td class="book-code">#${b.bookID}</td>
          <td class="book-title">${b.bookName}</td>
          <td>${b.authorName}</td>
          <td>${b.categoryName || '—'}</td>
          <td class="stock-cell">${b.quantity}</td>
          <td class="stock-cell">${Number(b.price).toLocaleString('vi-VN')} đ</td>
          <td>${badge}</td>
          <td><button type="button" class="row-more" aria-expanded="false">···</button></td>
        </tr>`;
    }).join('');
  };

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

  document.getElementById('btn-add-book').addEventListener('click', () => openModal('create'));
  searchForm.addEventListener('submit', (e) => { e.preventDefault(); loadBooks(); });
  categoryFilter.addEventListener('change', loadBooks);

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const action = mode === 'edit' ? 'api_update' : 'api_store';
    const res = await fetch(`index.php?page=books&action=${action}`, { method: 'POST', body: new FormData(form) });
    const json = await res.json();
    if (!json.ok) return showNotice(json.msg, true);
    modal.hidden = true;
    showNotice(json.msg);
    loadBooks();
  });

  tbody.addEventListener('click', (e) => {
    const btn = e.target.closest('.row-more');
    if (!btn) return;
    e.stopPropagation();
    if (activeBtn === btn && menu.classList.contains('is-open')) return closeMenu();

    closeMenu();
    const tr = btn.closest('tr');
    selectedRow = {
      id: tr.dataset.bookId, name: tr.dataset.bookName, author: tr.dataset.bookAuthor,
      categoryId: tr.dataset.bookCategoryId, pubDate: tr.dataset.bookPubDate,
      pubHouse: tr.dataset.bookPubHouse, price: tr.dataset.bookPrice, quantity: tr.dataset.bookQuantity,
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

  menu.addEventListener('click', async (e) => {
    const item = e.target.closest('.row-action-item');
    if (!item || !selectedRow) return;
    const action = item.dataset.action;
    closeMenu();

    if (action === 'edit') return openModal('edit', selectedRow);

    if (action === 'delete' && confirm(`Xóa sách "${selectedRow.name}" (#${selectedRow.id})?`)) {
      const fd = new FormData();
      fd.append('bookID', selectedRow.id);
      const res = await fetch('index.php?page=books&action=api_delete', { method: 'POST', body: fd });
      const json = await res.json();
      if (!json.ok) return showNotice(json.msg, true);
      showNotice(json.msg);
      loadBooks();
    }
  });

  document.querySelectorAll('[data-close-modal]').forEach((b) => b.addEventListener('click', () => (modal.hidden = true)));
  modal.addEventListener('click', (e) => { if (e.target === modal) modal.hidden = true; });
  document.addEventListener('click', (e) => { if (!menu.contains(e.target)) closeMenu(); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') { closeMenu(); modal.hidden = true; } });
});
