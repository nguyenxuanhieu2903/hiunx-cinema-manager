USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   BÀI TOÁN TƯƠNG TRANH: 1. LOST UPDATE (MẤT CẬP NHẬT)
   SESSION 2: KHÁCH HÀNG B (FIX - KHẮC PHỤC BẰNG KHÓA UPDLOCK, HOLDLOCK)
   
   HƯỚNG DẪN DEMO:
   1. Mở file T1_Fix_LostUpdate.sql và ấn Execute (F5).
   2. Ngay lập tức mở file này và ấn Execute (F5).
   
   KẾT QUẢ QUAN SÁT:
   - T2 sẽ rơi vào trạng thái Executing query... (BỊ CHẶN / WAIT).
   - Đến khi T1 hoàn tất sau 10s và COMMIT, T2 mới được thực thi tiếp.
   - Khi T2 đọc lại, ghế đã là 'Đã đặt' (không còn 'Trống').
   - Hệ thống phát hiện ghế đã có người đặt -> Ngừng cập nhật -> Không bị Lost Update!
   ============================================================ */

SET TRANSACTION ISOLATION LEVEL READ COMMITTED;
GO

BEGIN TRANSACTION;

PRINT N'>>> [T2_Fix - Khách B] Bắt đầu giao tác sau Khách A 2 giây...';
WAITFOR DELAY '00:00:02';

-- B1. Đọc và yêu cầu UPDLOCK, HOLDLOCK -> Sẽ BỊ CHỜ T1 hoàn tất
PRINT N'>>> [T2_Fix - Khách B] Đang yêu cầu khóa ghế (sẽ bị chờ nếu T1 đang giữ)...';

DECLARE @TrangThai NVARCHAR(50);

SELECT
    @TrangThai = TrangThaiDat
FROM GHE_SUATCHIEU WITH (UPDLOCK, HOLDLOCK)
WHERE MaSuatChieu = 10001
  AND MaGhe = 10103;

-- B2. Kiểm tra nghiệp vụ sau khi hết chờ
IF @TrangThai <> N'Trống'
BEGIN
    PRINT N'>>> [T2_Fix - Khách B] THẤT BẠI: Ghế này vừa được Khách A đặt trước! Hủy thao tác.';
    ROLLBACK TRANSACTION;
END
ELSE
BEGIN
    UPDATE GHE_SUATCHIEU
    SET TrangThaiDat = N'Đang giữ',
        ThoiGianGiu = DATEADD(MINUTE, 10, GETDATE())
    WHERE MaSuatChieu = 10001
      AND MaGhe = 10103;

    COMMIT TRANSACTION;
    PRINT N'>>> [T2_Fix - Khách B] Đặt ghế thành công!';
END;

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
