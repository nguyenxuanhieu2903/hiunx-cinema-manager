<?php

require_once __DIR__ . '/../models/Booking.php';

try {

    $bookingModel = new Booking();

    $result = $bookingModel->createBooking(
        40022,              // MaDatVe
        10001,              // MaKhachHang
        10010,              // MaSuatChieu
        1,                  // MaLoaiVe
        null,               // MaKhuyenMai
        null,               // MaNhanVien
        [20106, 20107]      // Danh sách ghế
    );

    echo '<pre>';
    print_r($result);
    echo '</pre>';

} catch (Throwable $e) {

    echo '<pre>';
    echo 'LOI: ' . $e->getMessage();
    echo '</pre>';
}