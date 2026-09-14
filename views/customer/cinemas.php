<?php
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';

$cinemas = $cinemas ?? [];
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="text-warning fw-bold text-uppercase mb-1">
                <i class="fa-solid fa-building me-2"></i>Hệ Thống Cụm Rạp HiunxStar
            </h2>
            <p class="text-muted mb-0">Không gian rạp chiếu hiện đại cùng trang thiết bị âm thanh đỉnh cao</p>
        </div>

        <a href="/showtimes" class="btn btn-warning fw-bold text-dark">
            <i class="fa-solid fa-calendar-days me-1"></i>Xem lịch chiếu
        </a>
    </div>

    <div class="row g-4">
        <?php foreach ($cinemas as $c): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card bg-dark text-light border-secondary shadow-sm h-100">
                    <div class="card-header border-secondary bg-black py-3">
                        <h4 class="text-warning fw-bold mb-0">
                            <i class="fa-solid fa-film me-2"></i><?= htmlspecialchars($c['TenRap']) ?>
                        </h4>
                    </div>

                    <div class="card-body p-4 d-flex flex-column">
                        <div class="mb-3">
                            <i class="fa-solid fa-location-dot me-2 text-warning"></i>
                            <strong>Địa chỉ:</strong>
                            <p class="text-muted mb-0 mt-1"><?= htmlspecialchars($c['DiaChi']) ?></p>
                        </div>

                        <div class="mb-3">
                            <i class="fa-solid fa-phone me-2 text-warning"></i>
                            <strong>Hotline:</strong>
                            <span class="text-light ms-1"><?= htmlspecialchars($c['Hotline']) ?></span>
                        </div>

                        <div class="mb-4">
                            <i class="fa-solid fa-door-open me-2 text-warning"></i>
                            <strong>Phòng chiếu:</strong>
                            <div class="d-flex flex-wrap gap-1 mt-2">
                                <?php if (!empty($c['Phongs'])): ?>
                                    <?php foreach ($c['Phongs'] as $p): ?>
                                        <span class="badge bg-secondary">
                                            <?= htmlspecialchars($p['TenPhong']) ?> (<?= htmlspecialchars($p['TongSoGhe']) ?> ghế)
                                        </span>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <span class="text-muted small">Đang cập nhật phòng chiếu</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="mt-auto">
                            <a href="/showtimes" class="btn btn-outline-warning w-100 fw-bold">
                                Xem Lịch Chiếu Tại Rạp Này
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
