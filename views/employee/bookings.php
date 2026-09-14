<?php
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';

$bookings = $bookings ?? [];
?>

<div class="container-fluid my-5 px-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="text-warning fw-bold text-uppercase mb-1">
                <i class="fa-solid fa-ticket-simple me-2"></i>Quản Lý Đơn Đặt Vé (Staff)
            </h2>
            <p class="text-muted mb-0">Theo dõi, xác nhận thanh toán trực tiếp hoặc hủy vé cho khách hàng</p>
        </div>

        <div class="d-flex gap-2">
            <a href="/staff" class="btn btn-outline-light btn-sm">
                <i class="fa-solid fa-gauge-high me-1"></i>Staff Dashboard
            </a>
            <a href="/staff/customers" class="btn btn-outline-warning btn-sm">
                <i class="fa-solid fa-users me-1"></i>Khách hàng
            </a>
        </div>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger border-0 d-flex align-items-center mb-4" role="alert">
            <i class="fa-solid fa-circle-exclamation me-2 fs-5"></i>
            <div><?= htmlspecialchars($error) ?></div>
        </div>
    <?php endif; ?>

    <div class="card bg-dark text-light border-secondary shadow-lg overflow-hidden">
        <div class="card-header border-secondary bg-black py-3">
            <h5 class="mb-0 text-light"><i class="fa-solid fa-list me-2 text-warning"></i>Danh Sách Đơn Vé</h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Mã Đặt Vé</th>
                            <th>Khách Hàng</th>
                            <th>Phim</th>
                            <th>Rạp / Phòng</th>
                            <th>Suất Chiếu</th>
                            <th>Ghế / Loại Vé</th>
                            <th>Tổng Tiền</th>
                            <th>Trạng Thái</th>
                            <th class="text-end">Hành Động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($bookings)): ?>
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    Chưa có đơn đặt vé nào trong hệ thống.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($bookings as $bk): ?>
                                <tr>
                                    <td>
                                        <strong class="text-warning">#<?= htmlspecialchars($bk['MaDatVe']) ?></strong>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-light"><?= htmlspecialchars($bk['HoTen']) ?></div>
                                        <small class="text-muted"><?= htmlspecialchars($bk['SoDienThoai']) ?></small>
                                    </td>
                                    <td>
                                        <span class="text-light fw-semibold"><?= htmlspecialchars($bk['TenPhim']) ?></span>
                                    </td>
                                    <td>
                                        <div><?= htmlspecialchars($bk['TenRap']) ?></div>
                                        <small class="text-muted"><?= htmlspecialchars($bk['TenPhong']) ?></small>
                                    </td>
                                    <td>
                                        <div><?= htmlspecialchars($bk['NgayChieu']) ?></div>
                                        <span class="badge bg-secondary"><?= htmlspecialchars(substr($bk['GioBatDau'], 0, 5)) ?></span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">Ghế: <?= htmlspecialchars($bk['HangGhe'] . $bk['SoGhe']) ?></span>
                                        <div class="small text-muted"><?= htmlspecialchars($bk['TenLoaiVe']) ?></div>
                                    </td>
                                    <td>
                                        <span class="text-warning fw-bold">
                                            <?= number_format((float) $bk['TongTien'], 0, ',', '.') ?> đ
                                        </span>
                                    </td>
                                    <td>
                                        <?php
                                        $st = $bk['TrangThai'];
                                        $badge = 'bg-secondary';
                                        if ($st === 'Đã thanh toán') $badge = 'bg-success';
                                        elseif ($st === 'Chờ thanh toán') $badge = 'bg-warning text-dark';
                                        elseif ($st === 'Đã hủy') $badge = 'bg-danger';
                                        ?>
                                        <span class="badge <?= $badge ?>"><?= htmlspecialchars($st) ?></span>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-flex justify-content-end gap-1">
                                            <?php if ($bk['TrangThai'] === 'Chờ thanh toán'): ?>
                                                <a href="/staff/payment?booking_id=<?= $bk['MaDatVe'] ?>" class="btn btn-success btn-sm fw-bold">
                                                    <i class="fa-solid fa-money-bill-wave me-1"></i>Thanh toán
                                                </a>
                                            <?php endif; ?>

                                            <?php if ($bk['TrangThai'] === 'Chờ thanh toán' || $bk['TrangThai'] === 'Đã thanh toán'): ?>
                                                <form method="POST" action="/staff/cancel-booking" onsubmit="return confirm('Xác nhận hủy vé đơn #<?= $bk['MaDatVe'] ?>? Ghế sẽ được giải phóng lập tức.');">
                                                    <input type="hidden" name="booking_id" value="<?= htmlspecialchars($bk['MaDatVe']) ?>">
                                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                                        <i class="fa-solid fa-ban me-1"></i>Hủy
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>