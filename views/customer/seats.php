<?php
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';

$seats = $seats ?? [];
$maSuatChieu = $maSuatChieu ?? 0;
?>

<div class="container my-5">
    <!-- Breadcrumb & Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="text-warning fw-bold text-uppercase mb-1">
                <i class="fa-solid fa-couch me-2"></i>Chọn Ghế Ngồi
            </h2>
            <p class="text-muted mb-0">Mã suất chiếu: <strong class="text-warning">#<?= htmlspecialchars($maSuatChieu) ?></strong></p>
        </div>

        <a href="/showtimes" class="btn btn-outline-secondary text-light btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i>Chọn suất chiếu khác
        </a>
    </div>

    <!-- Seat Map Container -->
    <div class="seat-map-container mb-4">
        <!-- Screen Visualizer -->
        <div class="cinema-screen"></div>

        <?php if (empty($seats)): ?>
            <div class="py-5 text-muted">
                <i class="fa-solid fa-triangle-exclamation fa-3x mb-3 text-warning"></i>
                <h5>Chưa có dữ liệu ghế cho suất chiếu này</h5>
                <p>Vui lòng liên hệ ban quản trị hoặc chọn suất chiếu khác.</p>
            </div>
        <?php else: ?>
            <!-- Seats Grid Grouped by Row -->
            <div class="seat-grid my-4">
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

                    $isAvailable = ($seat['TrangThaiDat'] === 'Trống');
                    $seatClass = '';
                    if ($seat['MaLoaiGhe'] == 2) {
                        $seatClass = 'seat-vip';
                    } elseif ($seat['MaLoaiGhe'] == 3) {
                        $seatClass = 'seat-couple';
                    } elseif ($seat['MaLoaiGhe'] == 4) {
                        $seatClass = 'seat-premium';
                    }
                    $seatCode = (string) ($seat['HangGhe'] . $seat['SoGhe']);
                    $tenLoai = $seat['TenLoaiGhe'] ?? ($seat['MaLoaiGhe'] == 2 ? 'VIP' : ($seat['MaLoaiGhe'] == 3 ? 'Couple' : ($seat['MaLoaiGhe'] == 4 ? 'Premium' : 'Thường')));
                    $trangThai = (string) ($seat['TrangThaiDat'] ?? 'Trống');
                    ?>

                    <button
                        type="button"
                        class="seat-btn <?= $seatClass ?>"
                        data-seat-id="<?= htmlspecialchars((string) $seat['MaGhe']) ?>"
                        data-seat-code="<?= htmlspecialchars($seatCode) ?>"
                        title="Ghế <?= htmlspecialchars($seatCode) ?> (<?= htmlspecialchars((string) $tenLoai) ?>) - <?= htmlspecialchars($trangThai) ?>"
                        <?= !$isAvailable ? 'disabled' : '' ?>
                    >
                        <?= htmlspecialchars((string) $seat['SoGhe']) ?>
                    </button>
                <?php endforeach; ?>
                </div>
            </div>

            <!-- Seat Legend -->
            <div class="d-flex justify-content-center flex-wrap gap-4 py-3 border-top border-secondary small">
                <div class="seat-legend-item">
                    <span class="seat-legend-box" style="background: #252839; border: 1px solid rgba(255,255,255,0.2);"></span>
                    <span class="text-light">Ghế Thường</span>
                </div>
                <div class="seat-legend-item">
                    <span class="seat-legend-box" style="background: #342e17; border: 1px solid #ffc107;"></span>
                    <span class="text-warning">Ghế VIP</span>
                </div>
                <div class="seat-legend-item">
                    <span class="seat-legend-box" style="background: #3a1c2c; border: 1px solid #e83e8c;"></span>
                    <span style="color: #f8bbd0;">Ghế Couple</span>
                </div>
                <div class="seat-legend-item">
                    <span class="seat-legend-box" style="background: #142a38; border: 1px solid #0dcaf0;"></span>
                    <span style="color: #a5f3fc;">Ghế Premium</span>
                </div>
                <div class="seat-legend-item">
                    <span class="seat-legend-box" style="background: #28a745;"></span>
                    <span class="text-light">Ghế Đang Chọn</span>
                </div>
                <div class="seat-legend-item">
                    <span class="seat-legend-box" style="background: #2d3139; opacity: 0.5;"></span>
                    <span class="text-muted">Đã Đặt / Khóa</span>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Booking Action Floating Bar -->
    <?php if (!empty($seats)): ?>
        <div class="card bg-dark text-light border-warning shadow-lg p-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <div class="text-muted small">Ghế đã chọn:</div>
                    <h5 class="text-warning mb-0" id="selected_seats_display">Chưa chọn ghế nào</h5>
                </div>

                <form method="GET" action="/booking" id="seat_booking_form" class="d-flex align-items-center">
                    <input type="hidden" name="showtime_id" value="<?= htmlspecialchars($maSuatChieu) ?>">
                    <input type="hidden" name="seat_ids" id="selected_seat_ids" value="">

                    <button type="submit" id="proceed_booking_btn" class="btn btn-warning btn-lg fw-bold text-dark px-4" disabled>
                        TIẾP TỤC ĐẶT VÉ <i class="fa-solid fa-arrow-right ms-1"></i>
                    </button>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>