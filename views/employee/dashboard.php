<?php
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';

$currentUser = Auth::user();
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="text-warning fw-bold text-uppercase mb-1">
                <i class="fa-solid fa-id-card-clip me-2"></i>Khu Vực Nhân Viên Bán Vé
            </h2>
            <p class="text-muted mb-0">Xin chào, <strong><?= htmlspecialchars($currentUser['HoTen'] ?? $currentUser['TenDangNhap']) ?></strong></p>
        </div>

        <div>
            <span class="badge bg-warning text-dark px-3 py-2 fs-6 fw-bold">STAFF PORTAL</span>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card bg-dark text-light border-secondary shadow-sm p-4 text-center">
                <i class="fa-solid fa-users fa-3x text-info mb-3"></i>
                <h6 class="text-muted">Tổng Khách Hàng Trong Hệ Thống</h6>
                <h2 class="text-info fw-bold mb-3"><?= number_format($totalCustomers) ?></h2>
                <div>
                    <a href="/staff/customers" class="btn btn-outline-info btn-sm px-3">
                        Xem danh sách khách hàng <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card bg-dark text-light border-secondary shadow-sm p-4 text-center">
                <i class="fa-solid fa-ticket fa-3x text-warning mb-3"></i>
                <h6 class="text-muted">Tổng Đơn Đặt Vé Khách Hàng</h6>
                <h2 class="text-warning fw-bold mb-3"><?= number_format($totalBookings) ?></h2>
                <div>
                    <a href="/staff/bookings" class="btn btn-warning btn-sm fw-bold text-dark px-3">
                        Quản lý & Thanh toán vé <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Instructions / Shortcuts -->
    <div class="card bg-dark text-light border-secondary shadow-sm">
        <div class="card-header border-secondary bg-black py-3">
            <h5 class="mb-0 text-light"><i class="fa-solid fa-circle-question me-2 text-warning"></i>Nghiệp Vụ Hỗ Trợ Khách Hàng Tại Quầy</h5>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="p-3 bg-black rounded border border-secondary h-100">
                        <h6 class="text-warning fw-bold"><i class="fa-solid fa-cash-register me-2"></i>1. Thu Tiền & Xác Nhận</h6>
                        <p class="text-muted small mb-0">Khi khách hàng cung cấp Mã Đặt Vé tại quầy, tra cứu trong danh sách đặt vé và bấm <strong>Thanh toán</strong> để hoàn tất.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-black rounded border border-secondary h-100">
                        <h6 class="text-danger fw-bold"><i class="fa-solid fa-ban me-2"></i>2. Hủy Vé Khách Hàng</h6>
                        <p class="text-muted small mb-0">Nếu khách hàng yêu cầu hủy đơn, thực hiện <strong>Hủy vé</strong>. Hệ thống sẽ tự động hoàn lại trạng thái ghế trống.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-black rounded border border-secondary h-100">
                        <h6 class="text-info fw-bold"><i class="fa-solid fa-user-plus me-2"></i>3. Tra Cứu Khách Hàng</h6>
                        <p class="text-muted small mb-0">Tra cứu số điện thoại, điểm tích lũy của khách hàng thân thiết để áp dụng các chương trình ưu đãi.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>