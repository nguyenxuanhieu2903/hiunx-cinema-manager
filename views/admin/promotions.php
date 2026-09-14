<?php
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';

$promotions = $promotions ?? [];
$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);
?>

<div class="container-fluid mt-4 px-4">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 col-md-3 mb-4">
            <div class="list-group shadow-sm">
                <a href="/admin" class="list-group-item list-group-item-action bg-dark text-light border-secondary">
                    <i class="fa-solid fa-gauge-high me-2 text-warning"></i> Tổng Quan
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
                <a href="/admin/promotions" class="list-group-item list-group-item-action active bg-warning border-warning text-dark fw-bold">
                    <i class="fa-solid fa-gift me-2"></i> Khuyến Mãi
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
                        <i class="fa-solid fa-gift me-2"></i>Quản Lý Chương Trình Khuyến Mãi
                    </h2>
                    <p class="text-muted mb-0">Quản lý mã giảm giá và thời hạn áp dụng ưu đãi</p>
                </div>

                <button class="btn btn-warning fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#addPromoForm">
                    <i class="fa-solid fa-plus me-1"></i>Thêm Khuyến Mãi Mới
                </button>
            </div>

            <?php if ($flashSuccess): ?>
                <div class="alert alert-success border-0 mb-4"><?= htmlspecialchars($flashSuccess) ?></div>
            <?php endif; ?>
            <?php if ($flashError): ?>
                <div class="alert alert-danger border-0 mb-4"><?= htmlspecialchars($flashError) ?></div>
            <?php endif; ?>

            <!-- Add Promo Form (Collapsible) -->
            <div class="collapse mb-4" id="addPromoForm">
                <div class="card bg-dark text-light border-warning shadow-lg p-4">
                    <h4 class="text-warning fw-bold mb-3"><i class="fa-solid fa-ticket me-2"></i>Tạo Chương Trình Khuyến Mãi Mới</h4>
                    <form method="POST" action="/admin/promotions">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-warning small fw-bold">Tên chương trình ưu đãi *</label>
                                <input type="text" name="ten_khuyen_mai" class="form-control bg-dark text-light border-secondary" placeholder="VD: Khuyến Mãi Khai Trương 20%" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label text-warning small fw-bold">Phần trăm giảm (%) *</label>
                                <input type="number" step="0.1" name="phan_tram_giam" class="form-control bg-dark text-light border-secondary" placeholder="VD: 20" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label text-warning small fw-bold">Ngày bắt đầu *</label>
                                <input type="date" name="ngay_bat_dau" class="form-control bg-dark text-light border-secondary" value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label text-warning small fw-bold">Ngày kết thúc *</label>
                                <input type="date" name="ngay_ket_thuc" class="form-control bg-dark text-light border-secondary" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-outline-secondary text-light" data-bs-toggle="collapse" data-bs-target="#addPromoForm">Hủy bỏ</button>
                            <button type="submit" class="btn btn-warning fw-bold text-dark px-4">Lưu Khuyến Mãi</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Promotions Table -->
            <div class="card bg-dark border-secondary shadow-sm overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Mã KM</th>
                                <th>Tên Chương Trình</th>
                                <th>Mức Giảm Giá</th>
                                <th>Ngày Bắt Đầu</th>
                                <th>Ngày Kết Thúc</th>
                                <th>Trạng Thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($promotions as $p): ?>
                                <tr>
                                    <td><strong class="text-warning">#<?= htmlspecialchars($p['MaKhuyenMai']) ?></strong></td>
                                    <td>
                                        <div class="fw-bold text-light"><?= htmlspecialchars($p['TenKhuyenMai']) ?></div>
                                    </td>
                                    <td>
                                        <span class="badge bg-danger fs-6">
                                            GIẢM <?= htmlspecialchars($p['PhanTramGiam']) ?>%
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($p['NgayBatDau']) ?></td>
                                    <td><?= htmlspecialchars($p['NgayKetThuc']) ?></td>
                                    <td>
                                        <?php if ($p['TrangThai'] === 'Đang áp dụng'): ?>
                                            <span class="badge bg-success">Đang áp dụng</span>
                                        <?php elseif ($p['TrangThai'] === 'Sắp diễn ra'): ?>
                                            <span class="badge bg-info">Sắp diễn ra</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Đã kết thúc</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
