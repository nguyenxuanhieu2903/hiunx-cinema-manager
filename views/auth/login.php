<?php
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card bg-dark text-light border-secondary shadow-lg">
                <div class="card-header border-secondary text-center py-4">
                    <h3 class="text-warning fw-bold mb-1">
                        <i class="fa-solid fa-film me-2"></i>ĐĂNG NHẬP
                    </h3>
                    <p class="text-muted small mb-0">Cổng thông tin vé điện tử HiunxStar</p>
                </div>

                <div class="card-body p-4">
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger border-0 d-flex align-items-center mb-4" role="alert">
                            <i class="fa-solid fa-circle-exclamation me-2 fs-5"></i>
                            <div><?= htmlspecialchars($error) ?></div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($_SESSION['register_success'])): ?>
                        <div class="alert alert-success border-0 d-flex align-items-center mb-4" role="alert">
                            <i class="fa-solid fa-circle-check me-2 fs-5"></i>
                            <div><?= htmlspecialchars($_SESSION['register_success']) ?></div>
                        </div>
                        <?php unset($_SESSION['register_success']); ?>
                    <?php endif; ?>

                    <form method="POST" action="/login">
                        <div class="mb-3">
                            <label class="form-label text-warning small fw-bold">Tên đăng nhập</label>
                            <div class="input-group">
                                <span class="input-group-text bg-black border-secondary text-secondary">
                                    <i class="fa-solid fa-user"></i>
                                </span>
                                <input type="text" name="username" class="form-control bg-dark text-light border-secondary" placeholder="Nhập username" required autofocus>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-warning small fw-bold">Mật khẩu</label>
                            <div class="input-group">
                                <span class="input-group-text bg-black border-secondary text-secondary">
                                    <i class="fa-solid fa-lock"></i>
                                </span>
                                <input type="password" name="password" class="form-control bg-dark text-light border-secondary" placeholder="Nhập mật khẩu" required>
                            </div>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-warning btn-lg fw-bold text-dark">
                                ĐĂNG NHẬP NGAY
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-3">
                        <span class="text-muted">Chưa có tài khoản?</span>
                        <a href="/register" class="text-warning text-decoration-none fw-bold ms-1">Đăng ký thành viên</a>
                    </div>
                </div>

                <!-- Account Demo Helper -->
                <div class="card-footer border-secondary bg-black p-3">
                    <p class="text-muted small mb-2 fw-bold"><i class="fa-solid fa-key me-1 text-warning"></i> Tài khoản thử nghiệm (Seed Data):</p>
                    <div class="d-flex justify-content-between text-muted small flex-wrap gap-2">
                        <span><strong>Admin:</strong> <code>admin</code> / <code>123456#</code></span>
                        <span><strong>Staff:</strong> <code>staff01</code> / <code>123456@</code></span>
                        <span><strong>User:</strong> <code>customer01</code> / <code>123456!</code></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>