USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   DEADLOCK 1: 2 NHÂN VIÊN CÙNG XỬ LÝ ĐẶT VÉ
   SESSION 2: NHÂN VIÊN 2 (ĐẶT VÉ ĐÔI: GHẾ 10104 TRƯỚC -> GHẾ 10103 SAU)
   
   HƯỚNG DẪN DEMO:
   1. Trước tiên chạy 01_Setup.sql để reset 2 ghế về 'Trống'.
   2. Mở T1.sql bên Cửa sổ 1 và ấn Execute (F5).
   3. Ngay lập tức (trong vòng 1-2 giây), mở file này và ấn Execute (F5).
   
   KẾT QUẢ QUAN SÁT:
   - Cả 2 session đều chờ nhau tạo thành chu trình phụ thuộc khóa (Wait-For Graph).
   - Sau vài giây, SQL Server phát hiện Deadlock và xuất thông báo đỏ:
     Msg 1205, Level 13, State 45:
     "Transaction (Process ID ...) was deadlocked on lock resources with 
      another process and has been chosen as the deadlock victim. Rerun the transaction."
   ============================================================ */

BEGIN TRANSACTION;

PRINT N'>>> [NV2 - Session 2] Bắt đầu đặt vé đôi theo thứ tự ngược lại...';
WAITFOR DELAY '00:00:01';

-- B1. Khóa Ghế 10104 trước
UPDATE GHE_SUATCHIEU
SET TrangThaiDat = N'Đang giữ'
WHERE MaSuatChieu = 10001
  AND MaGhe = 10104;

PRINT N'>>> [NV2 - Session 2] Đã giữ Ghế 10104 (đang giữ Exclusive Lock).';
PRINT N'>>> [NV2 - Session 2] Đang thao tác chọn tiếp Ghế 10103 (chờ 5 giây)...';

-- B2. Giả lập thời gian chọn ghế tiếp theo
WAITFOR DELAY '00:00:05';

-- B3. Cố gắng khóa tiếp Ghế 10103 (Ghế này NV1 đang giữ!)
PRINT N'>>> [NV2 - Session 2] Đang xin khóa Ghế 10103 -> GÂY RA DEADLOCK!';

UPDATE GHE_SUATCHIEU
SET TrangThaiDat = N'Đang giữ'
WHERE MaSuatChieu = 10001
  AND MaGhe = 10103;

-- Nếu không bị Deadlock victim thì COMMIT
COMMIT TRANSACTION;
PRINT N'>>> [NV2 - Session 2] Đặt cả 2 ghế thành công và COMMIT!';
GO
