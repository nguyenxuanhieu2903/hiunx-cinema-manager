USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   BÀI TOÁN TƯƠNG TRANH: 1. LOST UPDATE (MẤT CẬP NHẬT)
   SESSION 1: KHÁCH HÀNG A (UNSAFE - GÂY LỖI)
   
   KỊCH BẢN:
   - T1 bắt đầu với mức cô lập mặc định READ COMMITTED.
   - B1: Khách A đọc thông tin ghế (thấy còn Trống).
   - B2: Giả lập thời gian khách A điền thông tin/chọn đồ ăn (Delay 10 giây).
   - B3: Khách A hoàn tất và cập nhật trạng thái ghế thành 'Đã đặt'.
   ============================================================ */

SET TRANSACTION ISOLATION LEVEL READ COMMITTED;
GO

BEGIN TRANSACTION;

PRINT N'>>> [T1 - Khách A] Bắt đầu giao tác.';

-- B1. Đọc trạng thái ghế
SELECT
    MaSuatChieu,
    MaGhe,
    TrangThaiDat,
    ThoiGianGiu
FROM GHE_SUATCHIEU
WHERE MaSuatChieu = 10001
  AND MaGhe = 10103;

PRINT N'>>> [T1 - Khách A] Thấy ghế còn Trống, đang xử lý thông tin trong 10 giây...';

-- B2. Giả lập thời gian xử lý của khách A
WAITFOR DELAY '00:00:10';

-- B3. Khách A ghi đè trạng thái ghế
UPDATE GHE_SUATCHIEU
SET TrangThaiDat = N'Đã đặt',
    ThoiGianGiu = NULL
WHERE MaSuatChieu = 10001
  AND MaGhe = 10103;

COMMIT TRANSACTION;

PRINT N'>>> [T1 - Khách A] Đã đặt ghế thành công và COMMIT!';

-- Xem lại trạng thái cuối cùng
SELECT 
    MaSuatChieu, 
    MaGhe, 
    TrangThaiDat, 
    ThoiGianGiu 
FROM GHE_SUATCHIEU
WHERE MaSuatChieu = 10001
  AND MaGhe = 10103;
GO
