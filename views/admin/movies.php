<?php
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';

$movies = $movies ?? [];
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
                <a href="/admin/movies" class="list-group-item list-group-item-action active bg-warning border-warning text-dark fw-bold">
                    <i class="fa-solid fa-film me-2"></i> Quản Lý Phim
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
                        <i class="fa-solid fa-film me-2"></i>Quản Lý Phim
                    </h2>
                    <p class="text-muted mb-0">Quản lý danh sách các phim đang chiếu và sắp chiếu</p>
                </div>

                <button class="btn btn-warning fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#addMovieForm">
                    <i class="fa-solid fa-plus me-1"></i>Thêm Phim Mới
                </button>
            </div>

            <?php if ($flashSuccess): ?>
                <div class="alert alert-success border-0 mb-4"><?= htmlspecialchars($flashSuccess) ?></div>
            <?php endif; ?>
            <?php if ($flashError): ?>
                <div class="alert alert-danger border-0 mb-4"><?= htmlspecialchars($flashError) ?></div>
            <?php endif; ?>

            <!-- Add Movie Form (Collapsible) -->
            <div class="collapse mb-4" id="addMovieForm">
                <div class="card bg-dark text-light border-warning shadow-lg p-4">
                    <h4 class="text-warning fw-bold mb-3"><i class="fa-solid fa-file-circle-plus me-2"></i>Thêm Phim Mới</h4>
                    <form method="POST" action="/admin/movies">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-warning small fw-bold">Tên phim *</label>
                                <input type="text" name="ten_phim" class="form-control bg-dark text-light border-secondary" placeholder="Tên bộ phim" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-warning small fw-bold">Thể loại *</label>
                                <input type="text" name="the_loai" class="form-control bg-dark text-light border-secondary" placeholder="Hành động, Viễn tưởng..." required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-warning small fw-bold">Thời lượng (phút) *</label>
                                <input type="number" name="thoi_luong" class="form-control bg-dark text-light border-secondary" placeholder="120" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <label class="form-label text-warning small fw-bold">Trạng thái *</label>
                                <select name="trang_thai_phim" class="form-select bg-dark text-light border-secondary">
                                    <option value="Đang chiếu">Đang chiếu</option>
                                    <option value="Sắp chiếu">Sắp chiếu</option>
                                    <option value="Ngừng chiếu">Ngừng chiếu</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-warning small fw-bold">Ngày khởi chiếu *</label>
                                <input type="date" name="ngay_khoi_chieu" class="form-control bg-dark text-light border-secondary" value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-warning small fw-bold">Ngày kết thúc</label>
                                <input type="date" name="ngay_ket_thuc" class="form-control bg-dark text-light border-secondary">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-warning small fw-bold">Độ tuổi tối thiểu (năm)</label>
                                <input type="number" name="do_tuoi" class="form-control bg-dark text-light border-secondary" value="13" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-warning small fw-bold">Đạo diễn</label>
                                <input type="text" name="dao_dien" class="form-control bg-dark text-light border-secondary" placeholder="Tên đạo diễn">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-warning small fw-bold">Mô tả tóm tắt nội dung</label>
                                <input type="text" name="mo_ta_phim" class="form-control bg-dark text-light border-secondary" placeholder="Tóm tắt ngắn gọn cốt truyện">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-outline-secondary text-light" data-bs-toggle="collapse" data-bs-target="#addMovieForm">Hủy bỏ</button>
                            <button type="submit" class="btn btn-warning fw-bold text-dark px-4">Lưu Phim</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Movies Table -->
            <div class="card bg-dark border-secondary shadow-sm overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Mã</th>
                                <th>Tên Phim</th>
                                <th>Thể Loại</th>
                                <th>Thời Lượng</th>
                                <th>Khởi Chiếu</th>
                                <th>Đạo Diễn</th>
                                <th>Độ Tuổi</th>
                                <th>Trạng Thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($movies as $m): ?>
                                <tr>
                                    <td><strong class="text-warning">#<?= htmlspecialchars($m['MaPhim']) ?></strong></td>
                                    <td>
                                        <div class="fw-bold text-light"><?= htmlspecialchars($m['TenPhim']) ?></div>
                                    </td>
                                    <td><?= htmlspecialchars($m['TheLoai']) ?></td>
                                    <td><?= htmlspecialchars($m['ThoiLuong']) ?> phút</td>
                                    <td><?= htmlspecialchars($m['NgayKhoiChieu']) ?></td>
                                    <td><?= htmlspecialchars($m['DaoDien'] ?? 'Chưa rõ') ?></td>
                                    <td><span class="badge bg-danger"><?= htmlspecialchars($m['DoTuoi']) ?>+</span></td>
                                    <td>
                                        <?php if ($m['TrangThaiPhim'] === 'Đang chiếu'): ?>
                                            <span class="badge bg-success">Đang chiếu</span>
                                        <?php elseif ($m['TrangThaiPhim'] === 'Sắp chiếu'): ?>
                                            <span class="badge bg-info">Sắp chiếu</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary"><?= htmlspecialchars($m['TrangThaiPhim']) ?></span>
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
