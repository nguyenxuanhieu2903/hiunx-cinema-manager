<?php
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card bg-dark text-light border-danger shadow-lg">
                <div class="card-header bg-danger text-white text-center py-3">
                    <h4 class="mb-0"><i class="fa-solid fa-ban me-2"></i>HỦY ĐƠN ĐẶT VÉ THÀNH CÔNG</h4>
                </div>
                <div class="card-body p-4 text-center">
                    <div class="mb-4">
                        <i class="fa-solid fa-circle-check text-danger fa-4x mb-3"></i>
                        <p class="lead">Đơn đặt vé đã được chuyển sang trạng thái <strong>Đã hủy</strong>.</p>
                        <p class="text-muted small">Các ghế liên quan đã được giải phóng thành trạng thái <strong>Trống</strong> trong hệ thống.</p>
                    </div>

                    <ul class="list-group list-group-flush bg-transparent text-start mb-4">
                        <li class="list-group-item bg-transparent text-light border-secondary d-flex justify-content-between">
                            <span>Mã đơn đặt vé:</span>
                            <strong class="text-warning">#<?= htmlspecialchars($booking['MaDatVe'] ?? '') ?></strong>
                        </li>
                        <li class="list-group-item bg-transparent text-light border-secondary d-flex justify-content-between">
                            <span>Trạng thái cập nhật:</span>
                            <span class="badge bg-danger"><?= htmlspecialchars($booking['TrangThai'] ?? 'Đã hủy') ?></span>
                        </li>
                    </ul>

                    <div class="d-grid gap-2">
                        <a href="/staff/bookings" class="btn btn-warning fw-bold">
                            <i class="fa-solid fa-arrow-left me-2"></i>Quay lại Quản lý Đặt Vé
                        </a>
                        <a href="/staff" class="btn btn-outline-light">
                            <i class="fa-solid fa-gauge-high me-2"></i>Về Staff Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
