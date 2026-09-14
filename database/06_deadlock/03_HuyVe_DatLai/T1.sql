USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   DEADLOCK 3: HỦY VÉ ↔ ĐẶT VÉ LẠI
   SESSION 1: TIẾN TRÌNH HỦY VÉ (KHÓA DAT_VE TRƯỚC -> GHE_SUATCHIEU SAU)
   
   KỊCH BẢN:
   - B1: Khách yêu cầu hủy đơn vé 40016 -> Cập nhật DAT_VE thành 'Đã hủy'.
   - B2: Chờ 5 giây (để khách khác T2 bên Cửa sổ 2 chọn ghế này).
   - B3: Giải phóng ghế trong GHE_SUATCHIEU thành 'Trống' (BỊ CHẶN do T2 đang giữ ghế!).
   ============================================================ */

BEGIN TRANSACTION;

PRINT N'>>> [T1 - Hủy Vé] Bắt đầu hủy đơn vé 40016...';

-- B1. Khóa và đổi trạng thái đơn đặt vé
UPDATE DAT_VE
SET TrangThai = N'Đã hủy'
WHERE MaDatVe = 40016;

PRINT N'>>> [T1 - Hủy Vé] Đã đổi trạng thái đơn 40016 thành "Đã hủy" trong bảng DAT_VE.';
PRINT N'>>> [T1 - Hủy Vé] Đang tính toán hoàn tiền và chuẩn bị nhả ghế (chờ 5 giây)...';

-- B2. Giả lập độ trễ
WAITFOR DELAY '00:00:05';

-- B3. Cố gắng giải phóng ghế (dòng này đang bị T2 xin giữ!)
PRINT N'>>> [T1 - Hủy Vé] Đang xin khóa dòng ghế để trả về "Trống"...';

UPDATE GHE_SUATCHIEU
SET TrangThaiDat = N'Trống',
    ThoiGianGiu = NULL
WHERE MaSuatChieu = 10016
  AND MaGhe = 20306;

COMMIT TRANSACTION;
PRINT N'>>> [T1 - Hủy Vé] Hủy vé và nhả ghế thành công!';
GO
