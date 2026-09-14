USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   BÀI TOÁN TƯƠNG TRANH: 3. NON-REPEATABLE READ (ĐỌC KHÔNG LẶP LẠI)
   SESSION 2: ADMIN CẬP NHẬT TĂNG GIÁ VÉ (UNSAFE)
   
   HƯỚNG DẪN DEMO:
   1. Mở file T1_Unsafe_NonRepeatableRead.sql và ấn Execute (F5).
   2. Ngay lập tức (trong 2-4 giây đầu), mở file này và ấn Execute (F5).
   
   KỊCH BẢN:
   - Admin tăng giá vé loại 1 từ 45.000 lên 65.000 VNĐ và COMMIT ngay lập tức.
   - Do T1 chỉ ở mức READ COMMITTED, T1 chỉ giữ Shared Lock trong lúc đọc rồi nhả ngay.
   - Vì thế T2 UPDATE và COMMIT thành công ngon lành.
   - Làm cho lần đọc tiếp theo của T1 bị đổi số tiền!
   ============================================================ */

BEGIN TRANSACTION;

PRINT N'>>> [T2 - Admin] Bắt đầu điều chỉnh giá vé...';
WAITFOR DELAY '00:00:02';

-- Cập nhật giá vé
UPDATE GIA_VE
SET GiaVeCoBan = 65000
WHERE MaLoaiVe = 1;

COMMIT TRANSACTION;

PRINT N'>>> [T2 - Admin] Đã tăng giá vé loại 1 lên 65.000 VNĐ và COMMIT thành công!';

SELECT 
    MaGiaVe, 
    MaLoaiVe, 
    GiaVeCoBan 
FROM GIA_VE
WHERE MaLoaiVe = 1;
GO
