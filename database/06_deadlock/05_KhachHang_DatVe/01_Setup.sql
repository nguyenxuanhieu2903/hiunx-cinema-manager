USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   DEADLOCK 5: CẬP NHẬT KHÁCH HÀNG ↔ ĐẶT VÉ
   FILE: 01_Setup.sql
   MỤC ĐÍCH:
   - Reset điểm tích lũy của khách 10001 về 100.
   - Reset trạng thái đơn vé 40001 về 'Chờ thanh toán'.
   ============================================================ */

UPDATE KHACH_HANG
SET DiemTichLuy = 100
WHERE MaKhachHang = 10001;

UPDATE DAT_VE
SET TrangThai = N'Chờ thanh toán'
WHERE MaDatVe = 40001;

-- Xem lại dữ liệu
SELECT MaKhachHang, HoTen, DiemTichLuy 
FROM KHACH_HANG 
WHERE MaKhachHang = 10001;

SELECT MaDatVe, MaKhachHang, TongTien, TrangThai 
FROM DAT_VE 
WHERE MaDatVe = 40001;
GO
