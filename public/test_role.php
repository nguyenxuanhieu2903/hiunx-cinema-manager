<?php

session_start();

require_once __DIR__ . '/../core/Auth.php';

echo "<h1>TEST ROLE</h1>";

if (!Auth::check()) {
    echo "Chưa đăng nhập.";
    exit;
}

echo "Đã đăng nhập!<br><br>";

echo "Tên đăng nhập: "
    . htmlspecialchars(Auth::user()['TenDangNhap'])
    . "<br>";

echo "Role: "
    . htmlspecialchars(Auth::role())
    . "<br><br>";

if (Auth::hasRole('ADMIN')) {
    echo "<strong>Bạn có quyền ADMIN.</strong>";
} else {
    echo "Bạn không phải ADMIN.";
}