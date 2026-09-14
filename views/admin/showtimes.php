<?php
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../models/Movie.php';
require_once __DIR__ . '/../../models/Room.php';
require_once __DIR__ . '/../../models/Showtime.php';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';

$movies = (new Movie())->getAll();
$rooms = (new Room())->getAll();
$showtimes = (new Showtime())->getAll();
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
                <a href="/admin/showtimes" class="list-group-item list-group-item-action active bg-warning border-warning text-dark fw-bold">
                    <i class="fa-solid fa-calendar-days me-2"></i> Suất Chiếu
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
                        <i class="fa-solid fa-calendar-days me-2"></i>Quản Lý Suất Chiếu Phim
                    </h2>
                    <p class="text-muted mb-0">Thiết lập lịch chiếu phim và tự động tạo ghế suất chiếu (SP_T04)</p>
                </div>

                <button class="btn btn-warning fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#addShowtimeForm">
                    <i class="fa-solid fa-plus me-1"></i>Tạo Suất Chiếu Mới
                </button>
            </div>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success border-0 mb-4"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger border-0 mb-4"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <!-- Add Showtime Form (Collapsible) -->
            <div class="collapse <?= !empty($error) ? 'show' : '' ?> mb-4" id="addShowtimeForm">
                <div class="card bg-dark text-light border-warning shadow-lg p-4">
                    <h4 class="text-warning fw-bold mb-3"><i class="fa-solid fa-calendar-plus me-2"></i>Thêm Suất Chiếu Mới</h4>
                    <form method="POST" action="/admin/showtimes">
                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <label class="form-label text-warning small fw-bold">Mã suất chiếu (INT) *</label>
                                <input type="number" name="ma_suat_chieu" class="form-control bg-dark text-light border-secondary" placeholder="VD: 10035" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label text-warning small fw-bold">Phim trình chiếu *</label>
                                <select name="ma_phim" class="form-select bg-dark text-light border-secondary" required>
                                    <option value="">-- Chọn phim --</option>
                                    <?php foreach ($movies as $mv): ?>
                                        <option value="<?= $mv['MaPhim'] ?>">
                                            #<?= $mv['MaPhim'] ?> - <?= htmlspecialchars($mv['TenPhim']) ?> (<?= $mv['ThoiLuong'] ?> phút)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-warning small fw-bold">Phòng chiếu *</label>
                                <select name="ma_phong" class="form-select bg-dark text-light border-secondary" required>
                                    <option value="">-- Chọn phòng chiếu --</option>
                                    <?php foreach ($rooms as $rm): ?>
                                        <option value="<?= $rm['MaPhong'] ?>">
                                            #<?= $rm['MaPhong'] ?> - <?= htmlspecialchars($rm['TenPhong']) ?> (<?= htmlspecialchars($rm['TenRap']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label text-warning small fw-bold">Ngày chiếu *</label>
                                <input type="date" name="ngay_chieu" class="form-control bg-dark text-light border-secondary" value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-warning small fw-bold">Giờ bắt đầu *</label>
                                <input type="time" name="gio_bat_dau" class="form-control bg-dark text-light border-secondary" value="19:00" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-warning small fw-bold">Giờ kết thúc *</label>
                                <input type="time" name="gio_ket_thuc" class="form-control bg-dark text-light border-secondary" value="21:15" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-outline-secondary text-light" data-bs-toggle="collapse" data-bs-target="#addShowtimeForm">Hủy bỏ</button>
                            <button type="submit" class="btn btn-warning fw-bold text-dark px-4">Tạo Suất Chiếu</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Showtimes Table -->
            <div class="card bg-dark border-secondary shadow-sm overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Mã Suất</th>
                                <th>Tên Phim</th>
                                <th>Phòng Chiếu</th>
                                <th>Ngày Chiếu</th>
                                <th>Giờ Bắt Đầu</th>
                                <th>Giờ Kết Thúc</th>
                                <th>Trạng Thái</th>
                                <th class="text-end">Sơ Đồ Ghế</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($showtimes as $st): ?>
                                <tr>
                                    <td><strong class="text-warning">#<?= htmlspecialchars($st['MaSuatChieu']) ?></strong></td>
                                    <td>
                                        <div class="fw-bold text-light"><?= htmlspecialchars($st['TenPhim']) ?></div>
                                    </td>
                                    <td><span class="badge bg-secondary"><?= htmlspecialchars($st['TenPhong']) ?></span></td>
                                    <td><?= htmlspecialchars($st['NgayChieu']) ?></td>
                                    <td><?= htmlspecialchars(substr($st['GioBatDau'], 0, 5)) ?></td>
                                    <td><?= htmlspecialchars(substr($st['GioKetThuc'], 0, 5)) ?></td>
                                    <td><span class="badge bg-success"><?= htmlspecialchars($st['TrangThaiSuatChieu']) ?></span></td>
                                    <td class="text-end">
                                        <a href="/seats?showtime_id=<?= $st['MaSuatChieu'] ?>" class="btn btn-outline-warning btn-sm">
                                            Xem Ghế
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
