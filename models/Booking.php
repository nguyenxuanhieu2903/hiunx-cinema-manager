<?php

require_once __DIR__ . '/../core/Model.php';

class Booking extends Model
{
    public function createBooking(
        int $maDatVe,
        int $maKhachHang,
        int $maSuatChieu,
        int $maLoaiVe,
        ?int $maKhuyenMai,
        ?int $maNhanVien,
        array $seatIds
    ): ?array {

        if (empty($seatIds)) {
            throw new Exception('Danh sách ghế không được rỗng.');
        }

        // Chuyển danh sách mã ghế thành chuỗi:
        // [20103, 20104, 20105] → "20103,20104,20105"
        $danhSachMaGhe = implode(',', $seatIds);

        $sql = "
            EXEC SP_T01_DatVe
                @MaDatVe = :maDatVe,
                @MaKhachHang = :maKhachHang,
                @MaSuatChieu = :maSuatChieu,
                @MaLoaiVe = :maLoaiVe,
                @MaKhuyenMai = :maKhuyenMai,
                @MaNhanVien = :maNhanVien,
                @DanhSachMaGhe = :danhSachMaGhe
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':maDatVe', $maDatVe, PDO::PARAM_INT);
        $stmt->bindValue(':maKhachHang', $maKhachHang, PDO::PARAM_INT);
        $stmt->bindValue(':maSuatChieu', $maSuatChieu, PDO::PARAM_INT);
        $stmt->bindValue(':maLoaiVe', $maLoaiVe, PDO::PARAM_INT);

        if ($maKhuyenMai === null) {
            $stmt->bindValue(':maKhuyenMai', null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue(':maKhuyenMai', $maKhuyenMai, PDO::PARAM_INT);
        }

        if ($maNhanVien === null) {
            $stmt->bindValue(':maNhanVien', null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue(':maNhanVien', $maNhanVien, PDO::PARAM_INT);
        }

        $stmt->bindValue(
            ':danhSachMaGhe',
            $danhSachMaGhe,
            PDO::PARAM_STR
        );

        $stmt->execute();

        $booking = $stmt->fetch();

        return $booking ?: null;
    }

    public function getAllBookings(): array
    {
        $sql = "
            SELECT
                MaDatVe,
                ThoiGianDat,
                TongTien,
                TrangThai,
                MaKhachHang,
                HoTen,
                SoDienThoai,
                Email,
                MaChiTiet,
                MaSuatChieu,
                MaGhe,
                MaLoaiVe,
                GiaTaiThoiDiemDat,
                SoGhe,
                HangGhe,
                MaLoaiGhe,
                MaPhong,
                TenPhong,
                MaRap,
                TenRap,
                MaPhim,
                TenPhim,
                NgayChieu,
                GioBatDau,
                GioKetThuc,
                TenLoaiVe
            FROM VW_ThongTinDatVe
            ORDER BY MaDatVe DESC, MaChiTiet
        ";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    /**
     * Lấy lịch sử đặt vé của một khách hàng cụ thể
     */
    public function getByCustomerId(int $maKhachHang): array
    {
        $sql = "
            SELECT
                MaDatVe,
                ThoiGianDat,
                TongTien,
                TrangThai,
                MaKhachHang,
                HoTen,
                SoDienThoai,
                Email,
                MaChiTiet,
                MaSuatChieu,
                MaGhe,
                MaLoaiVe,
                GiaTaiThoiDiemDat,
                SoGhe,
                HangGhe,
                MaLoaiGhe,
                MaPhong,
                TenPhong,
                MaRap,
                TenRap,
                MaPhim,
                TenPhim,
                NgayChieu,
                GioBatDau,
                GioKetThuc,
                TenLoaiVe
            FROM VW_ThongTinDatVe
            WHERE MaKhachHang = :maKhachHang
            ORDER BY MaDatVe DESC, MaChiTiet
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':maKhachHang' => $maKhachHang]);

        return $stmt->fetchAll();
    }

    public function countBookings(): int
    {
        $sql = "
            SELECT COUNT(DISTINCT MaDatVe) AS TongSoDon
            FROM VW_ThongTinDatVe
        ";

        $stmt = $this->db->query($sql);

        $row = $stmt->fetch();

        return (int) $row['TongSoDon'];
    }

