<?php
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';

$cinemas = $cinemas ?? [];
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
                <a href="/admin/cinemas" class="list-group-item list-group-item-action active bg-warning border-warning text-dark fw-bold">
                    <i class="fa-solid fa-building me-2"></i> Cụm Rạp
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
                        <i class="fa-solid fa-building me-2"></i>Quản Lý Cụm Rạp Chiếu
                    </h2>
                    <p class="text-muted mb-0">Hệ thống các rạp HiunxStar trên toàn quốc</p>
                </div>

                <button class="btn btn-warning fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#addCinemaForm">
                    <i class="fa-solid fa-plus me-1"></i>Thêm Rạp Mới
                </button>
            </div>

            <?php if ($flashSuccess): ?>
                <div class="alert alert-success border-0 mb-4"><?= htmlspecialchars($flashSuccess) ?></div>
            <?php endif; ?>
            <?php if ($flashError): ?>
                <div class="alert alert-danger border-0 mb-4"><?= htmlspecialchars($flashError) ?></div>
            <?php endif; ?>

            <!-- Add Cinema Form (Collapsible) -->
            <div class="collapse mb-4" id="addCinemaForm">
                <div class="card bg-dark text-light border-warning shadow-lg p-4">
                    <h4 class="text-warning fw-bold mb-3"><i class="fa-solid fa-building-circle-check me-2"></i>Thêm Cụm Rạp Chiếu Mới</h4>
                    <form method="POST" action="/admin/cinemas">
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label text-warning small fw-bold">Tên rạp *</label>
                                <input type="text" name="ten_rap" class="form-control bg-dark text-light border-secondary" placeholder="VD: HiunxStar Đà Nẵng" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label text-warning small fw-bold">Địa chỉ chi nhánh *</label>
                                <input type="text" name="dia_chi" class="form-control bg-dark text-light border-secondary" placeholder="Số nhà, đường, quận, thành phố" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-warning small fw-bold">Hotline *</label>
                                <input type="text" name="hotline" class="form-control bg-dark text-light border-secondary" placeholder="1900 xxxx" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-outline-secondary text-light" data-bs-toggle="collapse" data-bs-target="#addCinemaForm">Hủy bỏ</button>
                            <button type="submit" class="btn btn-warning fw-bold text-dark px-4">Lưu Cụm Rạp</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Cinemas Table -->
            <div class="card bg-dark border-secondary shadow-sm overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Mã Rạp</th>
                                <th>Tên Cụm Rạp</th>
                                <th>Địa Chỉ</th>
                                <th>Hotline</th>
                                <th>Số Phòng Chiếu</th>
                                <th class="text-end">Chi Tiết</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cinemas as $c): ?>
                                <tr>
                                    <td><strong class="text-warning">#<?= htmlspecialchars($c['MaRap']) ?></strong></td>
                                    <td>
                                        <div class="fw-bold text-light"><?= htmlspecialchars($c['TenRap']) ?></div>
                                    </td>
                                    <td><?= htmlspecialchars($c['DiaChi']) ?></td>
                                    <td>
                                        <i class="fa-solid fa-phone me-1 text-muted small"></i>
                                        <?= htmlspecialchars($c['Hotline']) ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary"><?= htmlspecialchars($c['SoPhongChieu'] ?? '0') ?> phòng</span>
                                    </td>
                                    <td class="text-end">
                                        <a href="/admin/rooms?cinema_id=<?= $c['MaRap'] ?>" class="btn btn-outline-warning btn-sm">
                                            Xem phòng chiếu
                                        </a>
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
