<?php

require_once __DIR__ . '/../models/User.php';

try {

    $userModel = new User();

    // Tài khoản cần test
    $username = 'customer01';

    $user = $userModel->findByUsername($username);

    echo '<pre>';

    if ($user) {

        echo "TIM THAY TAI KHOAN!\n\n";

        echo "MaTaiKhoan: ";
        echo $user['MaTaiKhoan'] . "\n";

        echo "TenDangNhap: ";
        echo $user['TenDangNhap'] . "\n";

        echo "TrangThaiTaiKhoan: ";
        echo $user['TrangThaiTaiKhoan'] . "\n";

        echo "MaRole: ";
        echo $user['MaRole'] . "\n";

        echo "TenRole: ";
        echo $user['TenRole'] . "\n";

        echo "MaKhachHang: ";
        echo ($user['MaKhachHang'] ?? 'NULL') . "\n";

        echo "MaNhanVien: ";
        echo ($user['MaNhanVien'] ?? 'NULL') . "\n";

        echo "HoTenKhachHang: ";
        echo ($user['HoTenKhachHang'] ?? 'NULL') . "\n";

        echo "HoTenNhanVien: ";
        echo ($user['HoTenNhanVien'] ?? 'NULL') . "\n";

    } else {

        echo "KHONG TIM THAY TAI KHOAN";

    }

    echo '</pre>';

} catch (Throwable $e) {

    echo '<pre>';
    echo "LOI:\n";
    echo htmlspecialchars($e->getMessage());
    echo '</pre>';
}