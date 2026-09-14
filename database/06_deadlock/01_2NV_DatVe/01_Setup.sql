USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   DEADLOCK 1: 2 NHÂN VIÊN CÙNG XỬ LÝ ĐẶT VÉ
   FILE: 01_Setup.sql
   MỤC ĐÍCH:
   - Reset trạng thái 2 ghế 10103 và 10104 của suất chiếu 10001
     về trạng thái 'Trống' trước khi chạy demo Deadlock.
   ============================================================ */

-- 1. Xem trạng thái ban đầu của 2 ghế
SELECT 
    MaSuatChieu,
    MaGhe,
    TrangThaiDat,
    ThoiGianGiu
FROM GHE_SUATCHIEU
WHERE MaSuatChieu = 10001
  AND MaGhe IN (10103, 10104);

-- 2. Đặt lại trạng thái về 'Trống'
UPDATE GHE_SUATCHIEU
SET TrangThaiDat = N'Trống',
    ThoiGianGiu = NULL
WHERE MaSuatChieu = 10001
  AND MaGhe IN (10103, 10104);

-- 3. Kiểm tra lại kết quả
SELECT 
    MaSuatChieu,
    MaGhe,
    TrangThaiDat,
    ThoiGianGiu
FROM GHE_SUATCHIEU
WHERE MaSuatChieu = 10001
  AND MaGhe IN (10103, 10104);
GO
