<?php
// Mở nhầm file này trực tiếp thì chuyển về index.php
if (!class_exists('MemberController', false)) {
    header('Location: ../../../../Public/index.php');
    exit;
}

$fields = [
    'full_name' => ['Họ và tên', 'text', 'Nhập họ và tên'],
    'phone'     => ['Số điện thoại', 'tel', 'Nhập số điện thoại'],
    'email'     => ['Email', 'email', 'Nhập địa chỉ email'],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cấp tài khoản độc giả</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/member.css">
</head>
<body>
  <main class="modal">
    <header>
      <h1>Cấp tài khoản độc giả</h1>
      <a class="close" href="index.php" aria-label="Đóng">&times;</a>
    </header>

    <?php if (!empty($success)): ?>
      <p class="success" role="status"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <form method="post" action="index.php?action=store">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">

      <?php foreach ($fields as $name => [$label, $type, $placeholder]): ?>
        <div class="field">
          <label for="<?= $name ?>"><?= $label ?></label>
          <input id="<?= $name ?>" name="<?= $name ?>" type="<?= $type ?>"
                 placeholder="<?= $placeholder ?>" required
                 value="<?= htmlspecialchars($old[$name] ?? '') ?>">
          <?php if (!empty($errors[$name])): ?>
            <small><?= htmlspecialchars($errors[$name]) ?></small>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>

      <div class="info">
        <strong>Tạo thông tin đăng nhập</strong>
        <p>Hệ thống tạo tên đăng nhập, mã độc giả và mật khẩu ban đầu để bàn giao tại quầy.</p>
      </div>

      <footer>
        <a class="btn cancel" href="index.php">Hủy</a>
        <button class="btn submit" type="submit">Tạo và cấp tài khoản</button>
      </footer>
    </form>
  </main>
</body>
</html>