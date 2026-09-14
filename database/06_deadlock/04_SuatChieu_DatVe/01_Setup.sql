USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   DEADLOCK 4: CẬP NHẬT SUẤT CHIẾU ↔ ĐẶT VÉ
   FILE: 01_Setup.sql
   MỤC ĐÍCH:
   - Đặt lại giờ chiếu ban đầu của suất 10001 về '09:00:00'.
   - Đặt lại ghế (10001, 10103) về trạng thái 'Trống'.
   ============================================================ */

UPDATE SUAT_CHIEU
SET GioBatDau = '09:00:00',
    GioKetThuc = '10:57:00'
WHERE MaSuatChieu = 10001;

UPDATE GHE_SUATCHIEU
SET TrangThaiDat = N'Trống',
    ThoiGianGiu = NULL
WHERE MaSuatChieu = 10001 AND MaGhe = 10103;

PRINT N'>>> [SETUP] Đã reset suất 10001 về 09:00 và ghế 10103 về Trống.';
GO
