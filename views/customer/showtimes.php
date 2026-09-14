<?php
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';

$showtimes = $showtimes ?? [];
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="text-warning fw-bold text-uppercase mb-1">
                <i class="fa-solid fa-calendar-days me-2"></i>Lịch Chiếu Phim Toàn Hệ Thống
            </h2>
            <p class="text-muted mb-0">Cập nhật lịch chiếu mới nhất và chọn ngay chỗ ngồi lý tưởng</p>
        </div>

        <a href="/movies" class="btn btn-outline-warning">
            <i class="fa-solid fa-film me-2"></i>Xem danh sách phim
        </a>
    </div>

    <?php if (empty($showtimes)): ?>
        <div class="card bg-dark border-secondary p-5 text-center my-5">
            <i class="fa-regular fa-calendar-xmark fa-3x text-muted mb-3"></i>
            <h4 class="text-light">Hiện chưa có suất chiếu khả dụng</h4>
            <p class="text-muted">Vui lòng quay lại sau để cập nhật lịch chiếu mới nhất.</p>
        </div>
    <?php else: ?>
        <div class="card bg-dark border-secondary shadow-lg overflow-hidden">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Mã Suất</th>
                            <th>Tên Phim</th>
                            <th>Phòng Chiếu</th>
                            <th>Ngày Chiếu</th>
                            <th>Giờ Chiếu</th>
                            <th>Trạng Thái</th>
                            <th class="text-end">Hành Động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($showtimes as $st): ?>
                            <tr>
                                <td>
                                    <strong class="text-warning">#<?= htmlspecialchars($st['MaSuatChieu']) ?></strong>
                                </td>
                                <td>
                                    <div class="fw-bold text-light"><?= htmlspecialchars($st['TenPhim']) ?></div>
                                    <small class="text-muted">Mã phim: <?= htmlspecialchars($st['MaPhim']) ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?= htmlspecialchars($st['TenPhong']) ?></span>
                                </td>
                                <td>
                                    <i class="fa-regular fa-calendar me-1 text-warning"></i>
                                    <?= htmlspecialchars($st['NgayChieu']) ?>
                                </td>
                                <td>
                                    <span class="badge bg-warning text-dark fw-bold fs-6">
                                        <?= htmlspecialchars(substr($st['GioBatDau'], 0, 5)) ?>
                                    </span>
                                    <small class="text-muted ms-1">đến <?= htmlspecialchars(substr($st['GioKetThuc'], 0, 5)) ?></small>
                                </td>
                                <td>
                                    <?php if ($st['TrangThaiSuatChieu'] === 'Đang chiếu'): ?>
                                        <span class="badge bg-success">Đang chiếu</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><?= htmlspecialchars($st['TrangThaiSuatChieu']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <a href="/seats?showtime_id=<?= urlencode($st['MaSuatChieu']) ?>" class="btn btn-warning btn-sm fw-bold text-dark px-3">
                                        <i class="fa-solid fa-chair me-1"></i>Chọn Ghế
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>