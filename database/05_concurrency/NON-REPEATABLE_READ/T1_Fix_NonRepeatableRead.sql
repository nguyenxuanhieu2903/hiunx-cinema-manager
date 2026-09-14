USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   BÀI TOÁN TƯƠNG TRANH: 3. NON-REPEATABLE READ (ĐỌC KHÔNG LẶP LẠI)
   SESSION 1: KHÁCH HÀNG TÍNH TIỀN VÉ (FIX - DÙNG REPEATABLE READ)
   
   GIẢI PHÁP:
   - Sử dụng mức cô lập: SET TRANSACTION ISOLATION LEVEL REPEATABLE READ;
   - Ở mức này, các dòng dữ liệu được SELECT sẽ được giữ khóa chia sẻ (Shared Lock)
     suốt toàn bộ Transaction cho đến khi COMMIT.
   - Bất kỳ Transaction nào khác (như Admin T2) muốn UPDATE/DELETE dòng đó
     đều sẽ BỊ CHẶN (WAIT) cho đến khi T1 kết thúc.
   - Nhờ vậy, giá vé ở lần đọc 1 và lần đọc 2 luôn NHẤT QUÁN 100%!
   ============================================================ */

SET TRANSACTION ISOLATION LEVEL REPEATABLE READ;
GO

BEGIN TRANSACTION;

PRINT N'>>> [T1_Fix - Khách Hàng] Bắt đầu giao tác với mức REPEATABLE READ...';

-- Lần đọc 1
PRINT N'>>> [T1_Fix - Khách Hàng] LẦN ĐỌC 1: Lấy giá vé Loại 1 (khóa Shared Lock được giữ):';
SELECT 
    MaGiaVe,
    MaLoaiVe,
    GiaVeCoBan AS GiaVe_Lan1,
    N'Lần 1 với REPEATABLE READ' AS GhiChu
FROM GIA_VE
WHERE MaLoaiVe = 1;

PRINT N'>>> [T1_Fix - Khách Hàng] Đang chọn đồ ăn trong 10 giây (khóa vẫn được giữ chặt)...';
WAITFOR DELAY '00:00:10';

-- Lần đọc 2
PRINT N'>>> [T1_Fix - Khách Hàng] LẦN ĐỌC 2: Kiểm tra lại giá vé:';
SELECT 
    MaGiaVe,
    MaLoaiVe,
    GiaVeCoBan AS GiaVe_Lan2,
    N'Lần 2 với REPEATABLE READ' AS GhiChu
FROM GIA_VE
WHERE MaLoaiVe = 1;

COMMIT TRANSACTION;

PRINT N'>>> [T1_Fix - Khách Hàng] Hoàn tất giao tác. Cả 2 lần đọc đều cho ra kết quả đồng nhất!';
GO
