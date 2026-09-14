<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Customer.php';

class CustomerController extends Controller
{
    /**
     * Hiển thị trang đăng ký
     */
    public function register(): void
    {
        $this->view('auth/register');
    }

    /**
     * Xử lý đăng ký khách hàng
     */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/register');
        }

        $hoTen = trim($_POST['HoTen'] ?? '');
        $soDienThoai = trim($_POST['SoDienThoai'] ?? '');
        $email = trim($_POST['Email'] ?? '');
        $tenDangNhap = trim($_POST['TenDangNhap'] ?? '');
        $matKhau = $_POST['MatKhau'] ?? '';
        $xacNhanMatKhau = $_POST['XacNhanMatKhau'] ?? '';

        if ($matKhau !== $xacNhanMatKhau) {
            $this->view('auth/register', [
                'error' => 'Mật khẩu xác nhận không khớp.',
                'old' => $_POST
            ]);
            return;
        }

        if ($matKhau === '') {
            $this->view('auth/register', [
                'error' => 'Mật khẩu không được để trống.',
                'old' => $_POST
            ]);
            return;
        }

        /*
         * Hash mật khẩu tại PHP.
         * Không lưu mật khẩu dạng plaintext vào database.
         */
        $matKhauHash = password_hash(
            $matKhau,
            PASSWORD_DEFAULT
        );

        /*
         * CP15.3 chưa tự sinh mã bằng MAX + 1.
         * Tạm thời nhận mã từ form để đúng với
         * SP_T05_DangKyKhachHang.
         */
        $maKhachHang = (int) ($_POST['MaKhachHang'] ?? 0);
        $maTaiKhoan = (int) ($_POST['MaTaiKhoan'] ?? 0);

        try {
            $customerModel = new Customer();

            $customer = $customerModel->register(
                $maKhachHang,
                $hoTen,
                $soDienThoai,
                $email !== '' ? $email : null,
                $maTaiKhoan,
                $tenDangNhap,
                $matKhauHash
            );

            $_SESSION['register_success'] =
                'Đăng ký tài khoản thành công.';

            $_SESSION['registered_customer'] = $customer;

            $this->redirect('/login');

        } catch (Throwable $e) {

            $this->view('auth/register', [
                'error' => $e->getMessage(),
                'old' => $_POST
            ]);
        }
    }
}
