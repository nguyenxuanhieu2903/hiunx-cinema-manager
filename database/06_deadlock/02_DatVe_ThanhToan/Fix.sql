USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   DEADLOCK 2: ĐẶT VÉ ↔ THANH TOÁN
   GIẢI PHÁP KHẮC PHỤC (FIX)
   
   CÓ 2 GIẢI PHÁP:
   1. ĐỒNG BỘ THỨ TỰ TRUY CẬP (RESOURCE ORDERING):
      - Cả 2 tiến trình Đặt vé và Thanh toán đều phải khóa DAT_VE trước,
        rồi mới đến GHE_SUATCHIEU.
      - Khi cùng thứ tự truy xuất, một tiến trình sẽ đợi ngay ở bước đầu tiên,
        không bao giờ tạo thành chu trình khóa chéo.
        
   2. ƯU TIÊN TIẾN TRÌNH THANH TOÁN (DEADLOCK_PRIORITY):
      - Đặt: SET DEADLOCK_PRIORITY HIGH; trong tiến trình Thanh Toán
      - Đặt: SET DEADLOCK_PRIORITY LOW/NORMAL; trong tiến trình Đặt Vé
      - Khi có xung đột, SQL Server sẽ luôn ưu tiên giao tác Thanh toán thành công,
        tiến trình Đặt vé sẽ bị rollback và thử lại (Retry) mà không làm phiền khách.
   ============================================================ */

-- Kịch bản Thanh toán an toàn với DEADLOCK_PRIORITY HIGH và cùng thứ tự:
SET DEADLOCK_PRIORITY HIGH;
GO

BEGIN TRANSACTION;

PRINT N'>>> [FIX] Khóa theo thứ tự chuẩn: DAT_VE trước -> GHE_SUATCHIEU sau:';

-- B1. Khóa bảng DAT_VE trước
UPDATE DAT_VE
SET TrangThai = N'Đã thanh toán'
WHERE MaDatVe = 40016;

WAITFOR DELAY '00:00:03';

-- B2. Khóa tiếp bảng GHE_SUATCHIEU
UPDATE GHE_SUATCHIEU
SET TrangThaiDat = N'Đã đặt'
WHERE MaSuatChieu = 10016
  AND MaGhe = 20306;

COMMIT TRANSACTION;
PRINT N'>>> [FIX] Đã thanh toán an toàn và thành công!';
GO
