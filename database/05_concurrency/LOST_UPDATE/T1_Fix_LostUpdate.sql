USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   BÀI TOÁN TƯƠNG TRANH: 1. LOST UPDATE (MẤT CẬP NHẬT)
   SESSION 1: KHÁCH HÀNG A (FIX - KHẮC PHỤC BẰNG KHÓA UPDLOCK, HOLDLOCK)
   
   GIẢI PHÁP:
   - Sử dụng khóa: WITH (UPDLOCK, HOLDLOCK) khi đọc ghế.
   - UPDLOCK: Khóa cập nhật, báo hiệu sẽ sửa dữ liệu sau khi đọc.
   - HOLDLOCK: Giữ khóa cho đến khi COMMIT kết thúc Transaction.
   - Khi T1 giữ khóa, T2 cũng yêu cầu UPDLOCK sẽ phải CHỜ (BLOCKED).
   ============================================================ */

SET TRANSACTION ISOLATION LEVEL READ COMMITTED;
GO

BEGIN TRANSACTION;

PRINT N'>>> [T1_Fix - Khách A] Bắt đầu giao tác và KHÓA GHẾ với UPDLOCK, HOLDLOCK...';

-- B1. Đọc và khóa chặt dòng ghế này
SELECT
    MaSuatChieu,
    MaGhe,
    TrangThaiDat,
    ThoiGianGiu
FROM GHE_SUATCHIEU WITH (UPDLOCK, HOLDLOCK)
WHERE MaSuatChieu = 10001
  AND MaGhe = 10103;

PRINT N'>>> [T1_Fix - Khách A] Đang giữ khóa và xử lý trong 10 giây...';

-- B2. Giả lập thời gian xử lý
WAITFOR DELAY '00:00:10';

-- B3. Cập nhật trạng thái
UPDATE GHE_SUATCHIEU
SET TrangThaiDat = N'Đã đặt',
    ThoiGianGiu = NULL
WHERE MaSuatChieu = 10001
  AND MaGhe = 10103;

COMMIT TRANSACTION;

PRINT N'>>> [T1_Fix - Khách A] Đã đặt ghế và giải phóng khóa (COMMIT)!';

SELECT 
    MaSuatChieu, 
    MaGhe, 
    TrangThaiDat, 
    ThoiGianGiu 
FROM GHE_SUATCHIEU
WHERE MaSuatChieu = 10001
  AND MaGhe = 10103;
GO
