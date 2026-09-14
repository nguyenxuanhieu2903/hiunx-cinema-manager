USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   BÀI TOÁN TƯƠNG TRANH: 3. NON-REPEATABLE READ (ĐỌC KHÔNG LẶP LẠI)
   SESSION 1: KHÁCH HÀNG TÍNH TIỀN VÉ (UNSAFE - READ COMMITTED)
   
   KỊCH BẢN:
   - T1 ở mức cô lập mặc định READ COMMITTED.
   - B1: Khách đọc giá vé Loại 1 lần đầu (nhìn thấy 45.000 VNĐ).
   - B2: Khách đang phân vân/chọn combo bắp nước (Delay 10 giây).
   - Trong thời gian này, Admin (T2) cập nhật giá vé lên 65.000 VNĐ và COMMIT.
   - B3: Khách đọc lại giá vé lần 2 trong cùng Transaction để chốt tiền thanh toán.
   => KẾT QUẢ: Lần 1 = 45.000, Lần 2 = 65.000. Dữ liệu bị thay đổi giữa chừng!
   ============================================================ */

SET TRANSACTION ISOLATION LEVEL READ COMMITTED;
GO

BEGIN TRANSACTION;

PRINT N'>>> [T1 - Khách Hàng] Bắt đầu giao tác tính tiền...';

-- Lần đọc 1
PRINT N'>>> [T1 - Khách Hàng] LẦN ĐỌC 1: Lấy giá vé Loại 1:';
SELECT 
    MaGiaVe,
    MaLoaiVe,
    GiaVeCoBan AS GiaVe_Lan1,
    N'Lần 1 trước khi delay' AS GhiChu
FROM GIA_VE
WHERE MaLoaiVe = 1;

PRINT N'>>> [T1 - Khách Hàng] Đang chọn combo bắp nước trong 10 giây...';
WAITFOR DELAY '00:00:10';

-- Lần đọc 2
PRINT N'>>> [T1 - Khách Hàng] LẦN ĐỌC 2: Kiểm tra lại giá vé để thanh toán:';
SELECT 
    MaGiaVe,
    MaLoaiVe,
    GiaVeCoBan AS GiaVe_Lan2,
    N'Lần 2 sau khi delay' AS GhiChu
FROM GIA_VE
WHERE MaLoaiVe = 1;

COMMIT TRANSACTION;

PRINT N'>>> [T1 - Khách Hàng] KẾT QUẢ: Giá vé bị thay đổi giữa 2 lần đọc trong cùng 1 Transaction (NON-REPEATABLE READ)!';
GO
