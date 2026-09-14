USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   DEADLOCK 4: CẬP NHẬT SUẤT CHIẾU ↔ ĐẶT VÉ
   SESSION 1: ADMIN SỬA GIỜ CHIẾU (KHÓA SUAT_CHIEU TRƯỚC -> GHE_SUATCHIEU SAU)
   
   KỊCH BẢN:
   - B1: Admin cập nhật giờ chiếu của suất 10001 (khóa bảng SUAT_CHIEU).
   - B2: Chờ 5 giây.
   - B3: Cập nhật đồng bộ các ghế trong GHE_SUATCHIEU (BỊ CHẶN do Khách T2 đang giữ ghế!).
   ============================================================ */

BEGIN TRANSACTION;

PRINT N'>>> [T1 - Admin] Bắt đầu đổi giờ chiếu suất 10001...';

-- B1. Khóa bảng SUAT_CHIEU
UPDATE SUAT_CHIEU
SET GioBatDau = '10:00:00'
WHERE MaSuatChieu = 10001;

PRINT N'>>> [T1 - Admin] Đã cập nhật giờ bắt đầu thành 10:00 (đang khóa SUAT_CHIEU).';
PRINT N'>>> [T1 - Admin] Đang tính toán đồng bộ lại thời gian giữ ghế (chờ 5 giây)...';

-- B2. Giả lập độ trễ
WAITFOR DELAY '00:00:05';

-- B3. Cố gắng cập nhật bảng GHE_SUATCHIEU (bảng này T2 đang giữ!)
PRINT N'>>> [T1 - Admin] Đang xin khóa dòng ghế trong GHE_SUATCHIEU...';

UPDATE GHE_SUATCHIEU
SET ThoiGianGiu = NULL
WHERE MaSuatChieu = 10001
  AND MaGhe = 10103;

COMMIT TRANSACTION;
PRINT N'>>> [T1 - Admin] Cập nhật suất chiếu hoàn tất!';
GO
