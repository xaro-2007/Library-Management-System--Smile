<?php $e = fn(?string $s): string => htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Cấp tài khoản độc giả</title>
<style>
  * { box-sizing: border-box; }
  body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 16px;
         background: #eef1f6; color: #0f172a; font-family: Inter, "Segoe UI", sans-serif; }
  .card { width: 100%; max-width: 596px; background: #fff; border-radius: 16px; padding: 28px; }
  header { display: flex; justify-content: space-between; align-items: center; }
  h1 { margin: 0; font-size: 28px; }
  .close { font-size: 28px; color: #475569; text-decoration: none; }
  label { display: block; font-weight: 600; margin: 18px 0 8px; }
  input { width: 100%; padding: 13px; border: 1px solid #dbe2ea; border-radius: 10px; font: inherit; }
  .error { color: #b91c1c; font-size: 14px; margin: 6px 0 0; }
  .note { border-radius: 10px; padding: 14px; margin-top: 18px; line-height: 1.6; }
  .info { background: #eff6ff; color: #475569; } .info strong { color: #1e3a8a; }
  .ok { background: #eaf8f0; color: #065f46; }
  footer { display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; }
  .btn { padding: 12px 18px; border-radius: 8px; border: 1px solid #dbe2ea; background: #fff;
         color: #1e3a8a; font: 600 15px inherit; text-decoration: none; cursor: pointer; }
  .primary { background: #1e3a8a; border-color: #1e3a8a; color: #fff; }
</style>
</head>
<body>
<main class="card">
<?php if ($success): ?>
  <h1>Đã cấp tài khoản độc giả</h1>
  <div class="note ok">
    <strong>Đã cập nhật</strong><br>
    <?= $e($success['code']) ?> · Tên đăng nhập: <?= $e($success['code']) ?><br>
    Mật khẩu ban đầu: <strong><?= $e($success['password']) ?></strong><br>
    Bàn giao cho độc giả tại quầy. Mật khẩu chỉ hiển thị một lần.
  </div>
  <footer><a class="btn primary" href="?action=member_list">Về danh sách</a></footer>
<?php else: ?>
  <header>
    <h1>Cấp tài khoản độc giả</h1>
    <a class="close" href="?action=member_list" aria-label="Đóng">×</a>
  </header>
  <form method="post" action="?action=member_create">
    <input type="hidden" name="csrf" value="<?= $e($_SESSION['csrf']) ?>">
    <?php foreach ([
        'fullName' => ['Họ và tên', 'text', 'Nhập họ và tên'],
        'phoneNumber' => ['Số điện thoại', 'tel', 'Nhập số điện thoại'],
        'email'     => ['Email', 'email', 'Nhập địa chỉ email'],
    ] as $name => [$label, $type, $hint]): ?>
      <label for="<?= $name ?>"><?= $label ?></label>
      <input id="<?= $name ?>" name="<?= $name ?>" type="<?= $type ?>" placeholder="<?= $hint ?>"
            value="<?= $e($old[$name]) ?>" required>
      <?php if (isset($errors[$name])): ?><p class="error"><?= $e($errors[$name]) ?></p><?php endif; ?>
    <?php endforeach; ?>
    <div class="note info">
      <strong>Tạo thông tin đăng nhập</strong><br>
      Hệ thống tạo tên đăng nhập, mã độc giả và mật khẩu ban đầu để bàn giao tại quầy.
    </div>
    <?php if (isset($errors['form'])): ?><p class="error"><?= $e($errors['form']) ?></p><?php endif; ?>
    <footer>
      <a class="btn" href="?action=member_list">Hủy</a>
      <button class="btn primary" type="submit">Tạo và cấp tài khoản</button>
    </footer>
  </form>
<?php endif; ?>
</main>
</body>
</html>