<?php
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';

$showtime = $showtime ?? [];
$selectedSeats = $selectedSeats ?? [];
$promotions = $promotions ?? [];
$ticketTypes = $ticketTypes ?? [];
$currentUser = $currentUser ?? null;
$seatCount = count($seatIds ?? []);
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card bg-dark text-light border-secondary shadow-lg">
                <div class="card-header border-secondary py-3 text-center">
                    <h3 class="text-warning fw-bold mb-1">
                        <i class="fa-solid fa-ticket me-2"></i>XÁC NHẬN THÔNG TIN ĐẶT VÉ
                    </h3>
                    <p class="text-muted small mb-0">Kiểm tra thông tin chi tiết trước khi hoàn tất đặt vé</p>
                </div>

                <div class="card-body p-4">
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger border-0 d-flex align-items-center mb-4" role="alert">
                            <i class="fa-solid fa-circle-exclamation me-2 fs-5"></i>
                            <div><?= htmlspecialchars($error) ?></div>
                        </div>
                    <?php endif; ?>

                    <!-- Tóm tắt suất chiếu -->
                    <div class="card bg-black border-secondary p-3 mb-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="text-muted small">Phim:</div>
                                <h5 class="text-warning fw-bold mb-1">
                                    <?= htmlspecialchars($showtime['TenPhim'] ?? 'Phim HiunxStar') ?>
                                </h5>
                                <div class="text-light small">
                                    <i class="fa-solid fa-building me-1 text-warning"></i>
                                    <?= htmlspecialchars($showtime['TenRap'] ?? 'Rạp HiunxStar') ?> - 
                                    <?= htmlspecialchars($showtime['TenPhong'] ?? 'Phòng Chiếu') ?>
                                </div>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <div class="text-muted small">Suất chiếu:</div>
                                <div class="fs-5 fw-bold text-light mb-1">
                                    <?= htmlspecialchars($showtime['GioBatDau'] ? substr($showtime['GioBatDau'], 0, 5) : '19:00') ?> - 
                                    <?= htmlspecialchars($showtime['NgayChieu'] ?? date('Y-m-d')) ?>
                                </div>
                                <span class="badge bg-success">Suất chiếu hợp lệ</span>
                            </div>
                        </div>
                    </div>

                    <!-- Danh sách ghế chọn -->
                    <div class="mb-4">
                        <h6 class="text-warning fw-bold mb-2">
                            <i class="fa-solid fa-couch me-2"></i>Ghế đã chọn (<?= $seatCount ?> ghế):
                        </h6>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($selectedSeats as $st): ?>
                                <span class="badge bg-secondary p-2 fs-6">
                                    <?= htmlspecialchars($st['HangGhe'] . $st['SoGhe']) ?> 
                                    <small class="text-warning">(<?= htmlspecialchars($st['TenLoaiGhe']) ?>)</small>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Form gửi đặt vé -->
                    <form method="POST" action="/booking">
                        <input type="hidden" name="showtime_id" value="<?= htmlspecialchars($maSuatChieu) ?>">
                        <input type="hidden" name="seat_ids" value="<?= htmlspecialchars(implode(',', $seatIds)) ?>">
                        <input type="hidden" id="booking_seat_count" value="<?= $seatCount ?>">

                        <!-- Khách hàng: Phân biệt Đã đăng nhập vs Khách vãng lai -->
                        <?php if ($currentUser): ?>
                            <div class="card bg-black border-secondary p-3 mb-3">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                    <div>
                                        <div class="text-warning small fw-bold">
                                            <i class="fa-solid fa-user-check me-1"></i>Thành viên HiunxStar:
                                        </div>
                                        <div class="fw-bold text-light fs-5">
                                            <?= htmlspecialchars($currentUser['HoTen'] ?? $currentUser['TenDangNhap']) ?>
                                        </div>
                                        <small class="text-muted">Điểm tích lũy sẽ tự động cộng vào tài khoản của bạn.</small>
                                    </div>
                                    <span class="badge bg-warning text-dark fw-bold px-3 py-2">ĐÃ ĐĂNG NHẬP</span>
                                </div>
                                <input type="hidden" name="customer_id" value="<?= htmlspecialchars($currentUser['MaKhachHang'] ?? '10001') ?>">
                            </div>
                        <?php else: ?>
                            <div class="card bg-dark border-warning p-3 mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="text-warning fw-bold mb-0">
                                        <i class="fa-solid fa-user-clock me-2"></i>Đặt Vé Nhanh (Khách Vãng Lai)
                                    </h6>
                                    <a href="/login" class="text-warning small text-decoration-none fw-bold">
                                        <i class="fa-solid fa-arrow-right-to-bracket me-1"></i>Đăng nhập thành viên
                                    </a>
                                </div>
                                
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label text-warning small fw-bold">Họ và tên của bạn *</label>
                                        <input type="text" name="guest_name" class="form-control bg-black text-light border-secondary" placeholder="Nguyễn Văn A" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-warning small fw-bold">Số điện thoại nhận vé *</label>
                                        <input type="text" name="guest_phone" class="form-control bg-black text-light border-secondary" placeholder="09xxxxxxxx" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label text-warning small fw-bold">Email nhận thông báo vé (tùy chọn)</label>
                                        <input type="email" name="guest_email" class="form-control bg-black text-light border-secondary" placeholder="email@example.com">
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="row g-3 mb-3">
                            <!-- Loại vé -->
                            <div class="col-md-6">
                                <label class="form-label text-warning small fw-bold">Loại vé áp dụng *</label>
                                <select name="ticket_type_id" id="ticket_type_select" class="form-select bg-dark text-light border-secondary" required>
                                    <?php foreach ($ticketTypes as $tt): ?>
                                        <option value="<?= htmlspecialchars($tt['MaLoaiVe']) ?>">
                                            <?= htmlspecialchars($tt['TenLoaiVe']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Khuyến mãi -->
                            <div class="col-md-6">
                                <label class="form-label text-warning small fw-bold">Chương trình khuyến mãi</label>
                                <select name="promotion_id" id="promotion_select" class="form-select bg-dark text-light border-secondary">
                                    <option value="" data-discount="0">-- Không áp dụng mã khuyến mãi --</option>
                                    <?php foreach ($promotions as $pm): ?>
                                        <option value="<?= htmlspecialchars($pm['MaKhuyenMai']) ?>" data-discount="<?= htmlspecialchars($pm['PhanTramGiam']) ?>">
                                            <?= htmlspecialchars($pm['TenKhuyenMai']) ?> (Giảm <?= htmlspecialchars($pm['PhanTramGiam']) ?>%)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- Tạm tính tiền -->
                        <div class="card bg-black border-secondary p-3 mb-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="text-muted">Tổng tiền thanh toán dự kiến:</span>
                                    <div class="small text-muted fst-italic">(Tính theo giá vé & loại ghế SP_T01)</div>
                                </div>
                                <h3 class="text-warning fw-bold mb-0" id="final_price_display">
                                    -- VNĐ
                                </h3>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning btn-lg fw-bold text-dark py-3">
                                <i class="fa-solid fa-check me-2"></i>HOÀN TẤT ĐẶT VÉ
                            </button>
                            <a href="/seats?showtime_id=<?= htmlspecialchars($maSuatChieu) ?>" class="btn btn-outline-secondary text-light">
                                <i class="fa-solid fa-arrow-left me-1"></i>Quay lại chọn lại ghế
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>