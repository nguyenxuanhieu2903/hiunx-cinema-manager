<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';

class StaffController extends Controller
{
    public function index(): void
    {
        Auth::requireRole('STAFF');

        echo "<h1>KHU VỰC STAFF</h1>";

        echo "<p>";
        echo "Xin chào, "
            . htmlspecialchars(Auth::user()['TenDangNhap']);
        echo "</p>";

        echo "<p>Bạn có quyền truy cập khu vực nhân viên.</p>";
    }
}