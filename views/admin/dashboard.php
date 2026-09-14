<?php
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';

$stats = $stats ?? [
    'totalRevenue' => 0,
    'totalTickets' => 0,
    'activeMovies' => 0,
    'totalCustomers' => 0,
    'recentBookings' => []
];
?>

<div class="container-fluid mt-4 px-4">
    <div class="row">
        <!-- Admin Sidebar -->
        <div class="col-lg-2 col-md-3 mb-4">
            <div class="list-group shadow-sm">
                <a href="/admin" class="list-group-item list-group-item-action active bg-warning border-warning text-dark fw-bold">
                    <i class="fa-solid fa-gauge-high me-2"></i> Tổng Quan
                </a>
                <a href="/admin/movies" class="list-group-item list-group-item-action bg-dark text-light border-secondary">
                    <i class="fa-solid fa-film me-2 text-warning"></i> Quản Lý Phim
                </a>
                <a href="/admin/showtimes" class="list-group-item list-group-item-action bg-dark text-light border-secondary">
                    <i class="fa-solid fa-calendar-days me-2 text-warning"></i> Suất Chiếu
                </a>
                <a href="/admin/cinemas" class="list-group-item list-group-item-action bg-dark text-light border-secondary">
                    <i class="fa-solid fa-building me-2 text-warning"></i> Cụm Rạp
                </a>
                <a href="/admin/rooms" class="list-group-item list-group-item-action bg-dark text-light border-secondary">
                    <i class="fa-solid fa-door-open me-2 text-warning"></i> Phòng Chiếu
                </a>
                <a href="/admin/seats" class="list-group-item list-group-item-action bg-dark text-light border-secondary">
                    <i class="fa-solid fa-couch me-2 text-warning"></i> Sơ Đồ Ghế
                </a>
                <a href="/admin/promotions" class="list-group-item list-group-item-action bg-dark text-light border-secondary">
                    <i class="fa-solid fa-gift me-2 text-warning"></i> Khuyến Mãi
                </a>
                <a href="/admin/employees" class="list-group-item list-group-item-action bg-dark text-light border-secondary">
                    <i class="fa-solid fa-users-gear me-2 text-warning"></i> Nhân Viên
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-10 col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <div>
                    <h2 class="text-warning fw-bold text-uppercase mb-1">
                        <i class="fa-solid fa-gauge-high me-2"></i>Bảng Điều Khiển Quản Trị
                    </h2>
                    <p class="text-muted mb-0">Thống kê dữ liệu thực tế từ cơ sở dữ liệu SQL Server</p>
                </div>
                <div class="text-muted small">
                    <i class="fa-regular fa-clock me-1"></i> Cập nhật: <?= date('d/m/Y H:i') ?>
                </div>
            </div>

            <!-- Stats Widgets -->
            <div class="row g-4 mb-4">
                <div class="col-xl-3 col-sm-6">
                    <div class="card bg-dark border-secondary shadow-sm p-3">
                        <div class="d-flex align-items-center">
                            <div class="p-3 bg-success bg-opacity-25 rounded-circle me-3">
                                <i class="fa-solid fa-coins fa-2x text-success"></i>
                            </div>
                            <div>
                                <span class="text-muted small text-uppercase">Doanh Thu Đã Thu</span>
                                <h3 class="text-success fw-bold mb-0">
                                    <?= number_format((float) $stats['totalRevenue'], 0, ',', '.') ?> đ
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-6">
                    <div class="card bg-dark border-secondary shadow-sm p-3">
                        <div class="d-flex align-items-center">
                            <div class="p-3 bg-primary bg-opacity-25 rounded-circle me-3">
                                <i class="fa-solid fa-ticket fa-2x text-primary"></i>
                            </div>
                            <div>
                                <span class="text-muted small text-uppercase">Tổng Vé Đã Bán</span>
                                <h3 class="text-primary fw-bold mb-0">
                                    <?= number_format((int) $stats['totalTickets']) ?> vé
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-6">
                    <div class="card bg-dark border-secondary shadow-sm p-3">
                        <div class="d-flex align-items-center">
                            <div class="p-3 bg-warning bg-opacity-25 rounded-circle me-3">
                                <i class="fa-solid fa-film fa-2x text-warning"></i>
                            </div>
                            <div>
                                <span class="text-muted small text-uppercase">Phim Đang Chiếu</span>
                                <h3 class="text-warning fw-bold mb-0">
                                    <?= number_format((int) $stats['activeMovies']) ?> phim
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-6">
                    <div class="card bg-dark border-secondary shadow-sm p-3">
                        <div class="d-flex align-items-center">
                            <div class="p-3 bg-info bg-opacity-25 rounded-circle me-3">
                                <i class="fa-solid fa-users fa-2x text-info"></i>
                            </div>
                            <div>
                                <span class="text-muted small text-uppercase">Khách Hàng Đăng Ký</span>
                                <h3 class="text-info fw-bold mb-0">
                                    <?= number_format((int) $stats['totalCustomers']) ?> người
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Bookings Table -->
            <div class="card bg-dark border-secondary shadow-sm overflow-hidden mb-4">
                <div class="card-header border-secondary bg-black py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-light">
                        <i class="fa-solid fa-clock-rotate-left me-2 text-warning"></i>Đơn Đặt Vé Gần Đây
                    </h5>
                    <span class="badge bg-secondary">Top 8 đơn mới nhất</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Mã Đặt Vé</th>
                                    <th>Khách Hàng</th>
                                    <th>Phim Chiếu</th>
                                    <th>Thời Gian Chiếu</th>
                                    <th>Tổng Tiền</th>
                                    <th>Trạng Thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($stats['recentBookings'])): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            Chưa có đơn đặt vé nào.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($stats['recentBookings'] as $rb): ?>
                                        <tr>
                                            <td>
                                                <strong class="text-warning">#<?= htmlspecialchars($rb['MaDatVe']) ?></strong>
                                            </td>
                                            <td>
                                                <span class="text-light fw-semibold"><?= htmlspecialchars($rb['TenKhachHang']) ?></span>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($rb['TenPhim'] ?? 'Chưa xác định') ?>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($rb['NgayChieu'] ?? '') ?> 
                                                <small class="text-muted"><?= htmlspecialchars(substr($rb['GioBatDau'] ?? '', 0, 5)) ?></small>
                                            </td>
                                            <td>
                                                <span class="text-warning fw-bold">
                                                    <?= number_format((float) $rb['TongTien'], 0, ',', '.') ?> đ
                                                </span>
                                            </td>
                                            <td>
                                                <?php
                                                $st = $rb['TrangThai'];
                                                $badgeClass = 'bg-secondary';
                                                if ($st === 'Đã thanh toán') $badgeClass = 'bg-success';
                                                elseif ($st === 'Chờ thanh toán') $badgeClass = 'bg-warning text-dark';
                                                elseif ($st === 'Đã hủy') $badgeClass = 'bg-danger';
                                                ?>
                                                <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($st) ?></span>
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
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
