<?php
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';

$maDatVe = $maDatVe ?? 0;
$error = $error ?? null;
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card bg-dark text-light border-secondary shadow-lg">
                <div class="card-header border-secondary py-3 text-center">
                    <h3 class="text-warning fw-bold mb-1">
                        <i class="fa-solid fa-cash-register me-2"></i>THANH TOÁN ĐƠN ĐẶT VÉ
                    </h3>
                    <p class="text-muted small mb-0">Xác nhận giao dịch thanh toán cho khách hàng</p>
                </div>

                <div class="card-body p-4">
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger border-0 d-flex align-items-center mb-4" role="alert">
                            <i class="fa-solid fa-circle-exclamation me-2 fs-5"></i>
                            <div><?= htmlspecialchars($error) ?></div>
                        </div>
                    <?php endif; ?>

                    <div class="alert alert-dark border-secondary p-3 mb-4 text-center">
                        <span class="text-muted small text-uppercase letter-spacing-1 d-block">MÃ ĐƠN ĐẶT VÉ CẦN THANH TOÁN</span>
                        <h2 class="text-warning fw-bold mb-0">#<?= htmlspecialchars($maDatVe) ?></h2>
                    </div>

                    <form method="POST" action="/staff/payment">
                        <input type="hidden" name="booking_id" value="<?= htmlspecialchars($maDatVe) ?>">

                        <div class="mb-3">
                            <label class="form-label text-warning small fw-bold">Phương thức thanh toán *</label>
                            <select name="payment_method" class="form-select bg-dark text-light border-secondary" required>
                                <option value="">-- Chọn hình thức thanh toán --</option>
                                <option value="TIEN_MAT">Tiền mặt tại quầy (TIEN_MAT)</option>
                                <option value="MOMO">Ví điện tử MoMo (MOMO)</option>
                                <option value="VNPAY">Cổng VNPAY / Chuyển khoản (VNPAY)</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-warning small fw-bold">Mã giao dịch ngân hàng / hóa đơn</label>
                            <input type="text" name="transaction_code" class="form-control bg-dark text-light border-secondary" placeholder="VD: CASH-<?= $maDatVe ?> hoặc MOMO-<?= $maDatVe ?>" value="TXN-<?= $maDatVe ?>-<?= date('His') ?>">
                            <small class="text-muted">Có thể để mặc định hoặc nhập mã từ máy POS/App ngân hàng.</small>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg fw-bold">
                                <i class="fa-solid fa-check-double me-2"></i>XÁC NHẬN THANH TOÁN THÀNH CÔNG
                            </button>
                            <a href="/staff/bookings" class="btn btn-outline-secondary text-light">
                                <i class="fa-solid fa-arrow-left me-1"></i>Quay lại danh sách vé
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>