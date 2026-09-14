USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   DEADLOCK 3: HỦY VÉ ↔ ĐẶT VÉ LẠI
   GIẢI PHÁP KHẮC PHỤC (FIX)
   
   NGUYÊN TẮC KHẮC PHỤC:
   1. ĐỒNG BỘ THỨ TỰ CẬP NHẬT:
      - Cả Stored Procedure SP_T01_DatVe và SP_T03_HuyVe đều phải tuân theo
        quy tắc: Thao tác trên DAT_VE trước, rồi mới thao tác trên GHE_SUATCHIEU.
      - Khi đó, tiến trình Đặt lại vé sẽ không bao giờ khóa ghế trước khi kiểm tra đơn vé.
      
   2. CƠ CHẾ BẮT LỖI VÀ THỬ LẠI (RETRY LOGIC) PHÍA PHP:
      - Trong PHP, khi gọi Stored Procedure, nếu bắt được PDOException với mã lỗi 1205
        thì tự động sleep 0.5s và thực hiện lại (tối đa 3 lần).
   ============================================================ */

-- Kịch bản Đặt lại vé đã được chuẩn hóa thứ tự:
BEGIN TRANSACTION;

PRINT N'>>> [FIX] Chuẩn hóa: Luôn khóa DAT_VE trước, sau đó mới thao tác GHE_SUATCHIEU:';

-- B1. Khóa và kiểm tra trạng thái đơn vé trước
SELECT 1 
FROM DAT_VE WITH (UPDLOCK, HOLDLOCK) 
WHERE MaDatVe = 40016;

WAITFOR DELAY '00:00:03';

-- B2. Khi đã nắm chắc khóa DAT_VE, mới thao tác đến GHE_SUATCHIEU
UPDATE GHE_SUATCHIEU
SET TrangThaiDat = N'Đang giữ'
WHERE MaSuatChieu = 10016
  AND MaGhe = 20306;

COMMIT TRANSACTION;
PRINT N'>>> [FIX] Giao tác hoàn tất an toàn, không bị Deadlock!';
GO
