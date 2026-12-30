<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký - Thư viện Smile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <!-- Logo và tên thư viện -->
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
                        <h3 class="fw-bold mb-4">Đăng ký</h3>
                        <!-- Form đăng ký -->
                        <form action="../controllers/Register_Back.php" method="POST">
                            <div class="mb-3">
                                <label for="fullname" class="form-label fw-semibold">Họ và tên</label>
                                <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Nhập họ và tên" required>
                            </div>

                            <div class="mb-3">
                                <label for="username" class="form-label fw-semibold">Tên đăng nhập</label>
                                <input type="text" class="form-control" id="username" name="username" placeholder="Nhập tên đăng nhập" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Nhập email" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">Mật khẩu</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Tạo mật khẩu" required>
                            </div>

                            <div class="mb-4">
                                <label for="address" class="form-label fw-semibold">Địa chỉ</label>
                                <input type="text" class="form-control" id="address" name="address" placeholder="Nhập địa chỉ" required>
                            </div>
                            <!-- Thông báo -->
                            <?php if (isset($_GET['rf']) && $_GET['rf'] == 'fail'): ?>
                                <div class="alert alert-danger">Đăng ký thất bại, vui lòng thử lại!</div>
                            <?php endif; ?>

                            <?php if (isset($_GET['rf']) && $_GET['rf'] == 'empty'): ?>
                                <div class="alert alert-danger">Vui lòng nhập đầy đủ thông tin!</div>
                            <?php endif; ?>

                            <?php if (isset($_GET['rf']) && $_GET['rf'] == 'exists'): ?>
                                <div class="alert alert-danger">Tên đăng nhập hoặc email đã tồn tại!</div>
                            <?php endif; ?>

                            <?php if (isset($_GET['rs']) && $_GET['rs'] == 'success'): ?>
                                <div class="alert alert-success">Đăng ký thành công!</div>
                            <?php endif; ?>
                            <button type="submit" name="submit" class="btn btn-primary w-100 mb-2" style="background-color: #243b82; border-color: #243b82;">
                                Đăng ký
                            </button>
                            <a href="../../../index.php" class="btn btn-outline-secondary w-100">
                                Quay lại trang chủ
                            </a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
