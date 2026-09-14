USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   DEADLOCK 3: HỦY VÉ ↔ ĐẶT VÉ LẠI
   SESSION 2: TIẾN TRÌNH ĐẶT VÉ LẠI (KHÓA GHE_SUATCHIEU TRƯỚC -> DAT_VE SAU)
   
   HƯỚNG DẪN DEMO:
   1. Chạy 01_Setup.sql trước.
   2. Mở T1.sql bên Cửa sổ 1 và ấn Execute (F5).
   3. Ngay lập tức mở file này bên Cửa sổ 2 và ấn Execute (F5).
   
   KẾT QUẢ QUAN SÁT:
   - T1 giữ DAT_VE chờ GHE_SUATCHIEU.
   - T2 giữ GHE_SUATCHIEU chờ DAT_VE.
   - SQL Server phát hiện Deadlock và kết thúc một tiến trình với lỗi 1205.
   ============================================================ */

BEGIN TRANSACTION;

PRINT N'>>> [T2 - Đặt Lại Vé] Khách hàng mới bắt đầu chọn đặt lại ghế...';
WAITFOR DELAY '00:00:01';

-- B1. Khách B chọn giữ ghế
UPDATE GHE_SUATCHIEU
SET TrangThaiDat = N'Đang giữ'
WHERE MaSuatChieu = 10016
  AND MaGhe = 20306;

PRINT N'>>> [T2 - Đặt Lại Vé] Đã khóa dòng ghế 20306 trong bảng GHE_SUATCHIEU.';
PRINT N'>>> [T2 - Đặt Lại Vé] Đang liên kết cập nhật vào đơn đặt vé (chờ 5 giây)...';

-- B2. Giả lập độ trễ
WAITFOR DELAY '00:00:05';

-- B3. Cố gắng cập nhật bảng DAT_VE (bảng này đang bị T1 khóa!)
PRINT N'>>> [T2 - Đặt Lại Vé] Đang xin khóa đơn vé trong DAT_VE -> GÂY RA DEADLOCK!';

UPDATE DAT_VE
SET TrangThai = N'Đang cập nhật'
WHERE MaDatVe = 40016;

COMMIT TRANSACTION;
PRINT N'>>> [T2 - Đặt Lại Vé] Đặt lại vé thành công!';
GO
