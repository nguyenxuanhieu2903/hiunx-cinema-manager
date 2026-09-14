<?php
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';

$employees = $employees ?? [];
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
                <a href="/admin/rooms" class="list-group-item list-group-item-action bg-dark text-light border-secondary">
                    <i class="fa-solid fa-door-open me-2 text-warning"></i> Phòng Chiếu
                </a>
                <a href="/admin/seats" class="list-group-item list-group-item-action bg-dark text-light border-secondary">
                    <i class="fa-solid fa-couch me-2 text-warning"></i> Sơ Đồ Ghế
                </a>
                <a href="/admin/promotions" class="list-group-item list-group-item-action bg-dark text-light border-secondary">
                    <i class="fa-solid fa-gift me-2 text-warning"></i> Khuyến Mãi
                </a>
                <a href="/admin/employees" class="list-group-item list-group-item-action active bg-warning border-warning text-dark fw-bold">
                    <i class="fa-solid fa-users-gear me-2"></i> Nhân Viên
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-10 col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <div>
                    <h2 class="text-warning fw-bold text-uppercase mb-1">
                        <i class="fa-solid fa-users-gear me-2"></i>Quản Lý Nhân Viên HiunxStar
                    </h2>
                    <p class="text-muted mb-0">Hồ sơ nhân viên rạp, chức vụ và quản lý nhân sự</p>
                </div>

                <button class="btn btn-warning fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#addEmpForm">
                    <i class="fa-solid fa-plus me-1"></i>Thêm Nhân Viên Mới
                </button>
            </div>

            <?php if ($flashSuccess): ?>
                <div class="alert alert-success border-0 mb-4"><?= htmlspecialchars($flashSuccess) ?></div>
            <?php endif; ?>
            <?php if ($flashError): ?>
                <div class="alert alert-danger border-0 mb-4"><?= htmlspecialchars($flashError) ?></div>
            <?php endif; ?>

            <!-- Add Employee Form (Collapsible) -->
            <div class="collapse mb-4" id="addEmpForm">
                <div class="card bg-dark text-light border-warning shadow-lg p-4">
                    <h4 class="text-warning fw-bold mb-3"><i class="fa-solid fa-user-tie me-2"></i>Thêm Hồ Sơ Nhân Viên Mới</h4>
                    <form method="POST" action="/admin/employees">
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label text-warning small fw-bold">Thuộc cụm rạp *</label>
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
                                <label class="form-label text-warning small fw-bold">Họ và tên *</label>
                                <input type="text" name="ho_ten" class="form-control bg-dark text-light border-secondary" placeholder="Nguyễn Văn B" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-warning small fw-bold">Số điện thoại *</label>
                                <input type="text" name="so_dien_thoai" class="form-control bg-dark text-light border-secondary" placeholder="09xxxxxxxx" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <label class="form-label text-warning small fw-bold">Chức vụ *</label>
                                <select name="chuc_vu" class="form-select bg-dark text-light border-secondary">
                                    <option value="Nhân viên bán vé">Nhân viên bán vé</option>
                                    <option value="Quản lý ca">Quản lý ca</option>
                                    <option value="Nhân viên kỹ thuật">Nhân viên kỹ thuật</option>
                                    <option value="Nhân viên soát vé">Nhân viên soát vé</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-warning small fw-bold">Ngày vào làm</label>
                                <input type="date" name="ngay_vao_lam" class="form-control bg-dark text-light border-secondary" value="<?= date('Y-m-d') ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-warning small fw-bold">Giới tính</label>
                                <select name="gioi_tinh" class="form-select bg-dark text-light border-secondary">
                                    <option value="Nam">Nam</option>
                                    <option value="Nữ">Nữ</option>
                                    <option value="Khác">Khác</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-warning small fw-bold">Email</label>
                                <input type="email" name="email" class="form-control bg-dark text-light border-secondary" placeholder="staff@hiunxstar.vn">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-outline-secondary text-light" data-bs-toggle="collapse" data-bs-target="#addEmpForm">Hủy bỏ</button>
                            <button type="submit" class="btn btn-warning fw-bold text-dark px-4">Lưu Nhân Viên</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Employees Table -->
            <div class="card bg-dark border-secondary shadow-sm overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Mã NV</th>
                                <th>Họ Tên</th>
                                <th>Chi Nhánh Rạp</th>
                                <th>Chức Vụ</th>
                                <th>Số Điện Thoại</th>
                                <th>Email</th>
                                <th>Ngày Vào Làm</th>
                                <th>Trạng Thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($employees as $e): ?>
                                <tr>
                                    <td><strong class="text-warning">#<?= htmlspecialchars($e['MaNhanVien']) ?></strong></td>
                                    <td>
                                        <div class="fw-bold text-light"><?= htmlspecialchars($e['HoTen']) ?></div>
                                    </td>
                                    <td>
                                        <i class="fa-solid fa-building me-1 text-warning"></i>
                                        <?= htmlspecialchars($e['TenRap']) ?>
                                    </td>
                                    <td><span class="badge bg-secondary"><?= htmlspecialchars($e['ChucVu']) ?></span></td>
                                    <td><?= htmlspecialchars($e['SoDienThoai']) ?></td>
                                    <td><?= htmlspecialchars($e['Email'] ?? 'Chưa có') ?></td>
                                    <td><?= htmlspecialchars($e['NgayVaoLam']) ?></td>
                                    <td>
                                        <span class="badge bg-success"><?= htmlspecialchars($e['TrangThaiNhanVien']) ?></span>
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
