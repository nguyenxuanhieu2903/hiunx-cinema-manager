<?php
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';

$customers = $customers ?? [];
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="text-warning fw-bold text-uppercase mb-1">
                <i class="fa-solid fa-users me-2"></i>Danh Sách Khách Hàng HiunxStar
            </h2>
            <p class="text-muted mb-0">Quản lý hồ sơ khách hàng và điểm tích lũy thành viên</p>
        </div>

        <a href="/staff" class="btn btn-outline-light btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i>Quay lại Staff Dashboard
        </a>
    </div>

    <div class="card bg-dark text-light border-secondary shadow-lg overflow-hidden">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Mã KH</th>
                        <th>Họ Và Tên</th>
                        <th>Số Điện Thoại</th>
                        <th>Email</th>
                        <th>Điểm Tích Lũy</th>
                        <th>Hạng Thành Viên</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($customers)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Chưa có dữ liệu khách hàng.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($customers as $c): ?>
                            <tr>
                                <td><strong class="text-warning">#<?= htmlspecialchars($c['MaKhachHang']) ?></strong></td>
                                <td>
                                    <div class="fw-bold text-light"><?= htmlspecialchars($c['HoTen']) ?></div>
                                </td>
                                <td>
                                    <i class="fa-solid fa-phone me-1 text-muted small"></i>
                                    <?= htmlspecialchars($c['SoDienThoai']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($c['Email'] ?? 'Chưa đăng ký') ?>
                                </td>
                                <td>
                                    <span class="badge bg-warning text-dark fw-bold">
                                        <?= number_format((int) $c['DiemTichLuy']) ?> điểm
                                    </span>
                                </td>
                                <td>
                                    <?php if ($c['DiemTichLuy'] >= 100): ?>
                                        <span class="badge bg-danger">VIP GOLD</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">STANDARD</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>