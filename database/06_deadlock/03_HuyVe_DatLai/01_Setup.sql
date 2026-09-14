USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   DEADLOCK 3: HỦY VÉ ↔ ĐẶT VÉ LẠI
   FILE: 01_Setup.sql
   MỤC ĐÍCH:
   - Đặt lại đơn vé 40016 thành 'Chờ thanh toán'.
   - Đặt lại ghế (10016, 20306) thành 'Đã đặt' để chuẩn bị cho ca hủy vé.
   ============================================================ */

UPDATE DAT_VE
SET TrangThai = N'Chờ thanh toán'
WHERE MaDatVe = 40016;

UPDATE GHE_SUATCHIEU
SET TrangThaiDat = N'Đã đặt',
    ThoiGianGiu = NULL
WHERE MaSuatChieu = 10016 AND MaGhe = 20306;

PRINT N'>>> [SETUP] Đã chuẩn bị dữ liệu: Đơn 40016 có ghế 20306 đã đặt.';
GO
