<?php

require_once __DIR__ . '/../../core/Auth.php';
require __DIR__ . '/../layouts/header.php';
?>

<h1>THANH TOÁN THÀNH CÔNG</h1>

<p>
    Đơn đặt vé đã được thanh toán thành công.
</p>

<hr>

<p>
    <strong>Mã đặt vé:</strong>
    <?= htmlspecialchars($payment['MaDatVe'] ?? '') ?>
</p>

<p>
    <strong>Mã thanh toán:</strong>
    <?= htmlspecialchars($payment['MaThanhToan'] ?? '') ?>
</p>

<p>
    <strong>Số tiền:</strong>
    <?= htmlspecialchars($payment['SoTien'] ?? '') ?>
</p>

<p>
    <strong>Phương thức:</strong>
    <?= htmlspecialchars($payment['PhuongThuc'] ?? '') ?>
</p>

<p>
    <strong>Trạng thái thanh toán:</strong>
    <?= htmlspecialchars($payment['TrangThaiThanhToan'] ?? '') ?>
</p>

<p>
    <strong>Mã giao dịch:</strong>
    <?= htmlspecialchars($payment['MaGiaoDich'] ?? '') ?>
</p>

<hr>

<p>
    <a href="/staff/bookings">
        ← Quay lại danh sách đặt vé
    </a>
</p>

<?php require __DIR__ . '/../layouts/footer.php'; ?>