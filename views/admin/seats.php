<?php
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';

$rooms = $rooms ?? [];
$selectedRoomId = $selectedRoomId ?? 0;
$selectedRoom = $selectedRoom ?? null;
$seats = $seats ?? [];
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
                <a href="/admin/seats" class="list-group-item list-group-item-action active bg-warning border-warning text-dark fw-bold">
                    <i class="fa-solid fa-couch me-2"></i> Sơ Đồ Ghế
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
                        <i class="fa-solid fa-couch me-2"></i>Sơ Đồ & Danh Sách Ghế Ngồi
                    </h2>
                    <p class="text-muted mb-0">Quản lý cấu hình vật lý ghế ngồi của từng phòng chiếu</p>
                </div>

                <!-- Room Selector Form -->
                <form method="GET" action="/admin/seats" class="d-flex align-items-center gap-2">
                    <label class="text-light small text-nowrap">Chọn phòng:</label>
                    <select name="room_id" class="form-select form-select-sm bg-dark text-light border-secondary" onchange="this.form.submit()">
                        <?php foreach ($rooms as $rm): ?>
                            <option value="<?= $rm['MaPhong'] ?>" <?= $rm['MaPhong'] == $selectedRoomId ? 'selected' : '' ?>>
                                <?= htmlspecialchars($rm['TenPhong']) ?> (<?= htmlspecialchars($rm['TenRap']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>

            <!-- Room Info & Seat Visualizer -->
            <?php if ($selectedRoom): ?>
                <div class="card bg-dark border-secondary shadow-sm p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <h4 class="text-warning fw-bold mb-0">
                            <i class="fa-solid fa-door-open me-2"></i><?= htmlspecialchars($selectedRoom['TenPhong']) ?> 
                            <span class="text-muted fs-6">(<?= htmlspecialchars($selectedRoom['TenRap']) ?>)</span>
                        </h4>
                        <span class="badge bg-secondary fs-6">Thiết kế: <?= htmlspecialchars($selectedRoom['TongSoGhe']) ?> ghế</span>
                    </div>

                    <!-- Screen and Seat Visual Layout -->
                    <div class="seat-map-container my-3">
                        <div class="cinema-screen"></div>

                        <div class="seat-grid my-3">
                            <?php
                            $currentRow = null;
                            foreach ($seats as $seat):
                                if ($currentRow !== $seat['HangGhe']):
                                    if ($currentRow !== null): ?>
                                        </div>
                                    <?php endif;
                                    $currentRow = $seat['HangGhe'];
                                    ?>
                                    <div class="seat-row">
                                        <span class="seat-row-label"><?= htmlspecialchars($currentRow) ?></span>
                                <?php endif;

                                $status = trim((string) $seat['TrangThaiVatLy']);
                                $isOperational = ($status === 'Hoạt động' || $status === 'Bình thường' || strcasecmp($status, 'Hoạt động') === 0 || strcasecmp($status, 'Bình thường') === 0);
                                $isBroken = !$isOperational;

                                $seatClass = '';
                                if ($isBroken) {
                                    $seatClass = 'seat-broken';
                                } elseif ($seat['MaLoaiGhe'] == 2) {
                                    $seatClass = 'seat-vip';
                                } elseif ($seat['MaLoaiGhe'] == 3) {
                                    $seatClass = 'seat-couple';
                                } elseif ($seat['MaLoaiGhe'] == 4) {
                                    $seatClass = 'seat-premium';
                                }
                                ?>
                                <button
                                    type="button"
                                    class="seat-btn <?= $seatClass ?>"
                                    title="Ghế <?= htmlspecialchars($seat['HangGhe'] . $seat['SoGhe']) ?> (<?= htmlspecialchars($seat['TenLoaiGhe']) ?>) - <?= htmlspecialchars($seat['TrangThaiVatLy']) ?>"
                                >
                                    <?= htmlspecialchars($seat['SoGhe']) ?>
                                </button>
                            <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="d-flex justify-content-center flex-wrap gap-4 py-3 border-top border-secondary small">
                            <span class="d-inline-flex align-items-center"><span class="seat-legend-box me-2" style="width:16px;height:16px;background:#252839;border:1px solid rgba(255,255,255,0.2);display:inline-block;border-radius:4px;"></span> Ghế Thường</span>
                            <span class="d-inline-flex align-items-center"><span class="seat-legend-box me-2" style="width:16px;height:16px;background:#342e17;border:1px solid #ffc107;display:inline-block;border-radius:4px;"></span> Ghế VIP</span>
                            <span class="d-inline-flex align-items-center"><span class="seat-legend-box me-2" style="width:16px;height:16px;background:#3a1c2c;border:1px solid #e83e8c;display:inline-block;border-radius:4px;"></span> Ghế Couple</span>
                            <span class="d-inline-flex align-items-center"><span class="seat-legend-box me-2" style="width:16px;height:16px;background:#142a38;border:1px solid #0dcaf0;display:inline-block;border-radius:4px;"></span> Ghế Premium</span>
                            <span class="d-inline-flex align-items-center"><span class="seat-legend-box me-2" style="width:16px;height:16px;background:#44171d;border:1px solid #dc3545;display:inline-block;border-radius:4px;"></span> Hỏng / Bảo trì</span>
                        </div>
                    </div>
                </div>

                <!-- Seat Detail Table -->
                <div class="card bg-dark border-secondary shadow-sm overflow-hidden">
                    <div class="card-header border-secondary bg-black py-3">
                        <h5 class="mb-0 text-light"><i class="fa-solid fa-table-list me-2 text-warning"></i>Bảng Chi Tiết Ghế Ngồi</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Mã Ghế</th>
                                    <th>Hàng</th>
                                    <th>Số Ghế</th>
                                    <th>Mã Ký Hiệu</th>
                                    <th>Loại Ghế</th>
                                    <th>Phụ Thu</th>
                                    <th>Trạng Thái Vật Lý</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($seats as $s): ?>
                                    <?php 
                                    $sStatus = trim((string) $s['TrangThaiVatLy']);
                                    $isOp = ($sStatus === 'Hoạt động' || $sStatus === 'Bình thường' || strcasecmp($sStatus, 'Hoạt động') === 0 || strcasecmp($sStatus, 'Bình thường') === 0);
                                    ?>
                                    <tr>
                                        <td><strong class="text-warning">#<?= htmlspecialchars($s['MaGhe']) ?></strong></td>
                                        <td><?= htmlspecialchars($s['HangGhe']) ?></td>
                                        <td><?= htmlspecialchars($s['SoGhe']) ?></td>
                                        <td><span class="badge bg-secondary"><?= htmlspecialchars($s['HangGhe'] . $s['SoGhe']) ?></span></td>
                                        <td>
                                            <?php if ($s['MaLoaiGhe'] == 2): ?>
                                                <span class="badge bg-warning text-dark fw-bold"><?= htmlspecialchars($s['TenLoaiGhe']) ?></span>
                                            <?php elseif ($s['MaLoaiGhe'] == 3): ?>
                                                <span class="badge fw-bold" style="background: rgba(232, 62, 140, 0.25); color: #f472b6; border: 1px solid rgba(232, 62, 140, 0.5);"><?= htmlspecialchars($s['TenLoaiGhe']) ?></span>
                                            <?php elseif ($s['MaLoaiGhe'] == 4): ?>
                                                <span class="badge bg-info bg-opacity-25 text-info border border-info fw-bold"><?= htmlspecialchars($s['TenLoaiGhe']) ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary"><?= htmlspecialchars($s['TenLoaiGhe']) ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= number_format((float) $s['PhuThu'], 0, ',', '.') ?> đ</td>
                                        <td>
                                            <?php if ($isOp): ?>
                                                <span class="badge bg-success"><i class="fa-solid fa-circle-check me-1"></i><?= htmlspecialchars($s['TrangThaiVatLy']) ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-danger"><i class="fa-solid fa-triangle-exclamation me-1"></i><?= htmlspecialchars($s['TrangThaiVatLy']) ?></span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">Chưa có phòng chiếu nào được chọn.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
