<?php
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';

$showtimes = $showtimes ?? [];
$posterUrl = 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=800&auto=format&fit=crop';
?>

<div class="container my-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/" class="text-warning text-decoration-none">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="/movies" class="text-warning text-decoration-none">Phim</a></li>
            <li class="breadcrumb-item active text-light" aria-current="page"><?= htmlspecialchars($movie['TenPhim']) ?></li>
        </ol>
    </nav>

    <!-- Movie Overview Card -->
    <div class="card bg-dark text-light border-secondary shadow-lg mb-5 overflow-hidden">
        <div class="row g-0">
            <div class="col-md-4">
                <img src="<?= htmlspecialchars($posterUrl) ?>" alt="<?= htmlspecialchars($movie['TenPhim']) ?>" class="img-fluid h-100 w-100 object-fit-cover" style="min-height: 400px; max-height: 500px;">
            </div>
            <div class="col-md-8 p-4 p-lg-5 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-danger fs-6"><?= htmlspecialchars($movie['DoTuoi']) ?>+</span>
                        <span class="badge bg-warning text-dark fs-6 fw-bold"><?= htmlspecialchars($movie['TrangThaiPhim']) ?></span>
                    </div>

                    <h1 class="display-5 fw-bold text-warning mb-3"><?= htmlspecialchars($movie['TenPhim']) ?></h1>

                    <div class="row g-3 mb-4 text-muted">
                        <div class="col-sm-6">
                            <i class="fa-solid fa-tags me-2 text-warning"></i>
                            <strong>Thể loại:</strong> <?= htmlspecialchars($movie['TheLoai']) ?>
                        </div>
                        <div class="col-sm-6">
                            <i class="fa-regular fa-clock me-2 text-warning"></i>
                            <strong>Thời lượng:</strong> <?= htmlspecialchars($movie['ThoiLuong']) ?> phút
                        </div>
                        <div class="col-sm-6">
                            <i class="fa-solid fa-user-tie me-2 text-warning"></i>
                            <strong>Đạo diễn:</strong> <?= htmlspecialchars($movie['DaoDien'] ?? 'Đang cập nhật') ?>
                        </div>
                        <div class="col-sm-6">
                            <i class="fa-regular fa-calendar-days me-2 text-warning"></i>
                            <strong>Khởi chiếu:</strong> <?= htmlspecialchars($movie['NgayKhoiChieu']) ?>
                        </div>
                    </div>

                    <h5 class="text-warning fw-bold mb-2">Nội Dung Phim</h5>
                    <p class="text-light leading-relaxed mb-4">
                        <?= nl2br(htmlspecialchars($movie['MoTaPhim'] ?? 'Chưa có mô tả chi tiết cho bộ phim này.')) ?>
                    </p>
                </div>

                <div>
                    <a href="#showtimes-section" class="btn btn-warning btn-lg fw-bold px-4 text-dark shadow">
                        <i class="fa-solid fa-ticket me-2"></i>MUA VÉ XEM PHIM
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Showtimes for this movie -->
    <div id="showtimes-section" class="card bg-dark text-light border-secondary shadow-sm">
        <div class="card-header border-secondary bg-black py-3">
            <h4 class="mb-0 text-warning fw-bold">
                <i class="fa-solid fa-calendar-check me-2"></i>Lịch Chiếu Phim: <?= htmlspecialchars($movie['TenPhim']) ?>
            </h4>
        </div>

        <div class="card-body p-0">
            <?php if (empty($showtimes)): ?>
                <div class="p-5 text-center text-muted">
                    <i class="fa-regular fa-calendar-xmark fa-3x mb-3 text-secondary"></i>
                    <p class="mb-0">Hiện chưa có suất chiếu sắp tới cho bộ phim này.</p>
                    <a href="/showtimes" class="btn btn-outline-warning btn-sm mt-3">Xem toàn bộ lịch chiếu khác</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Mã Suất</th>
                                <th>Ngày Chiếu</th>
                                <th>Giờ Bắt Đầu</th>
                                <th>Giờ Kết Thúc</th>
                                <th>Trạng Thái</th>
                                <th class="text-end">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($showtimes as $st): ?>
                                <tr>
                                    <td><strong class="text-warning">#<?= htmlspecialchars($st['MaSuatChieu']) ?></strong></td>
                                    <td><?= htmlspecialchars($st['NgayChieu']) ?></td>
                                    <td><span class="badge bg-secondary fs-6"><?= htmlspecialchars(substr($st['GioBatDau'], 0, 5)) ?></span></td>
                                    <td><?= htmlspecialchars(substr($st['GioKetThuc'], 0, 5)) ?></td>
                                    <td>
                                        <span class="badge bg-success">
                                            <?= htmlspecialchars($st['TrangThaiSuatChieu']) ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="/seats?showtime_id=<?= $st['MaSuatChieu'] ?>" class="btn btn-warning btn-sm fw-bold text-dark">
                                            <i class="fa-solid fa-chair me-1"></i>Chọn Ghế
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>