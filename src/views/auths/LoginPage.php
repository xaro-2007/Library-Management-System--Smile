<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Thư viện Smile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="text-white rounded p-2 me-3" style="background-color: #243b82;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 3.5C12 3.5 10.5 5.2 10.5 6.4C10.5 7.23 11.17 7.9 12 7.9C12.83 7.9 13.5 7.23 13.5 6.4C13.5 5.2 12 3.5 12 3.5Z" fill="#F59E0B"/>
                                    <path d="M3 8.5C3 7.95 3.45 7.5 4 7.5H8.5C10.16 7.5 11.5 8.84 11.5 10.5V19.5C10.5 18.7 9.2 18.2 7.8 18.2H4C3.45 18.2 3 17.75 3 17.2V8.5Z" stroke="#FFFFFF" stroke-width="1.6"/>
                                    <path d="M21 8.5C21 7.95 20.55 7.5 20 7.5H15.5C13.84 7.5 12.5 8.84 12.5 10.5V19.5C13.5 18.7 14.8 18.2 16.2 18.2H20C20.55 18.2 21 17.75 21 17.2V8.5Z" stroke="#FFFFFF" stroke-width="1.6"/>
                                </svg>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold">Thư viện Smile</h5>
                                <small class="fw-semibold" style="color: #243b82;">THƯ VIỆN CỘNG ĐỒNG</small>
                            </div>
                        </div>
                        <h3 class="fw-bold mb-4">Đăng nhập</h3>

                        <?php if (($_GET['error'] ?? '') === 'empty'): ?>
                            <div class="alert alert-danger">Vui lòng nhập đầy đủ thông tin!</div>
                        <?php elseif (($_GET['error'] ?? '') === 'wrong'): ?>
                            <div class="alert alert-danger">Tên đăng nhập/email hoặc mật khẩu không đúng!</div>
                        <?php endif; ?>

                        <?php if (($_GET['rs'] ?? '') === 'success'): ?>
                            <div class="alert alert-success">Đăng ký thành công! Vui lòng đăng nhập.</div>
                        <?php endif; ?>

                        <form action="../../controllers/LoginController.php" method="POST">
                            <div class="mb-3">
                                <label for="username_or_email" class="form-label fw-semibold">Tên đăng nhập hoặc email</label>
                                <input type="text" class="form-control" id="username_or_email" name="username_or_email" required>
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold">Mật khẩu</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <button type="submit" name="submit" class="btn btn-primary w-100 mb-2" style="background-color: #243b82; border-color: #243b82;">
                                Đăng nhập
                            </button>
                            <a href="RegisterPage.php" class="btn btn-outline-secondary w-100">Chưa có tài khoản? Đăng ký</a>
                            <a href="../../../index.php" class="btn btn-outline-secondary w-100 mt-2">Quay lại trang chủ</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
