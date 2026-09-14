USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   BÀI TOÁN TƯƠNG TRANH: 3. NON-REPEATABLE READ (ĐỌC KHÔNG LẶP LẠI)
   SESSION 2: ADMIN CẬP NHẬT GIÁ VÉ (FIX - BỊ CHẶN BỞI REPEATABLE READ)
   
   HƯỚNG DẪN DEMO:
   1. Mở file T1_Fix_NonRepeatableRead.sql và ấn Execute (F5).
   2. Ngay lập tức mở file này và ấn Execute (F5).
   
   KẾT QUẢ QUAN SÁT:
   - Câu lệnh UPDATE của Admin sẽ BỊ CHẶN (Executing query / WAIT).
   - Lý do: T1_Fix đang giữ Shared Lock trên dòng MaLoaiVe = 1.
   - Admin chỉ được cập nhật sau khi T1 hoàn tất và COMMIT.
   - Nhờ đó, Khách Hàng (T1) không bao giờ bị đổi giá vé giữa chừng!
   ============================================================ */

BEGIN TRANSACTION;

PRINT N'>>> [T2_Fix - Admin] Đang thử cập nhật giá vé lên 80.000 VNĐ...';
PRINT N'>>> [T2_Fix - Admin] Sẽ bị CHỜ (WAIT) nếu T1 đang giữ khóa REPEATABLE READ...';

-- Cập nhật giá vé (sẽ bị block cho đến khi T1 commit)
UPDATE GIA_VE
SET GiaVeCoBan = 80000
WHERE MaLoaiVe = 1;

COMMIT TRANSACTION;

PRINT N'>>> [T2_Fix - Admin] T1 đã kết thúc! Admin đã cập nhật thành công giá mới!';

SELECT 
    MaGiaVe, 
    MaLoaiVe, 
    GiaVeCoBan 
FROM GIA_VE
WHERE MaLoaiVe = 1;
GO
