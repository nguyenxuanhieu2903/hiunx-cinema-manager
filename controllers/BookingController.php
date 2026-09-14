<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Booking.php';
require_once __DIR__ . '/../models/Promotion.php';
require_once __DIR__ . '/../core/Auth.php';

class BookingController extends Controller
{
    /**
     * Trang xác nhận đặt vé (Hỗ trợ cả Thành viên và Khách vãng lai)
     */
    public function index(): void
    {
        $maSuatChieu = isset($_GET['showtime_id'])
            ? (int) $_GET['showtime_id']
            : 0;

        $seatIdsString = $_GET['seat_ids'] ?? '';

        if ($maSuatChieu <= 0) {
            http_response_code(400);
            echo "Mã suất chiếu không hợp lệ.";
            return;
        }

        if ($seatIdsString === '') {
            http_response_code(400);
            echo "Chưa chọn ghế.";
            return;
        }

        $seatIds = array_filter(
            array_map('intval', explode(',', $seatIdsString))
        );

        if (empty($seatIds)) {
            http_response_code(400);
            echo "Danh sách ghế không hợp lệ.";
            return;
        }

        // Lấy thông tin suất chiếu và phim
        $db = Database::getConnection();
        $stmt = $db->prepare("
            SELECT 
                SC.MaSuatChieu,
                SC.NgayChieu,
                SC.GioBatDau,
                SC.GioKetThuc,
                P.MaPhim,
                P.TenPhim,
                PC.MaPhong,
                PC.TenPhong,
                R.TenRap
            FROM SUAT_CHIEU SC
            INNER JOIN PHIM P ON P.MaPhim = SC.MaPhim
            INNER JOIN PHONG_CHIEU PC ON PC.MaPhong = SC.MaPhong
            INNER JOIN RAP R ON R.MaRap = PC.MaRap
            WHERE SC.MaSuatChieu = :maSuatChieu
        ");
        $stmt->execute([':maSuatChieu' => $maSuatChieu]);
        $showtimeInfo = $stmt->fetch();

        // Lấy danh sách khuyến mãi đang còn hiệu lực
        $promoModel = new Promotion();
        $promotions = $promoModel->getActive();

        // Lấy danh sách loại vé
        $ticketTypesStmt = $db->query("SELECT MaLoaiVe, TenLoaiVe, MoTaLoaiVe FROM LOAI_VE ORDER BY MaLoaiVe");
        $ticketTypes = $ticketTypesStmt->fetchAll();

        // Lấy danh sách chi tiết ghế đã chọn
        $inQuery = implode(',', array_fill(0, count($seatIds), '?'));
        $seatsStmt = $db->prepare("
            SELECT G.MaGhe, G.SoGhe, G.HangGhe, LG.TenLoaiGhe, LG.PhuThu
            FROM GHE G
            INNER JOIN LOAI_GHE LG ON LG.MaLoaiGhe = G.MaLoaiGhe
            WHERE G.MaGhe IN ($inQuery)
            ORDER BY G.HangGhe, G.SoGhe
        ");
        $seatsStmt->execute($seatIds);
        $selectedSeats = $seatsStmt->fetchAll();

        $this->view('customer/booking', [
            'maSuatChieu'   => $maSuatChieu,
            'seatIds'       => $seatIds,
            'showtime'      => $showtimeInfo,
            'promotions'    => $promotions,
            'ticketTypes'   => $ticketTypes,
            'selectedSeats' => $selectedSeats,
            'currentUser'   => Auth::user()
        ]);
    }

    /**
     * Xử lý tạo đơn đặt vé (Dành cho Thành viên hoặc Khách vãng lai)
     */
    public function store(): void
    {
        try {
            $db = Database::getConnection();

            $maSuatChieu = isset($_POST['showtime_id']) ? (int) $_POST['showtime_id'] : 0;
            $maLoaiVe = isset($_POST['ticket_type_id']) ? (int) $_POST['ticket_type_id'] : 0;
            $maKhuyenMai = !empty($_POST['promotion_id']) ? (int) $_POST['promotion_id'] : null;
            $seatIdsString = $_POST['seat_ids'] ?? '';
            $maNhanVien = $_SESSION['user']['MaNhanVien'] ?? null;

            if ($maSuatChieu <= 0) {
                throw new Exception('Mã suất chiếu không hợp lệ.');
            }

            if ($maLoaiVe <= 0) {
                throw new Exception('Vui lòng chọn loại vé hợp lệ.');
            }

            if ($seatIdsString === '') {
                throw new Exception('Chưa chọn ghế.');
            }

            $seatIds = array_filter(
                array_map('intval', explode(',', $seatIdsString))
            );

            if (empty($seatIds)) {
                throw new Exception('Danh sách ghế không hợp lệ.');
            }

            // Xác định Mã Khách Hàng
            $sessionCustomer = $_SESSION['user']['MaKhachHang'] ?? null;

            if ($sessionCustomer) {
                // Trường hợp 1: Thành viên đã đăng nhập
                $maKhachHang = (int) $sessionCustomer;
            } elseif (!empty($_POST['customer_id'])) {
                // Trường hợp 2: Nhân viên chọn mã khách hàng cụ thể
                $maKhachHang = (int) $_POST['customer_id'];
            } else {
                // Trường hợp 3: Khách vãng lai (Guest Checkout)
                $guestName = trim($_POST['guest_name'] ?? '');
                $guestPhone = trim($_POST['guest_phone'] ?? '');
                $guestEmail = trim($_POST['guest_email'] ?? '');

                if ($guestName === '') {
                    throw new Exception('Vui lòng nhập họ và tên của bạn.');
                }
                if ($guestPhone === '') {
                    throw new Exception('Vui lòng nhập số điện thoại để nhận mã vé.');
                }

                // Kiểm tra xem số điện thoại này đã có trong bảng KHACH_HANG chưa
                $checkStmt = $db->prepare("SELECT MaKhachHang FROM KHACH_HANG WHERE SoDienThoai = :phone");
                $checkStmt->execute([':phone' => $guestPhone]);
                $existingCust = $checkStmt->fetch();

                if ($existingCust) {
                    $maKhachHang = (int) $existingCust['MaKhachHang'];
                } else {
                    // Tự động tạo hồ sơ khách hàng mới cho khách vãng lai
                    $nextCustStmt = $db->query("SELECT ISNULL(MAX(MaKhachHang), 0) + 1 AS NextKhachHang FROM KHACH_HANG");
                    $maKhachHang = (int) $nextCustStmt->fetchColumn();

                    $insertCustStmt = $db->prepare("
                        INSERT INTO KHACH_HANG (MaKhachHang, HoTen, SoDienThoai, Email, DiemTichLuy)
                        VALUES (:id, :name, :phone, :email, 0)
                    ");
                    $insertCustStmt->execute([
                        ':id'    => $maKhachHang,
                        ':name'  => $guestName,
                        ':phone' => $guestPhone,
                        ':email' => $guestEmail !== '' ? $guestEmail : null
                    ]);
                }
            }

            // Sinh mã đặt vé mới từ MAX + 1
            $stmt = $db->query("SELECT ISNULL(MAX(MaDatVe), 0) + 1 AS MaDatVeMoi FROM DAT_VE");
            $row = $stmt->fetch();
            $maDatVe = (int) $row['MaDatVeMoi'];

            $bookingModel = new Booking();
            $result = $bookingModel->createBooking(
                $maDatVe,
                $maKhachHang,
                $maSuatChieu,
                $maLoaiVe,
                $maKhuyenMai,
                $maNhanVien ? (int)$maNhanVien : null,
                $seatIds
            );

            if (!$result) {
                throw new Exception('Không tạo được đơn đặt vé.');
            }

            // Gọi Function CSDL dbo.FN_TinhTongTienDatVe để lấy tiền vé gốc trước giảm
            $subtotal = $bookingModel->calculateTicketTotal($maDatVe);

            $this->view('customer/booking-success', [
                'booking'  => $result,
                'subtotal' => $subtotal
            ]);

        } catch (Throwable $e) {
            http_response_code(400);

            $db = Database::getConnection();
            $ticketTypes = $db->query("SELECT MaLoaiVe, TenLoaiVe FROM LOAI_VE")->fetchAll();
            $promotions = (new Promotion())->getActive();

            $this->view('customer/booking', [
                'maSuatChieu' => $_POST['showtime_id'] ?? 0,
                'seatIds'     => isset($_POST['seat_ids']) ? array_filter(array_map('intval', explode(',', $_POST['seat_ids']))) : [],
                'promotions'  => $promotions,
                'ticketTypes' => $ticketTypes,
                'currentUser' => Auth::user(),
                'error'       => $e->getMessage()
            ]);
        }
    }

    /**
     * Xem lịch sử đặt vé:
     * - Khách hàng thành viên: CHỈ xem vé của chính mình (bảo mật dữ liệu cá nhân)
     * - Admin / Staff: Xem toàn bộ lịch sử vé hệ thống và có công cụ tìm kiếm theo Mã/SĐT/Tên
     * - Người chưa đăng nhập: Bắt buộc đăng nhập
     */
    public function history(): void
    {
        // 1. Bắt buộc người dùng phải đăng nhập
        Auth::requireLogin();

        $user = Auth::user();
        $maKhachHang = $user['MaKhachHang'] ?? null;
        $userRole = strtoupper($user['TenRole'] ?? '');
        $isAdminOrStaff = in_array($userRole, ['ADMIN', 'STAFF']);

        $bookingModel = new Booking();
        $rawBookings = [];
        $searchKeyword = trim($_GET['search'] ?? '');

        if ($isAdminOrStaff) {
            // Admin hoặc Nhân viên quản lý: Xem toàn bộ vé trong hệ thống
            if ($searchKeyword !== '') {
                $db = Database::getConnection();
                $stmt = $db->prepare("
                    SELECT
                        MaDatVe, ThoiGianDat, TongTien, TrangThai, MaKhachHang, HoTen, SoDienThoai, Email,
                        MaChiTiet, MaSuatChieu, MaGhe, MaLoaiVe, GiaTaiThoiDiemDat, SoGhe, HangGhe,
                        MaLoaiGhe, MaPhong, TenPhong, MaRap, TenRap, MaPhim, TenPhim, NgayChieu,
                        GioBatDau, GioKetThuc, TenLoaiVe
                    FROM VW_ThongTinDatVe
                    WHERE CAST(MaDatVe AS VARCHAR(20)) = :search
                       OR SoDienThoai LIKE :searchPhone
                       OR HoTen LIKE :searchName
                    ORDER BY MaDatVe DESC, MaChiTiet
                ");
                $likeParam = '%' . $searchKeyword . '%';
                $stmt->execute([
                    ':search'      => $searchKeyword,
                    ':searchPhone' => $likeParam,
                    ':searchName'  => $likeParam,
                ]);
                $rawBookings = $stmt->fetchAll();
            } else {
                $rawBookings = $bookingModel->getAllBookings();
            }
        } elseif (!empty($maKhachHang)) {
            // Khách hàng cá nhân: CHỈ xem vé của chính mình
            $rawBookings = $bookingModel->getByCustomerId((int) $maKhachHang);
        }

        // Gom nhóm theo MaDatVe (vì View trả về 1 dòng cho mỗi ghế chi tiết)
        $groupedBookings = [];
        foreach ($rawBookings as $row) {
            $id = $row['MaDatVe'];
            if (!isset($groupedBookings[$id])) {
                $groupedBookings[$id] = [
                    'MaDatVe'       => $row['MaDatVe'],
                    'ThoiGianDat'   => $row['ThoiGianDat'],
                    'TongTien'      => $row['TongTien'],
                    'TrangThai'     => $row['TrangThai'],
                    'TenKhachHang'  => $row['HoTen'] ?? '',
                    'SoDienThoai'   => $row['SoDienThoai'] ?? '',
                    'TenPhim'       => $row['TenPhim'],
                    'TenRap'        => $row['TenRap'],
                    'TenPhong'      => $row['TenPhong'],
                    'NgayChieu'     => $row['NgayChieu'],
                    'GioBatDau'     => $row['GioBatDau'],
                    'GioKetThuc'    => $row['GioKetThuc'],
                    'Ghe'           => []
                ];
            }
            $groupedBookings[$id]['Ghe'][] = $row['HangGhe'] . $row['SoGhe'] . ' (' . $row['TenLoaiVe'] . ')';
        }

        $this->view('customer/history', [
            'bookings'       => $groupedBookings,
            'isAdminOrStaff' => $isAdminOrStaff,
            'userRole'       => $userRole,
            'currentUser'    => $user,
            'searchKeyword'  => $searchKeyword
        ]);
    }

    /**
     * Hủy đơn đặt vé (Quyền Nhân viên/Staff)
     */
    public function cancel(): void
    {
        Auth::requireRole('STAFF');

        try {
            $maDatVe = isset($_POST['booking_id'])
                ? (int) $_POST['booking_id']
                : 0;

            if ($maDatVe <= 0) {
                throw new Exception('Mã đặt vé không hợp lệ.');
            }

            $bookingModel = new Booking();
            $result = $bookingModel->cancelBooking($maDatVe);

            if (!$result) {
                throw new Exception('Không nhận được kết quả hủy vé.');
            }

            $this->view('employee/cancel-success', [
                'booking' => $result
            ]);

        } catch (Throwable $e) {
            http_response_code(400);

            $this->view('employee/bookings', [
                'bookings' => (new Booking())->getAllBookings(),
                'error'    => $e->getMessage()
            ]);
        }
    }
}