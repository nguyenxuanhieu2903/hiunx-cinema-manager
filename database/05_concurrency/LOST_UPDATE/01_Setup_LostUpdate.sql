USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   BÀI TOÁN TƯƠNG TRANH: 1. LOST UPDATE (MẤT CẬP NHẬT)
   FILE: 01_Setup_LostUpdate.sql
   MỤC ĐÍCH:
   - Kiểm tra và đưa trạng thái ghế về 'Trống' để chuẩn bị demo.
   - Ghế test: MaSuatChieu = 10001, MaGhe = 10103.
   ============================================================ */

-- 1. Xem trạng thái ghế trước khi demo
SELECT 
    MaSuatChieu,
    MaGhe,
    TrangThaiDat,
    ThoiGianGiu
FROM GHE_SUATCHIEU
WHERE MaSuatChieu = 10001
  AND MaGhe = 10103;

-- 2. Đặt lại trạng thái về 'Trống' để sẵn sàng chạy test
UPDATE GHE_SUATCHIEU
SET TrangThaiDat = N'Trống',
    ThoiGianGiu = NULL
WHERE MaSuatChieu = 10001
  AND MaGhe = 10103;

-- 3. Kiểm tra lại kết quả
SELECT 
    MaSuatChieu,
    MaGhe,
    TrangThaiDat,
    ThoiGianGiu
FROM GHE_SUATCHIEU
WHERE MaSuatChieu = 10001
  AND MaGhe = 10103;
GO
