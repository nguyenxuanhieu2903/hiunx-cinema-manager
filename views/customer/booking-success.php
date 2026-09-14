<?php
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';

$booking = $booking ?? [];
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card bg-dark text-light border-warning shadow-lg ticket-voucher overflow-hidden">
                <div class="card-header bg-warning text-dark text-center py-4">
                    <div class="display-6 fw-bold mb-1">
                        <i class="fa-solid fa-circle-check me-2 text-success"></i>ĐẶT VÉ THÀNH CÔNG!
                    </div>
                    <p class="mb-0 text-dark fw-semibold">Cảm ơn bạn đã lựa chọn HiunxStar</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="text-muted small text-uppercase letter-spacing-2">MÃ ĐƠN ĐẶT VÉ</div>
                        <h1 class="display-4 fw-bold text-warning mb-0">#<?= htmlspecialchars($booking['MaDatVe'] ?? '') ?></h1>
                        <span class="badge bg-success fs-6 mt-2 px-3 py-2">
                            <?= htmlspecialchars($booking['TrangThai'] ?? 'Chờ thanh toán') ?>
                        </span>
                    </div>

                    <div class="ticket-divider"></div>

                    <div class="row g-3 text-light mb-4">
                        <div class="col-6">
                            <span class="text-muted small d-block">Mã Khách Hàng</span>
                            <strong>#<?= htmlspecialchars($booking['MaKhachHang'] ?? '') ?></strong>
                        </div>
                        <div class="col-6 text-end">
                            <span class="text-muted small d-block">Thời Gian Đặt</span>
                            <strong><?= htmlspecialchars($booking['ThoiGianDat'] ?? date('Y-m-d H:i:s')) ?></strong>
                        </div>
                        <div class="col-6">
                            <span class="text-muted small d-block">Tiền Vé Gốc (Chưa giảm)</span>
                            <strong class="text-light"><?= number_format((float) ($subtotal ?? $booking['TongTien'] ?? 0), 0, ',', '.') ?> VNĐ</strong>
                        </div>
                        <div class="col-6 text-end">
                            <span class="text-muted small d-block">Khuyến Mãi Áp Dụng</span>
                            <strong><?= htmlspecialchars($booking['MaKhuyenMai'] ? 'Mã #' . $booking['MaKhuyenMai'] : 'Không áp dụng') ?></strong>
                        </div>
                        <div class="col-12 text-end pt-2 border-top border-secondary">
                            <span class="text-muted small d-block">Tổng Tiền Thực Trả (Sau Giảm)</span>
                            <h3 class="text-warning fw-bold mb-0">
                                <?= number_format((float) ($booking['TongTien'] ?? 0), 0, ',', '.') ?> VNĐ
                            </h3>
                        </div>
                    </div>

                    <div class="alert alert-dark border-secondary p-3 text-center text-muted small mb-4">
                        <i class="fa-solid fa-circle-info me-1 text-warning"></i>
                        Vui lòng đến quầy vé HiunxStar hoặc xuất trình mã <strong>#<?= htmlspecialchars($booking['MaDatVe'] ?? '') ?></strong> cho nhân viên soát vé trước giờ chiếu 15 phút.
                    </div>

                    <div class="d-grid gap-2">
                        <a href="/history" class="btn btn-warning fw-bold text-dark btn-lg">
                            <i class="fa-solid fa-clock-rotate-left me-2"></i>Xem Lịch Sử Đặt Vé Của Bạn
                        </a>
                        <a href="/movies" class="btn btn-outline-secondary text-light">
                            <i class="fa-solid fa-film me-2"></i>Tiếp tục khám phá phim
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>