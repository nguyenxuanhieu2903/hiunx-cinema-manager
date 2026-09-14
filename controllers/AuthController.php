<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../core/Auth.php';

class AuthController extends Controller
{
    // GET /login
    public function login(): void
    {
        // Nếu đã đăng nhập thì chuyển hướng tới trang phù hợp
        if (Auth::check()) {
            $role = Auth::role();
            if ($role === 'ADMIN') {
                $this->redirect('/admin');
            } elseif ($role === 'STAFF') {
                $this->redirect('/staff');
            } else {
                $this->redirect('/');
            }
        }

        $this->view('auth/login');
    }

    // POST /login
    public function authenticate(): void
    {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '') {
            $this->view('auth/login', [
                'error' => 'Vui lòng nhập tên đăng nhập.'
            ]);
            return;
        }

        if ($password === '') {
            $this->view('auth/login', [
                'error' => 'Vui lòng nhập mật khẩu.'
            ]);
            return;
        }

        try {
            $userModel = new User();
            $user = $userModel->findByUsername($username);

            if (!$user) {
                $this->view('auth/login', [
                    'error' => 'Tên đăng nhập hoặc mật khẩu không đúng.'
                ]);
                return;
            }

            // Kiểm tra mật khẩu với bcrypt hash trong database
            if (!password_verify($password, $user['MatKhauHash'])) {
                $this->view('auth/login', [
                    'error' => 'Tên đăng nhập hoặc mật khẩu không đúng.'
                ]);
                return;
            }

            // Lưu thông tin tài khoản vào Session
            session_regenerate_id(true);

            $_SESSION['user'] = [
                'MaTaiKhoan'  => $user['MaTaiKhoan'],
                'TenDangNhap' => $user['TenDangNhap'],
                'TenRole'     => $user['TenRole'],
                'Role'        => $user['TenRole'],
                'MaKhachHang' => $user['MaKhachHang'] ?? null,
                'MaNhanVien'  => $user['MaNhanVien'] ?? null,
                'HoTen'       => $user['HoTenKhachHang'] ?? $user['HoTenNhanVien'] ?? $user['TenDangNhap']
            ];

            // Chuyển hướng theo vai trò (Role-based redirection)
            $role = strtoupper($user['TenRole']);
            if ($role === 'ADMIN') {
                $this->redirect('/admin');
            } elseif ($role === 'STAFF') {
                $this->redirect('/staff');
            } else {
                $this->redirect('/');
            }

        } catch (Throwable $e) {
            http_response_code(500);
            $this->view('auth/login', [
                'error' => 'Lỗi hệ thống: ' . $e->getMessage()
            ]);
        }
    }

    // GET /logout
    public function logout(): void
    {
        Auth::logout();
        $this->redirect('/login');
    }
}