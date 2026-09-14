<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/Booking.php';
require_once __DIR__ . '/../models/Movie.php';
require_once __DIR__ . '/../models/Cinema.php';
require_once __DIR__ . '/../models/Room.php';
require_once __DIR__ . '/../models/Promotion.php';
require_once __DIR__ . '/../models/Employee.php';

class AdminController extends Controller
{
    public function __construct()
    {
        // Toàn bộ chức năng trong AdminController đều yêu cầu quyền ADMIN
        Auth::requireRole('ADMIN');
    }

    /**
     * Dashboard Quản trị với số liệu thống kê thực tế
     */
    public function index(): void
    {
        $bookingModel = new Booking();
        $stats = $bookingModel->getDashboardStats();

        $this->view('admin/dashboard', [
            'stats' => $stats
        ]);
    }

    /**
     * Quản lý Phim
     */
    public function movies(): void
    {
        $movieModel = new Movie();
        $movies = $movieModel->getAll();

        $this->view('admin/movies', [
            'movies' => $movies
        ]);
    }

    public function createMovie(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/movies');
        }

        try {
            $movieModel = new Movie();
            $maPhim = $movieModel->getNextId();
            $tenPhim = trim($_POST['ten_phim'] ?? '');
            $theLoai = trim($_POST['the_loai'] ?? '');
            $thoiLuong = (int) ($_POST['thoi_luong'] ?? 0);
            $trangThaiPhim = trim($_POST['trang_thai_phim'] ?? 'Đang chiếu');
            $ngayKhoiChieu = trim($_POST['ngay_khoi_chieu'] ?? date('Y-m-d'));
            $ngayKetThuc = trim($_POST['ngay_ket_thuc'] ?? '');
            $moTaPhim = trim($_POST['mo_ta_phim'] ?? '');
            $daoDien = trim($_POST['dao_dien'] ?? '');
            $doTuoi = (int) ($_POST['do_tuoi'] ?? 0);

            if ($tenPhim === '' || $theLoai === '' || $thoiLuong <= 0) {
                throw new Exception('Vui lòng điền đầy đủ tên phim, thể loại và thời lượng.');
            }

            $movieModel->create(
                $maPhim,
                $tenPhim,
                $theLoai,
                $thoiLuong,
                $trangThaiPhim,
                $ngayKhoiChieu,
                $ngayKetThuc ?: null,
                $moTaPhim ?: null,
                $daoDien ?: null,
                $doTuoi
            );

            $_SESSION['flash_success'] = 'Thêm phim mới thành công!';
        } catch (Throwable $e) {
            $_SESSION['flash_error'] = 'Lỗi: ' . $e->getMessage();
        }

