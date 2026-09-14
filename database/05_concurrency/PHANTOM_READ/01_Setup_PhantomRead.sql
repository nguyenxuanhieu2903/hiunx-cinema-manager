USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   BÀI TOÁN TƯƠNG TRANH: 4. PHANTOM READ (BÓNG MA DỮ LIỆU)
   FILE: 01_Setup_PhantomRead.sql
   MỤC ĐÍCH:
   - Dọn dẹp suất chiếu test (MaSuatChieu = 99999) nếu đã tồn tại trước đó.
   - Kiểm tra số lượng suất chiếu ban đầu của Phim 1001 vào ngày 2026-09-12.
   ============================================================ */

-- 1. Xóa suất chiếu test nếu đã tồn tại
DELETE FROM GHE_SUATCHIEU WHERE MaSuatChieu = 99999;
DELETE FROM SUAT_CHIEU WHERE MaSuatChieu = 99999;

-- 2. Kiểm tra danh sách suất chiếu hiện tại của Phim 1001 trong ngày 2026-09-12
SELECT 
    MaSuatChieu,
    MaPhim,
    MaPhong,
    NgayChieu,
    GioBatDau,
    GioKetThuc,
    TrangThaiSuatChieu
FROM SUAT_CHIEU
WHERE MaPhim = 1001
  AND NgayChieu = '2026-09-12';

-- 3. Đếm số lượng suất ban đầu
SELECT 
    COUNT(*) AS SoLuongSuatChieuBanDau
FROM SUAT_CHIEU
WHERE MaPhim = 1001
  AND NgayChieu = '2026-09-12';
GO
