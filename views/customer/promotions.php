<?php
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';

$promotions = $promotions ?? [];
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="text-warning fw-bold text-uppercase mb-1">
                <i class="fa-solid fa-gift me-2"></i>Chương Trình Khuyến Mãi & Ưu Đãi
            </h2>
            <p class="text-muted mb-0">Tận hưởng những ưu đãi giá vé xem phim tốt nhất tại HiunxStar</p>
        </div>

        <a href="/movies" class="btn btn-warning fw-bold text-dark">
            <i class="fa-solid fa-ticket me-1"></i>Đặt vé ngay
        </a>
    </div>

    <?php if (empty($promotions)): ?>
        <div class="card bg-dark border-secondary p-5 text-center my-5 shadow">
            <i class="fa-solid fa-tags fa-3x text-muted mb-3"></i>
            <h4 class="text-light">Hiện chưa có chương trình ưu đãi mới</h4>
            <p class="text-muted">Các sự kiện khuyến mãi sẽ sớm được cập nhật trên website.</p>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($promotions as $pm): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card bg-dark text-light border-secondary shadow-sm h-100 position-relative overflow-hidden">
                        <div class="card-header border-secondary bg-black py-3 d-flex justify-content-between align-items-center">
                            <span class="badge bg-danger fs-6 px-3 py-2">
                                GIẢM <?= htmlspecialchars($pm['PhanTramGiam']) ?>%
                            </span>
                            <span class="badge bg-secondary">
                                <?= htmlspecialchars($pm['TrangThai'] ?? 'Đang áp dụng') ?>
                            </span>
                        </div>

                        <div class="card-body p-4 d-flex flex-column">
                            <h4 class="text-warning fw-bold mb-3"><?= htmlspecialchars($pm['TenKhuyenMai']) ?></h4>

                            <div class="text-muted small mb-4">
                                <div class="mb-2">
                                    <i class="fa-regular fa-calendar-check me-2 text-warning"></i>
                                    <strong>Bắt đầu:</strong> <?= htmlspecialchars($pm['NgayBatDau']) ?>
                                </div>
                                <div>
                                    <i class="fa-regular fa-calendar-xmark me-2 text-warning"></i>
                                    <strong>Kết thúc:</strong> <?= htmlspecialchars($pm['NgayKetThuc']) ?>
                                </div>
                            </div>

                            <div class="alert alert-dark border-secondary small text-muted mb-4 mt-auto">
                                <i class="fa-solid fa-circle-info me-1 text-warning"></i>
                                Nhập hoặc chọn mã <strong>#<?= htmlspecialchars($pm['MaKhuyenMai']) ?></strong> tại bước thanh toán để được áp dụng giảm giá.
                            </div>

                            <a href="/movies" class="btn btn-outline-warning w-100 fw-bold">
                                Áp Dụng Ngay
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
