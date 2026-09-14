USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   DEADLOCK 2: ĐẶT VÉ ↔ THANH TOÁN
   FILE: 01_Setup.sql
   MỤC ĐÍCH:
   - Đặt lại trạng thái đơn vé 40016 về 'Chờ thanh toán'.
   - Đặt lại trạng thái ghế (MaSuatChieu = 10016, MaGhe = 20306) về 'Trống'.
   ============================================================ */

-- 1. Xem trạng thái hiện tại
SELECT MaDatVe, TongTien, TrangThai 
FROM DAT_VE 
WHERE MaDatVe = 40016;

SELECT MaSuatChieu, MaGhe, TrangThaiDat 
FROM GHE_SUATCHIEU 
WHERE MaSuatChieu = 10016 AND MaGhe = 20306;

-- 2. Reset dữ liệu ban đầu
UPDATE DAT_VE
SET TrangThai = N'Chờ thanh toán'
WHERE MaDatVe = 40016;

UPDATE GHE_SUATCHIEU
SET TrangThaiDat = N'Trống',
    ThoiGianGiu = NULL
WHERE MaSuatChieu = 10016 AND MaGhe = 20306;

PRINT N'>>> [SETUP] Đã reset thành công dữ liệu cho kịch bản Deadlock 2.';
GO
