USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   DEADLOCK 4: CẬP NHẬT SUẤT CHIẾU ↔ ĐẶT VÉ
   SESSION 2: KHÁCH HÀNG ĐẶT VÉ (KHÓA GHE_SUATCHIEU TRƯỚC -> SUAT_CHIEU SAU)
   
   HƯỚNG DẪN DEMO:
   1. Chạy 01_Setup.sql trước.
   2. Mở T1.sql bên Cửa sổ 1 và ấn Execute (F5).
   3. Ngay lập tức mở file này bên Cửa sổ 2 và ấn Execute (F5).
   
   KẾT QUẢ:
   - T1 giữ SUAT_CHIEU chờ GHE_SUATCHIEU.
   - T2 giữ GHE_SUATCHIEU chờ SUAT_CHIEU.
   - Gây ra lỗi kẹt cứng Deadlock Msg 1205!
   ============================================================ */

BEGIN TRANSACTION;

PRINT N'>>> [T2 - Khách Hàng] Bắt đầu đặt vé cho suất chiếu 10001...';
WAITFOR DELAY '00:00:01';

-- B1. Khóa ghế trước
UPDATE GHE_SUATCHIEU
SET TrangThaiDat = N'Đang giữ'
WHERE MaSuatChieu = 10001
  AND MaGhe = 10103;

PRINT N'>>> [T2 - Khách Hàng] Đã giữ ghế 10103 (đang khóa GHE_SUATCHIEU).';
PRINT N'>>> [T2 - Khách Hàng] Đang kiểm tra lại trạng thái suất chiếu (chờ 5 giây)...';

-- B2. Giả lập độ trễ
WAITFOR DELAY '00:00:05';

-- B3. Đọc và khóa bảng SUAT_CHIEU để xác nhận giờ chiếu (bảng này T1 đang giữ!)
PRINT N'>>> [T2 - Khách Hàng] Đang xin khóa dòng suất chiếu trong SUAT_CHIEU -> GÂY RA DEADLOCK!';

SELECT MaSuatChieu, GioBatDau, TrangThaiSuatChieu
FROM SUAT_CHIEU WITH (UPDLOCK)
WHERE MaSuatChieu = 10001;

COMMIT TRANSACTION;
PRINT N'>>> [T2 - Khách Hàng] Đặt vé thành công!';
GO
