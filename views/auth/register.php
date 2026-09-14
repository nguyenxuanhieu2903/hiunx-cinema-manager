<?php
require_once __DIR__ . '/../../models/Customer.php';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';

$old = $old ?? [];
$error = $error ?? null;

// Tự động tìm ID tiếp theo cho Khách hàng & Tài khoản
$customerModel = new Customer();
$nextIds = $customerModel->getNextCustomerAndAccountId();
$maKhachHang = $old['MaKhachHang'] ?? $nextIds['maKhachHang'];
$maTaiKhoan = $old['MaTaiKhoan'] ?? $nextIds['maTaiKhoan'];
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card bg-dark text-light border-secondary shadow-lg">
                <div class="card-header border-secondary text-center py-4">
                    <h3 class="text-warning fw-bold mb-1">
                        <i class="fa-solid fa-user-plus me-2"></i>ĐĂNG KÝ THÀNH VIÊN
                    </h3>
                    <p class="text-muted small mb-0">Tạo tài khoản để nhận điểm thưởng và ưu đãi độc quyền</p>
                </div>

                <div class="card-body p-4">
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger border-0 d-flex align-items-center mb-4" role="alert">
                            <i class="fa-solid fa-circle-exclamation me-2 fs-5"></i>
                            <div><?= htmlspecialchars($error) ?></div>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="/register">
                        <!-- Tự động sinh ID -->
                        <input type="hidden" name="MaKhachHang" value="<?= htmlspecialchars($maKhachHang) ?>">
                        <input type="hidden" name="MaTaiKhoan" value="<?= htmlspecialchars($maTaiKhoan) ?>">

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-warning small fw-bold">Họ và tên *</label>
                                <input type="text" name="HoTen" class="form-control bg-dark text-light border-secondary" placeholder="Nguyễn Văn A" value="<?= htmlspecialchars($old['HoTen'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-warning small fw-bold">Số điện thoại *</label>
                                <input type="text" name="SoDienThoai" class="form-control bg-dark text-light border-secondary" placeholder="0901234567" value="<?= htmlspecialchars($old['SoDienThoai'] ?? '') ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-warning small fw-bold">Email</label>
                            <input type="email" name="Email" class="form-control bg-dark text-light border-secondary" placeholder="email@example.com" value="<?= htmlspecialchars($old['Email'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-warning small fw-bold">Tên đăng nhập *</label>
                            <input type="text" name="TenDangNhap" class="form-control bg-dark text-light border-secondary" placeholder="username" value="<?= htmlspecialchars($old['TenDangNhap'] ?? '') ?>" required>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label text-warning small fw-bold">Mật khẩu *</label>
                                <input type="password" name="MatKhau" class="form-control bg-dark text-light border-secondary" placeholder="Tối thiểu 6 ký tự" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-warning small fw-bold">Xác nhận mật khẩu *</label>
                                <input type="password" name="XacNhanMatKhau" class="form-control bg-dark text-light border-secondary" placeholder="Nhập lại mật khẩu" required>
                            </div>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-warning btn-lg fw-bold text-dark">
                                ĐĂNG KÝ TÀI KHOẢN
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-3">
                        <span class="text-muted">Đã có tài khoản thành viên?</span>
                        <a href="/login" class="text-warning text-decoration-none fw-bold ms-1">Đăng nhập ngay</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
