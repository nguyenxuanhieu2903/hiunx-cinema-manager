USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   DEADLOCK 5: CẬP NHẬT KHÁCH HÀNG ↔ ĐẶT VÉ
   SESSION 1: TIẾN TRÌNH CẬP NHẬT ĐIỂM (KHÓA KHACH_HANG TRƯỚC -> DAT_VE SAU)
   
   KỊCH BẢN:
   - B1: Khách đổi thông tin điểm tích lũy (khóa KHACH_HANG).
   - B2: Chờ 5 giây.
   - B3: Cập nhật giảm giá điểm vào đơn vé 40001 (BỊ CHẶN do NV bên Cửa sổ 2 đang giữ đơn!).
   ============================================================ */

BEGIN TRANSACTION;

PRINT N'>>> [T1 - Khách Hàng] Bắt đầu cập nhật điểm tích lũy...';

-- B1. Khóa bảng KHACH_HANG
UPDATE KHACH_HANG
SET DiemTichLuy = DiemTichLuy + 50
WHERE MaKhachHang = 10001;

PRINT N'>>> [T1 - Khách Hàng] Đã khóa dòng khách 10001 trong KHACH_HANG.';
PRINT N'>>> [T1 - Khách Hàng] Đang tính toán áp dụng điểm vào đơn vé (chờ 5 giây)...';

-- B2. Giả lập độ trễ
WAITFOR DELAY '00:00:05';

-- B3. Cố gắng cập nhật bảng DAT_VE (bảng này đang bị T2 khóa!)
PRINT N'>>> [T1 - Khách Hàng] Đang xin khóa đơn 40001 trong bảng DAT_VE...';

UPDATE DAT_VE
SET TongTien = TongTien - 10000
WHERE MaDatVe = 40001;

COMMIT TRANSACTION;
PRINT N'>>> [T1 - Khách Hàng] Cập nhật thành công!';
GO