        $this->redirect('/admin/movies');
    }

    /**
     * Quản lý Cụm Rạp
     */
    public function cinemas(): void
    {
        $cinemaModel = new Cinema();
        $cinemas = $cinemaModel->getAll();

        $this->view('admin/cinemas', [
            'cinemas' => $cinemas
        ]);
    }

    public function createCinema(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/cinemas');
        }

        try {
            $cinemaModel = new Cinema();
            $maRap = $cinemaModel->getNextId();
            $tenRap = trim($_POST['ten_rap'] ?? '');
            $diaChi = trim($_POST['dia_chi'] ?? '');
            $hotline = trim($_POST['hotline'] ?? '');

            if ($tenRap === '' || $diaChi === '' || $hotline === '') {
                throw new Exception('Vui lòng điền đầy đủ thông tin rạp.');
            }

            $cinemaModel->create($maRap, $tenRap, $diaChi, $hotline);
            $_SESSION['flash_success'] = 'Thêm cụm rạp mới thành công!';
        } catch (Throwable $e) {
            $_SESSION['flash_error'] = 'Lỗi: ' . $e->getMessage();
        }

        $this->redirect('/admin/cinemas');
    }

    /**
     * Quản lý Phòng Chiếu
     */
    public function rooms(): void
    {
        $roomModel = new Room();
        $cinemaModel = new Cinema();

        $rooms = $roomModel->getAll();
        $cinemas = $cinemaModel->getAll();

        $this->view('admin/rooms', [
            'rooms' => $rooms,
            'cinemas' => $cinemas
        ]);
    }

    public function createRoom(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/rooms');
        }

        try {
            $roomModel = new Room();
            $maPhong = $roomModel->getNextId();
            $maRap = (int) ($_POST['ma_rap'] ?? 0);
            $tenPhong = trim($_POST['ten_phong'] ?? '');
            $tongSoGhe = (int) ($_POST['tong_so_ghe'] ?? 0);

            if ($maRap <= 0 || $tenPhong === '' || $tongSoGhe <= 0) {
                throw new Exception('Vui lòng chọn rạp và nhập đầy đủ thông tin phòng.');
            }

            $roomModel->create($maPhong, $maRap, $tenPhong, $tongSoGhe);
            $_SESSION['flash_success'] = 'Thêm phòng chiếu mới thành công!';
        } catch (Throwable $e) {
            $_SESSION['flash_error'] = 'Lỗi: ' . $e->getMessage();
        }

        $this->redirect('/admin/rooms');
    }

    /**
     * Xem Ghế & Sơ đồ phòng
     */
    public function seats(): void
    {
        $roomModel = new Room();
        $rooms = $roomModel->getAll();

        $selectedRoomId = isset($_GET['room_id']) ? (int) $_GET['room_id'] : ($rooms[0]['MaPhong'] ?? 0);
        $seats = [];
        $selectedRoom = null;

        if ($selectedRoomId > 0) {
            $seats = $roomModel->getSeatsByRoomId($selectedRoomId);
            $selectedRoom = $roomModel->getById($selectedRoomId);
        }

        $this->view('admin/seats', [
            'rooms' => $rooms,
            'selectedRoomId' => $selectedRoomId,
            'selectedRoom' => $selectedRoom,
            'seats' => $seats
        ]);
    }

    /**
     * Quản lý Khuyến Mãi
     */
    public function promotions(): void
    {
        $promoModel = new Promotion();
        $promotions = $promoModel->getAll();

        $this->view('admin/promotions', [
            'promotions' => $promotions
        ]);
    }

    public function createPromotion(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/promotions');
        }

        try {
            $promoModel = new Promotion();
            $maKM = $promoModel->getNextId();
            $tenKM = trim($_POST['ten_khuyen_mai'] ?? '');
            $phanTramGiam = (float) ($_POST['phan_tram_giam'] ?? 0);
            $ngayBatDau = trim($_POST['ngay_bat_dau'] ?? '');
            $ngayKetThuc = trim($_POST['ngay_ket_thuc'] ?? '');

            if ($tenKM === '' || $phanTramGiam <= 0 || $ngayBatDau === '' || $ngayKetThuc === '') {
                throw new Exception('Vui lòng nhập đầy đủ thông tin chương trình khuyến mãi.');
            }

            $promoModel->create($maKM, $tenKM, $phanTramGiam, $ngayBatDau, $ngayKetThuc);
            $_SESSION['flash_success'] = 'Thêm chương trình khuyến mãi thành công!';
        } catch (Throwable $e) {
            $_SESSION['flash_error'] = 'Lỗi: ' . $e->getMessage();
        }

        $this->redirect('/admin/promotions');
    }

    /**
     * Quản lý Nhân Viên
     */
    public function employees(): void
    {
        $empModel = new Employee();
        $cinemaModel = new Cinema();

        $employees = $empModel->getAll();
        $cinemas = $cinemaModel->getAll();

        $this->view('admin/employees', [
            'employees' => $employees,
            'cinemas' => $cinemas
        ]);
    }

    public function createEmployee(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/employees');
        }

        try {
            $empModel = new Employee();
            $maNV = $empModel->getNextId();
            $maRap = (int) ($_POST['ma_rap'] ?? 0);
            $hoTen = trim($_POST['ho_ten'] ?? '');
            $ngaySinh = trim($_POST['ngay_sinh'] ?? '') ?: null;
            $gioiTinh = trim($_POST['gioi_tinh'] ?? 'Nam');
            $soDienThoai = trim($_POST['so_dien_thoai'] ?? '');
            $email = trim($_POST['email'] ?? '') ?: null;
            $chucVu = trim($_POST['chuc_vu'] ?? 'Nhân viên bán vé');
            $ngayVaoLam = trim($_POST['ngay_vao_lam'] ?? date('Y-m-d'));
            $trangThai = trim($_POST['trang_thai_nhan_vien'] ?? 'Đang làm việc');

            if ($maRap <= 0 || $hoTen === '' || $soDienThoai === '') {
                throw new Exception('Vui lòng điền các thông tin bắt buộc: Rạp, Họ tên, Số điện thoại.');
            }

            $empModel->create(
                $maNV,
                $maRap,
                $hoTen,
                $ngaySinh,
                $gioiTinh,
                $soDienThoai,
                $email,
                $chucVu,
                $ngayVaoLam,
                $trangThai
            );

            $_SESSION['flash_success'] = 'Thêm nhân viên mới thành công!';
        } catch (Throwable $e) {
            $_SESSION['flash_error'] = 'Lỗi: ' . $e->getMessage();
        }

        $this->redirect('/admin/employees');
    }
}