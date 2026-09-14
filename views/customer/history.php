<?php
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';

$bookings = $bookings ?? [];
$isAdminOrStaff = $isAdminOrStaff ?? false;
$userRole = $userRole ?? '';
$currentUser = $currentUser ?? [];
$searchKeyword = $searchKeyword ?? '';
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="text-warning fw-bold text-uppercase mb-0">
                    <i class="fa-solid fa-clock-rotate-left me-2"></i><?= $isAdminOrStaff ? 'Lịch Sử & Quản Lý Đơn Đặt Vé' : 'Lịch Sử Đặt Vé Của Tôi' ?>
                </h2>
                <?php if ($isAdminOrStaff): ?>
                    <span class="badge bg-warning text-dark fw-bold">
                        <i class="fa-solid fa-shield-halved me-1"></i><?= htmlspecialchars($userRole) ?>
                    </span>
                <?php endif; ?>
            </div>
            <p class="text-muted mb-0">
                <?= $isAdminOrStaff 
                    ? 'Xem toàn bộ đơn đặt vé trong hệ thống hoặc tra cứu theo Mã vé, Tên, Số điện thoại' 
                    : 'Danh sách các vé xem phim đã đặt của tài khoản <strong>' . htmlspecialchars($currentUser['HoTen'] ?? $currentUser['TenDangNhap'] ?? '') . '</strong>' ?>
            </p>
        </div>

        <div class="d-flex gap-2">
            <?php if ($userRole === 'ADMIN'): ?>
                <a href="/admin" class="btn btn-outline-warning btn-sm fw-bold">
                    <i class="fa-solid fa-gauge-high me-1"></i>Trang Quản Trị
                </a>
            <?php endif; ?>
            <a href="/movies" class="btn btn-warning fw-bold text-dark btn-sm">
                <i class="fa-solid fa-plus me-1"></i>Đặt vé phim mới
            </a>
        </div>
    </div>

    <!-- Hộp tìm kiếm nghiệp vụ dành riêng cho ADMIN / STAFF -->
    <?php if ($isAdminOrStaff): ?>
        <div class="card bg-dark border-warning shadow-sm p-4 mb-4">
            <form method="GET" action="/history" class="row g-3 align-items-end">
                <div class="col-md-9">
                    <label class="form-label text-warning small fw-bold">
                        <i class="fa-solid fa-magnifying-glass me-1"></i>Tra cứu nhanh đơn đặt vé khách hàng:
                    </label>
                    <input type="text" name="search" class="form-control bg-black text-light border-secondary" 
                           placeholder="Nhập Mã đặt vé (VD: 40025) hoặc Số điện thoại, Tên khách hàng..." 
                           value="<?= htmlspecialchars($searchKeyword) ?>">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-warning w-100 fw-bold text-dark">
                        <i class="fa-solid fa-filter me-1"></i>Tra Cứu
                    </button>
                    <?php if ($searchKeyword !== ''): ?>
                        <a href="/history" class="btn btn-outline-secondary">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    <?php endif; ?>

    <?php if (empty($bookings)): ?>
        <div class="card bg-dark border-secondary p-5 text-center my-4 shadow">
            <i class="fa-solid fa-ticket-simple fa-4x text-muted mb-3"></i>
            <h4 class="text-light">
                <?= $searchKeyword !== '' ? 'Không tìm thấy đơn vé nào khớp với từ khóa: "' . htmlspecialchars($searchKeyword) . '"' : 'Chưa có đơn đặt vé nào' ?>
            </h4>
            <p class="text-muted">
                <?= $isAdminOrStaff 
                    ? 'Hãy thử nhập mã đặt vé hoặc số điện thoại khác để tìm kiếm.' 
                    : 'Hãy chọn ngay một bộ phim hấp dẫn để trải nghiệm thế giới điện ảnh đỉnh cao tại HiunxStar!' ?>
            </p>
            <div>
                <?php if ($isAdminOrStaff && $searchKeyword !== ''): ?>
                    <a href="/history" class="btn btn-outline-warning fw-bold px-4 me-2">Xem tất cả vé</a>
                <?php endif; ?>
                <a href="/movies" class="btn btn-warning fw-bold px-4">Đặt vé ngay bây giờ</a>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($bookings as $bk): ?>
                <div class="col-lg-6">
                    <div class="card bg-dark text-light border-secondary shadow-sm h-100">
                        <div class="card-header border-secondary d-flex justify-content-between align-items-center py-3">
                            <span class="text-warning fw-bold fs-5">
                                <i class="fa-solid fa-ticket me-2"></i>#<?= htmlspecialchars($bk['MaDatVe']) ?>
                            </span>
                            <?php
                            $status = $bk['TrangThai'];
                            $badgeClass = 'bg-secondary';
                            if ($status === 'Đã thanh toán') $badgeClass = 'bg-success';
                            elseif ($status === 'Chờ thanh toán') $badgeClass = 'bg-warning text-dark';
                            elseif ($status === 'Đã hủy') $badgeClass = 'bg-danger';
                            ?>
                            <span class="badge <?= $badgeClass ?> fs-6"><?= htmlspecialchars($status) ?></span>
                        </div>

                        <div class="card-body p-4">
                            <?php if ($isAdminOrStaff && !empty($bk['TenKhachHang'])): ?>
                                <div class="mb-3 p-2 rounded border border-secondary small d-flex justify-content-between align-items-center" style="background: rgba(255,255,255,0.05);">
                                    <span><i class="fa-solid fa-user me-1 text-warning"></i>Khách: <strong><?= htmlspecialchars($bk['TenKhachHang']) ?></strong></span>
                                    <span><i class="fa-solid fa-phone me-1 text-info"></i><?= htmlspecialchars($bk['SoDienThoai']) ?></span>
                                </div>
                            <?php endif; ?>

                            <h4 class="text-light fw-bold mb-2"><?= htmlspecialchars($bk['TenPhim'] ?? 'Phim HiunxStar') ?></h4>
                            
                            <div class="text-muted small mb-3">
                                <i class="fa-solid fa-building me-1 text-warning"></i>
                                <?= htmlspecialchars($bk['TenRap'] ?? 'HiunxStar') ?> - <?= htmlspecialchars($bk['TenPhong'] ?? 'Phòng chiếu') ?>
                            </div>

                            <div class="row g-2 mb-3 bg-black p-3 rounded border border-secondary">
                                <div class="col-6">
                                    <span class="text-muted small d-block">Suất chiếu:</span>
                                    <strong class="text-light">
                                        <?= htmlspecialchars(substr($bk['GioBatDau'] ?? '', 0, 5)) ?> (<?= htmlspecialchars($bk['NgayChieu'] ?? '') ?>)
                                    </strong>
                                </div>
                                <div class="col-6 text-end">
                                    <span class="text-muted small d-block">Tổng tiền:</span>
                                    <h5 class="text-warning fw-bold mb-0">
                                        <?= number_format((float) $bk['TongTien'], 0, ',', '.') ?> đ
                                    </h5>
                                </div>
                            </div>

                            <div class="mb-3">
                                <span class="text-muted small d-block mb-1">Danh sách ghế:</span>
                                <div class="d-flex flex-wrap gap-1">
                                    <?php foreach ($bk['Ghe'] as $g): ?>
                                        <span class="badge bg-secondary p-2"><?= htmlspecialchars($g) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="text-muted small border-top border-secondary pt-2">
                                <i class="fa-regular fa-clock me-1"></i> Thời gian đặt: <?= htmlspecialchars($bk['ThoiGianDat']) ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
