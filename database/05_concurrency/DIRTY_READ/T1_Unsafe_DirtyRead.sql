USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   BÀI TOÁN TƯƠNG TRANH: 2. DIRTY READ (ĐỌC DỮ LIỆU RÁC)
   SESSION 1: TIẾN TRÌNH THANH TOÁN VÉ (UNSAFE - BỊ ROLLBACK)
   
   KỊCH BẢN:
   - T1 cập nhật trạng thái đơn vé 40016 thành 'Đã thanh toán'.
   - Giả lập thời gian chờ phản hồi từ cổng thanh toán ngân hàng (Delay 10s).
   - Cổng thanh toán báo lỗi (giao dịch thất bại / thẻ bị từ chối) -> ROLLBACK!
   - Vì T1 chưa COMMIT mà bị ROLLBACK, dữ liệu 'Đã thanh toán' chỉ là dữ liệu tạm (rác).
   ============================================================ */

BEGIN TRANSACTION;

PRINT N'>>> [T1 - Thanh toán] Bắt đầu giao dịch thanh toán đơn 40016...';

-- B1. Cập nhật tạm thời trạng thái đơn vé
UPDATE DAT_VE
SET TrangThai = N'Đã thanh toán'
WHERE MaDatVe = 40016;

PRINT N'>>> [T1 - Thanh toán] Đã đổi trạng thái thành "Đã thanh toán" (CHƯA COMMIT).';
PRINT N'>>> [T1 - Thanh toán] Đang đợi xác thực từ cổng thanh toán (chờ 10 giây)...';

-- B2. Giả lập thời gian xử lý cổng thanh toán
WAITFOR DELAY '00:00:10';

-- B3. Cổng thanh toán báo lỗi -> Rollback giao dịch
PRINT N'>>> [T1 - Thanh toán] Giao dịch cổng thanh toán THẤT BẠI! Tiến hành ROLLBACK!';
ROLLBACK TRANSACTION;

PRINT N'>>> [T1 - Thanh toán] Đã ROLLBACK hoàn tất. Trạng thái thực tế trở lại ban đầu.';

-- Xem lại trạng thái sau rollback
SELECT 
    MaDatVe, 
    TongTien, 
    TrangThai 
FROM DAT_VE
WHERE MaDatVe = 40016;
GO
