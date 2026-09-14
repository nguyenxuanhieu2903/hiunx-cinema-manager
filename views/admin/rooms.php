<?php
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';

$rooms = $rooms ?? [];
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
                <a href="/admin/cinemas" class="list-group-item list-group-item-action bg-dark text-light border-secondary">
                    <i class="fa-solid fa-building me-2 text-warning"></i> Cụm Rạp
                </a>
                <a href="/admin/rooms" class="list-group-item list-group-item-action active bg-warning border-warning text-dark fw-bold">
                    <i class="fa-solid fa-door-open me-2"></i> Phòng Chiếu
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
                        <i class="fa-solid fa-door-open me-2"></i>Quản Lý Phòng Chiếu
                    </h2>
                    <p class="text-muted mb-0">Danh sách các phòng chiếu phim thuộc từng cụm rạp</p>
                </div>

                <button class="btn btn-warning fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#addRoomForm">
                    <i class="fa-solid fa-plus me-1"></i>Thêm Phòng Mới
                </button>
            </div>

            <?php if ($flashSuccess): ?>
                <div class="alert alert-success border-0 mb-4"><?= htmlspecialchars($flashSuccess) ?></div>
            <?php endif; ?>
            <?php if ($flashError): ?>
                <div class="alert alert-danger border-0 mb-4"><?= htmlspecialchars($flashError) ?></div>
            <?php endif; ?>

            <!-- Add Room Form (Collapsible) -->
            <div class="collapse mb-4" id="addRoomForm">
                <div class="card bg-dark text-light border-warning shadow-lg p-4">
                    <h4 class="text-warning fw-bold mb-3"><i class="fa-solid fa-plus-circle me-2"></i>Thêm Phòng Chiếu Mới</h4>
                    <form method="POST" action="/admin/rooms">
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label text-warning small fw-bold">Thuộc rạp chiếu *</label>
                                <select name="ma_rap" class="form-select bg-dark text-light border-secondary" required>
                                    <option value="">-- Chọn cụm rạp --</option>
                                    <?php foreach ($cinemas as $cin): ?>
                                        <option value="<?= htmlspecialchars($cin['MaRap']) ?>">
                                            <?= htmlspecialchars($cin['TenRap']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label text-warning small fw-bold">Tên phòng chiếu *</label>
                                <input type="text" name="ten_phong" class="form-control bg-dark text-light border-secondary" placeholder="VD: Phòng Cinema 04" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-warning small fw-bold">Tổng số ghế thiết kế *</label>
                                <input type="number" name="tong_so_ghe" class="form-control bg-dark text-light border-secondary" placeholder="VD: 20" value="20" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-outline-secondary text-light" data-bs-toggle="collapse" data-bs-target="#addRoomForm">Hủy bỏ</button>
                            <button type="submit" class="btn btn-warning fw-bold text-dark px-4">Lưu Phòng Chiếu</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Rooms Table -->
            <div class="card bg-dark border-secondary shadow-sm overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Mã Phòng</th>
                                <th>Tên Phòng Chiếu</th>
                                <th>Thuộc Cụm Rạp</th>
                                <th>Tổng Số Ghế</th>
                                <th class="text-end">Sơ Đồ Ghế</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rooms as $r): ?>
                                <tr>
                                    <td><strong class="text-warning">#<?= htmlspecialchars($r['MaPhong']) ?></strong></td>
                                    <td>
                                        <div class="fw-bold text-light"><?= htmlspecialchars($r['TenPhong']) ?></div>
                                    </td>
                                    <td>
                                        <i class="fa-solid fa-building me-1 text-warning"></i>
                                        <?= htmlspecialchars($r['TenRap']) ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary"><?= htmlspecialchars($r['TongSoGhe']) ?> ghế</span>
                                    </td>
                                    <td class="text-end">
                                        <a href="/admin/seats?room_id=<?= $r['MaPhong'] ?>" class="btn btn-warning btn-sm text-dark fw-bold">
                                            <i class="fa-solid fa-couch me-1"></i>Xem Ghế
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
