USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   BÀI TOÁN TƯƠNG TRANH: 2. DIRTY READ (ĐỌC DỮ LIỆU RÁC)
   FILE: 01_Setup_DirtyRead.sql
   MỤC ĐÍCH:
   - Kiểm tra và đặt trạng thái đơn vé 40016 về 'Chờ thanh toán' để chuẩn bị demo.
   ============================================================ */

-- 1. Xem trạng thái đơn đặt vé 40016
SELECT 
    MaDatVe,
    MaKhachHang,
    ThoiGianDat,
    TongTien,
    TrangThai
FROM DAT_VE
WHERE MaDatVe = 40016;

-- 2. Đặt lại trạng thái về 'Chờ thanh toán'
UPDATE DAT_VE
SET TrangThai = N'Chờ thanh toán'
WHERE MaDatVe = 40016;

-- 3. Kiểm tra lại kết quả
SELECT 
    MaDatVe,
    MaKhachHang,
    ThoiGianDat,
    TongTien,
    TrangThai
FROM DAT_VE
WHERE MaDatVe = 40016;
GO
