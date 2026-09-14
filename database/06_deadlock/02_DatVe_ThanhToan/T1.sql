USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   DEADLOCK 2: ĐẶT VÉ ↔ THANH TOÁN
   SESSION 1: TIẾN TRÌNH ĐẶT VÉ (KHÓA DAT_VE TRƯỚC -> GHE_SUATCHIEU SAU)
   
   KỊCH BẢN:
   - B1: Khóa đơn vé 40016 trong bảng DAT_VE.
   - B2: Chờ 5 giây.
   - B3: Cập nhật ghế (10016, 20306) trong GHE_SUATCHIEU (bị T2 chặn).
   ============================================================ */

BEGIN TRANSACTION;

PRINT N'>>> [T1 - Đặt Vé] Bắt đầu tiến trình đặt vé...';

-- B1. Khóa bảng DAT_VE trước
UPDATE DAT_VE
SET TrangThai = N'Đang cập nhật'
WHERE MaDatVe = 40016;

PRINT N'>>> [T1 - Đặt Vé] Đã khóa đơn vé 40016 trong bảng DAT_VE.';
PRINT N'>>> [T1 - Đặt Vé] Đang giữ khóa và chờ xử lý bước tiếp theo trong 5 giây...';

-- B2. Giả lập độ trễ
WAITFOR DELAY '00:00:05';

-- B3. Cố gắng cập nhật bảng GHE_SUATCHIEU (bảng này đang bị T2 khóa!)
PRINT N'>>> [T1 - Đặt Vé] Đang xin khóa dòng ghế trong GHE_SUATCHIEU...';

UPDATE GHE_SUATCHIEU
SET TrangThaiDat = N'Đã đặt'
WHERE MaSuatChieu = 10016
  AND MaGhe = 20306;

COMMIT TRANSACTION;
PRINT N'>>> [T1 - Đặt Vé] Hoàn tất và COMMIT!';
GO
