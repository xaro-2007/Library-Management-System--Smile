<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Đăng ký thành viên mới</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <main>
    <h1>Đăng ký thành viên mới</h1>

    <?php if ($success): ?>
      <p class="success" role="status"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <form method="post" action="index.php?action=store">
      <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">

      <?php
      $fields = [
          'full_name' => ['Họ và tên', 'text'],
          'phone'     => ['Số điện thoại', 'tel'],
          'email'     => ['Email', 'email'],
      ];
      foreach ($fields as $name => [$label, $type]): ?>
        <label for="<?= $name ?>"><?= $label ?></label>
        <input id="<?= $name ?>" name="<?= $name ?>" type="<?= $type ?>" required
               value="<?= htmlspecialchars($old[$name] ?? '') ?>">
        <?php if (isset($errors[$name])): ?>
          <small><?= htmlspecialchars($errors[$name]) ?></small>
        <?php endif; ?>
      <?php endforeach; ?>

      <button type="submit">Đăng ký thành viên</button>
    </form>
  </main>
</body>
</html>