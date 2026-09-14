USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   DEADLOCK 2: ĐẶT VÉ ↔ THANH TOÁN
   SESSION 2: TIẾN TRÌNH THANH TOÁN (KHÓA GHE_SUATCHIEU TRƯỚC -> DAT_VE SAU)
   
   HƯỚNG DẪN DEMO:
   1. Chạy 01_Setup.sql trước.
   2. Mở T1.sql bên Cửa sổ 1 và ấn Execute (F5).
   3. Ngay lập tức mở file này bên Cửa sổ 2 và ấn Execute (F5).
   
   KẾT QUẢ:
   - T1 giữ DAT_VE đòi GHE_SUATCHIEU.
   - T2 giữ GHE_SUATCHIEU đòi DAT_VE.
   - Xuất hiện thông báo lỗi: Msg 1205 Deadlock victim!
   ============================================================ */

BEGIN TRANSACTION;

PRINT N'>>> [T2 - Thanh Toán] Bắt đầu tiến trình thanh toán tại quầy...';
WAITFOR DELAY '00:00:01';

-- B1. Khóa bảng GHE_SUATCHIEU trước để chốt ghế
UPDATE GHE_SUATCHIEU
SET TrangThaiDat = N'Đang giữ'
WHERE MaSuatChieu = 10016
  AND MaGhe = 20306;

PRINT N'>>> [T2 - Thanh Toán] Đã khóa dòng ghế trong GHE_SUATCHIEU.';
PRINT N'>>> [T2 - Thanh Toán] Đang in hóa đơn và chờ thanh toán (5 giây)...';

-- B2. Giả lập thời gian
WAITFOR DELAY '00:00:05';

-- B3. Cố gắng cập nhật bảng DAT_VE (bảng này đang bị T1 khóa!)
PRINT N'>>> [T2 - Thanh Toán] Đang xin khóa đơn 40016 trong DAT_VE -> GÂY RA DEADLOCK!';

UPDATE DAT_VE
SET TrangThai = N'Đã thanh toán'
WHERE MaDatVe = 40016;

COMMIT TRANSACTION;
PRINT N'>>> [T2 - Thanh Toán] Hoàn tất và COMMIT!';
GO
