USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   BÀI TOÁN TƯƠNG TRANH: 1. LOST UPDATE (MẤT CẬP NHẬT)
   SESSION 2: KHÁCH HÀNG B (UNSAFE - GÂY LỖI)
   
   HƯỚNG DẪN DEMO:
   1. Mở file T1_Unsafe_LostUpdate.sql và ấn Execute (F5).
   2. Ngay lập tức (trong vòng 3-4 giây), mở file này và ấn Execute (F5).
   
   KỊCH BẢN:
   - T2 vào sau T1 một chút (delay 2s).
   - Vì T1 chưa cập nhật xong, T2 đọc trạng thái ghế vẫn thấy 'Trống'.
   - T2 cập nhật trạng thái thành 'Đang giữ' và COMMIT ngay lập tức (nhanh hơn T1).
   - Sau đó T1 hoàn tất và ghi đè trạng thái thành 'Đã đặt'.
   => Dữ liệu cập nhật của Khách B (T2) bị biến mất hoàn toàn (LOST UPDATE)!
   ============================================================ */

SET TRANSACTION ISOLATION LEVEL READ COMMITTED;
GO

BEGIN TRANSACTION;

PRINT N'>>> [T2 - Khách B] Bắt đầu giao tác sau Khách A một chút...';
WAITFOR DELAY '00:00:02';

-- B1. Đọc trạng thái ghế (vẫn thấy 'Trống' do T1 chưa commit)
SELECT
    MaSuatChieu,
    MaGhe,
    TrangThaiDat,
    ThoiGianGiu
FROM GHE_SUATCHIEU
WHERE MaSuatChieu = 10001
  AND MaGhe = 10103;

-- B2. Khách B cập nhật giữ ghế nhanh hơn
UPDATE GHE_SUATCHIEU
SET TrangThaiDat = N'Đang giữ',
    ThoiGianGiu = DATEADD(MINUTE, 10, GETDATE())
WHERE MaSuatChieu = 10001
  AND MaGhe = 10103;

COMMIT TRANSACTION;

PRINT N'>>> [T2 - Khách B] Đã giữ ghế thành công và COMMIT!';

-- Xem lại trạng thái ghế sau khi T2 commit
SELECT 
    MaSuatChieu, 
    MaGhe, 
    TrangThaiDat, 
    ThoiGianGiu 
FROM GHE_SUATCHIEU
WHERE MaSuatChieu = 10001
  AND MaGhe = 10103;
GO
