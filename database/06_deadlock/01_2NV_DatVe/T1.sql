USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   DEADLOCK 1: 2 NHÂN VIÊN CÙNG XỬ LÝ ĐẶT VÉ
   SESSION 1: NHÂN VIÊN 1 (ĐẶT VÉ ĐÔI: GHẾ 10103 TRƯỚC -> GHẾ 10104 SAU)
   
   KỊCH BẢN:
   - B1: NV1 khóa Ghế 10103.
   - B2: Chờ 5 giây (để NV2 bên Cửa sổ 2 khóa Ghế 10104).
   - B3: NV1 cố gắng khóa tiếp Ghế 10104 -> Bị CHẶN vì NV2 đang giữ.
   - Khi NV2 cũng cố khóa Ghế 10103 -> TẠO VÒNG LẶP DEADLOCK!
   ============================================================ */

BEGIN TRANSACTION;

PRINT N'>>> [NV1 - Session 1] Bắt đầu đặt vé đôi...';

-- B1. Khóa Ghế 10103
UPDATE GHE_SUATCHIEU
SET TrangThaiDat = N'Đang giữ'
WHERE MaSuatChieu = 10001
  AND MaGhe = 10103;

PRINT N'>>> [NV1 - Session 1] Đã giữ Ghế 10103 (đang giữ Exclusive Lock).';
PRINT N'>>> [NV1 - Session 1] Đang thao tác chọn tiếp ghế thứ 2 (chờ 5 giây)...';

-- B2. Giả lập thời gian chọn ghế tiếp theo
WAITFOR DELAY '00:00:05';

-- B3. Cố gắng khóa tiếp Ghế 10104 (Ghế này NV2 đang giữ!)
PRINT N'>>> [NV1 - Session 1] Đang xin khóa Ghế 10104...';

UPDATE GHE_SUATCHIEU
SET TrangThaiDat = N'Đang giữ'
WHERE MaSuatChieu = 10001
  AND MaGhe = 10104;

-- Nếu không bị Deadlock victim thì COMMIT
COMMIT TRANSACTION;
PRINT N'>>> [NV1 - Session 1] Đặt cả 2 ghế thành công và COMMIT!';
GO