    public function cancelBooking(int $maDatVe): ?array
    {
        if ($maDatVe <= 0) {
            throw new Exception('Mã đặt vé không hợp lệ.');
        }

        $sql = "
            EXEC SP_T03_HuyVe
                @MaDatVe = :maDatVe
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':maDatVe',
            $maDatVe,
            PDO::PARAM_INT
        );

        $stmt->execute();

        $result = $stmt->fetch();

        return $result ?: null;
    }

    /**
     * Lấy số liệu thống kê tổng hợp cho Admin Dashboard
     */
    public function getDashboardStats(): array
    {
        // 1. Tổng doanh thu thực tế từ bảng THANH_TOAN (khớp đơn Đã thanh toán)
        $revStmt = $this->db->query("
            SELECT ISNULL(SUM(TT.SoTien), 0) AS TongDoanhThu 
            FROM THANH_TOAN TT
            INNER JOIN DAT_VE DV ON DV.MaDatVe = TT.MaDatVe
            WHERE TT.TrangThaiThanhToan = N'Thành công'
              AND DV.TrangThai = N'Đã thanh toán'
        ");
        $totalRevenue = (float) $revStmt->fetchColumn();

        // 2. Tổng số vé đã bán ra (chỉ tính các đơn Đã thanh toán)
        $ticketStmt = $this->db->query("
            SELECT COUNT(*) AS TongVeBanRa
            FROM CHI_TIET_DAT_VE CT
            INNER JOIN DAT_VE DV ON DV.MaDatVe = CT.MaDatVe
            WHERE DV.TrangThai = N'Đã thanh toán'
        ");
        $totalTickets = (int) $ticketStmt->fetchColumn();

        // 3. Số lượng phim đang chiếu
        $movieStmt = $this->db->query("
            SELECT COUNT(*) AS PhimDangChieu
            FROM PHIM
            WHERE TrangThaiPhim = N'Đang chiếu'
        ");
        $activeMovies = (int) $movieStmt->fetchColumn();

        // 4. Tổng số khách hàng
        $custStmt = $this->db->query("
            SELECT COUNT(*) AS TongKhachHang
            FROM KHACH_HANG
        ");
        $totalCustomers = (int) $custStmt->fetchColumn();

        // 5. Đơn đặt vé gần đây (gộp theo đơn)
        $recentStmt = $this->db->query("
            SELECT TOP 8
                DV.MaDatVe,
                DV.ThoiGianDat,
                DV.TongTien,
                DV.TrangThai,
                KH.HoTen AS TenKhachHang,
                P.TenPhim,
                SC.NgayChieu,
                SC.GioBatDau
            FROM DAT_VE DV
            INNER JOIN KHACH_HANG KH ON KH.MaKhachHang = DV.MaKhachHang
            OUTER APPLY (
                SELECT TOP 1 CT.MaSuatChieu
                FROM CHI_TIET_DAT_VE CT
                WHERE CT.MaDatVe = DV.MaDatVe
            ) RecentCT
            LEFT JOIN SUAT_CHIEU SC ON SC.MaSuatChieu = RecentCT.MaSuatChieu
            LEFT JOIN PHIM P ON P.MaPhim = SC.MaPhim
            ORDER BY DV.MaDatVe DESC
        ");
        $recentBookings = $recentStmt->fetchAll();

        return [
            'totalRevenue' => $totalRevenue,
            'totalTickets' => $totalTickets,
            'activeMovies' => $activeMovies,
            'totalCustomers' => $totalCustomers,
            'recentBookings' => $recentBookings
        ];
    }

    /**
     * Tính tổng tiền vé (trước giảm giá) của một đơn đặt vé
     * Gọi Function CSDL: dbo.FN_TinhTongTienDatVe(@MaDatVe)
     */
    public function calculateTicketTotal(int $maDatVe): float
    {
        $sql = "SELECT dbo.FN_TinhTongTienDatVe(:maDatVe) AS TongTienVe";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':maDatVe', $maDatVe, PDO::PARAM_INT);
        $stmt->execute();

        return (float) ($stmt->fetchColumn() ?: 0.0);
    }
}